<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\SurfPackage;

class ContentController extends Controller
{
    private function resource(string $type): array
    {
        $resource = config('content.resources.'.$type);
        abort_unless(is_array($resource), 404);
        return $resource;
    }

    public function index(Request $request, string $type)
    {
        $resource = $this->resource($type);
        $model = $resource['model'];
        $query = $model::query();
        $term = trim((string) $request->query('q', ''));
        if ($term !== '') {
            $query->where(function ($builder) use ($term, $type) {
                if (in_array($type, ['destinations', 'packages', 'journals', 'getting-here', 'facilities', 'promotions', 'faqs', 'gallery'], true)) {
                    $builder->where('title', 'like', '%'.$term.'%')->orWhere('slug', 'like', '%'.$term.'%');
                    if ($type === 'facilities') $builder->orWhere('category', 'like', '%'.$term.'%');
                    if ($type === 'getting-here') $builder->orWhere('stage_label', 'like', '%'.$term.'%')->orWhere('location', 'like', '%'.$term.'%');
                    if ($type === 'promotions') $builder->orWhere('description', 'like', '%'.$term.'%');
                    if ($type === 'faqs') $builder->orWhere('body', 'like', '%'.$term.'%');
                    if ($type === 'gallery') $builder->orWhere('media_type', 'like', '%'.$term.'%')->orWhere('caption', 'like', '%'.$term.'%');
                } else {
                    $builder->where('author_name', 'like', '%'.$term.'%')->orWhere('quote', 'like', '%'.$term.'%');
                }
            });
        }
        $records = $query->orderByDesc('updated_at')->orderByDesc('id')->paginate(15)->withQueryString();
        return view('admin.content.index', compact('type', 'resource', 'records', 'term') + ['trash' => false]);
    }

    public function trash(string $type)
    {
        $resource = $this->resource($type); $model = $resource['model'];
        $records = $model::onlyTrashed()->orderByDesc('deleted_at')->paginate(15);
        return view('admin.content.index', compact('type', 'resource', 'records') + ['trash' => true, 'term' => '']);
    }

    public function create(string $type)
    {
        $resource = $this->resource($type); $modelClass = $resource['model']; $record = new $modelClass();
        if ($type === 'packages') $record->is_published = true;
        return view('admin.content.form', compact('type', 'resource', 'record') + ['isEdit' => false, 'fieldOptions' => $this->fieldOptions($type)]);
    }

    public function store(Request $request, string $type)
    {
        $resource = $this->resource($type); $model = $resource['model'];
        $data = $this->validatedData($request, $type, $resource['fields']);
        $this->applyPublicationRules($request, $type, $data);
        $record = new $model();
        $record->fill($data);
        if ($record instanceof \App\Models\JournalPost) $record->user_id = $request->user()->id;
        $record->save();
        return redirect()->route('admin.content.index', $type)->with('status', $resource['singular'].' created successfully.');
    }

    public function edit(string $type, int $record)
    {
        $resource = $this->resource($type); $model = $resource['model']; $record = $model::findOrFail($record);
        return view('admin.content.form', compact('type', 'resource', 'record') + ['isEdit' => true, 'fieldOptions' => $this->fieldOptions($type)]);
    }

    public function update(Request $request, string $type, int $record)
    {
        $resource = $this->resource($type); $model = $resource['model']; $item = $model::findOrFail($record);
        $data = $this->validatedData($request, $type, $resource['fields'], $item->id, $item);
        $this->applyPublicationRules($request, $type, $data);
        $item->fill($data)->save();
        return redirect()->route('admin.content.index', $type)->with('status', $resource['singular'].' updated successfully.');
    }

    public function destroy(string $type, int $record)
    {
        $resource = $this->resource($type); $model = $resource['model']; $model::findOrFail($record)->delete();
        return redirect()->route('admin.content.index', $type)->with('status', 'Content archived. You can restore it from the archive.');
    }

    public function restore(string $type, int $record)
    {
        $resource = $this->resource($type); $model = $resource['model']; $model::onlyTrashed()->findOrFail($record)->restore();
        return redirect()->route('admin.content.trash', $type)->with('status', 'Content restored successfully.');
    }

    public function forceDelete(string $type, int $record)
    {
        $resource = $this->resource($type); $model = $resource['model']; $model::onlyTrashed()->findOrFail($record)->forceDelete();
        return redirect()->route('admin.content.trash', $type)->with('status', 'Archived content permanently deleted.');
    }

    private function validatedData(Request $request, string $type, array $fields, ?int $id = null, ?Model $currentRecord = null): array
    {
        $rules = [];
        $uploadFields = [];

        foreach ($fields as $key => $field) {
            $fieldType = $field['type'] ?? null;
            if (in_array($fieldType, ['image', 'video'], true)) {
                $uploadFields[$key] = $fieldType;
                $uploadKey = $key.'_upload';
                $rules[$uploadKey] = $fieldType === 'video'
                    ? ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime,video/x-m4v']
                    : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif'];
                continue;
            }
            if ($fieldType === 'repeater') {
                $rules[$key] = ['nullable', 'array', 'max:12'];
                $rules[$key.'.*'] = ['nullable', 'string', 'max:250'];
                continue;
            }
            $rules[$key] = $field['rules'];
        }

        $modelClass = $this->resource($type)['model'];
        $table = (new $modelClass())->getTable();
        if (isset($rules['slug'])) {
            $rules['slug'] = ['required', 'string', 'max:220', Rule::unique($table, 'slug')->ignore($id)];
        }
        if ($type === 'getting-here') {
            $rules['step_number'] = ['required', 'integer', 'min:1', 'max:50', Rule::unique($table, 'step_number')->ignore($id)];
        }

        if ($type === 'promotions') {
            $rules['ends_at'] = ['nullable', 'date', 'after_or_equal:starts_at'];
        }

        $data = $request->validate($rules);

        if ($type === 'journals' && filled($data['youtube_url'] ?? null)) {
            $youtube = parse_url((string) $data['youtube_url']);
            $host = strtolower((string) ($youtube['host'] ?? ''));
            if (!in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be', 'www.youtu.be'], true)) {
                throw ValidationException::withMessages(['youtube_url' => 'Please enter a valid YouTube watch, Shorts, or youtu.be link.']);
            }
        }

        if ($type === 'packages') {
            $normalPrice = isset($data['regular_price_eur']) && $data['regular_price_eur'] !== '' ? (float) $data['regular_price_eur'] : null;
            $salePrice = isset($data['sale_price_eur']) && $data['sale_price_eur'] !== '' ? (float) $data['sale_price_eur'] : null;
            if ($salePrice !== null && $normalPrice === null) {
                throw ValidationException::withMessages(['regular_price_eur' => 'Enter the normal price when you set a sale price.']);
            }
            if ($salePrice !== null && $normalPrice !== null && $salePrice >= $normalPrice) {
                throw ValidationException::withMessages(['sale_price_eur' => 'The sale price must be lower than the normal price.']);
            }
        }

        foreach ($fields as $key => $field) {
            if (($field['type'] ?? null) === 'checkbox') $data[$key] = $request->boolean($key);
        }
        if ($type === 'faqs' && filled($data['title'] ?? null)) {
            $data['title'] = Str::title(mb_strtolower(trim((string) $data['title'])));
        }
        if (array_key_exists('features', $fields)) {
            $data['features'] = collect(preg_split('/\r\n|\r|\n/', (string) ($data['features'] ?? '')))->map(fn ($item) => trim($item))->filter()->values()->all();
        }
        foreach ($fields as $key => $field) {
            if (($field['type'] ?? null) !== 'repeater') continue;
            $items = $request->boolean($key.'_present') ? $request->input($key, []) : ($data[$key] ?? []);
            $data[$key] = collect(is_array($items) ? $items : [])->map(fn ($item) => trim((string) $item))->filter()->unique()->take(12)->values()->all();
        }

        foreach ($uploadFields as $key => $fieldType) {
            $uploadKey = $key.'_upload';
            unset($data[$uploadKey]);
            if ($request->hasFile($uploadKey)) {
                $currentPath = $currentRecord?->getAttribute($key);
                $folder = $type === 'gallery'
                    ? ($fieldType === 'video' ? 'gallery/videos' : 'gallery/images')
                    : 'content';
                $data[$key] = $request->file($uploadKey)->store($folder, 'public');
                $this->deleteStoredFileIfLocal(is_string($currentPath) ? $currentPath : null);
            } elseif ($currentRecord && filled($currentRecord->getAttribute($key)) && preg_match('/^(https?:)?\/\//i', (string) $currentRecord->getAttribute($key))) {
                // Old remote media values are not treated as uploaded content.
                $data[$key] = null;
            }
        }

        if ($type === 'gallery') {
            $newType = $data['media_type'] ?? $currentRecord?->media_type ?? 'image';
            $oldType = $currentRecord?->media_type;
            if ($currentRecord && $oldType && $oldType !== $newType) {
                $clearKeys = $newType === 'image' ? ['video_path', 'poster_path'] : ['image_path'];
                foreach ($clearKeys as $key) {
                    $oldPath = $currentRecord->getAttribute($key);
                    $this->deleteStoredFileIfLocal(is_string($oldPath) ? $oldPath : null);
                    $data[$key] = null;
                }
            }
            if ($newType === 'image') {
                $oldVideo = $currentRecord?->video_path;
                if (!$currentRecord || $oldType !== 'video') $data['video_path'] = null;
                if (!$currentRecord || $oldType !== 'video') $data['poster_path'] = null;
            } else {
                $oldImage = $currentRecord?->image_path;
                if (!$currentRecord || $oldType !== 'image') $data['image_path'] = null;
            }
        }

        $this->generateSeoMetadata($type, $data);
        return $data;
    }

    private function fieldOptions(string $type): array
    {
        if ($type !== 'promotions') return [];

        return [
            'package_id' => SurfPackage::query()
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->get()
                ->mapWithKeys(function (SurfPackage $package): array {
                    $currentPrice = '€'.number_format($package->displayPrice(), 2);
                    $normalPrice = $package->crossedOutPrice();
                    $priceLabel = $normalPrice !== null
                        ? $currentPrice.' (was €'.number_format($normalPrice, 2).')'
                        : $currentPrice;

                    return [
                        $package->id => $package->title.' — '.$priceLabel.' / person / night'.($package->is_published ? '' : ' (disabled)'),
                    ];
                })->all(),
        ];
    }

    private function applyPublicationRules(Request $request, string $type, array &$data): void
    {
        // Every non-Journal, non-package record is published immediately after creation.
        if (in_array($type, ['destinations', 'getting-here', 'facilities', 'faqs', 'gallery'], true)) {
            $data['is_published'] = true;
        }

        // Journal can remain a draft; Packages can be explicitly enabled or disabled.
        if (in_array($type, ['journals', 'packages'], true)) {
            $data['is_published'] = $request->boolean('is_published');
        }
    }

    /** Generate editorial SEO metadata from the current content instead of asking editors to fill duplicate fields. */
    private function generateSeoMetadata(string $type, array &$data): void
    {
        $title = trim((string) ($data['title'] ?? ''));
        if ($title === '') return;

        $suffix = match ($type) {
            'destinations' => ' | Mentawai Surf Journey',
            'packages' => ' | Mentawai Surf Packages',
            'journals' => ' | Mentawai Surf Journey Journal',
            default => null,
        };
        if ($suffix === null) return;

        $descriptionSource = match ($type) {
            'destinations' => filled($data['excerpt'] ?? null) ? $data['excerpt'] : ($data['description'] ?? ''),
            'journals' => filled($data['excerpt'] ?? null) ? $data['excerpt'] : ($data['body'] ?? ''),
            'packages' => $data['description'] ?? '',
            default => '',
        };
        $plainDescription = html_entity_decode(strip_tags((string) $descriptionSource), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plainDescription = preg_replace('/\s+/u', ' ', trim($plainDescription)) ?: '';
        if ($plainDescription === '') $plainDescription = 'Explore '.$title.' with Mentawai Surf Journey and our local hosting partner.';

        if (!filled($data['seo_title'] ?? null)) $data['seo_title'] = Str::limit($title.$suffix, 190, '');
        if (!filled($data['seo_description'] ?? null)) $data['seo_description'] = Str::limit($plainDescription, 155, '');
    }

    private function deleteStoredFileIfLocal(?string $path): void
    {
        if (! filled($path) || preg_match('/^(https?:)?\/\//i', $path) || str_starts_with($path, '/')) return;
        if (! str_starts_with($path, 'content/') && ! str_starts_with($path, 'gallery/')) return;
        Storage::disk('public')->delete($path);
    }
}

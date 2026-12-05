@extends('layouts.app')
@section('content')
<section class="container-shell admin-shell"><div class="admin-heading-row"><div><p class="eyebrow">CONTENT MANAGEMENT</p><h1>{{ $trash ? 'Archive' : $resource['label'] }}.</h1><p>{{ $trash ? 'Restore an archived record or permanently delete it.' : 'New stay details, FAQs and gallery media publish automatically. Journal supports drafts, while packages can be enabled or disabled.' }}</p></div>@unless($trash)<a href="{{ route('admin.content.create', $type) }}" class="button button-dark" data-spa>Add {{ strtolower($resource['singular']) }} <span>＋</span></a>@endunless</div>
@include('admin.partials-nav')
<div class="admin-panel"><div class="admin-panel-header"><h2>{{ $trash ? 'Archived records' : 'All '.strtolower($resource['label']) }}</h2><div class="table-actions"><a class="small-action" href="{{ route('admin.content.index', $type) }}" data-spa>Active records</a><a class="small-action" href="{{ route('admin.content.trash', $type) }}" data-spa>Archive</a></div></div>
@if(!$trash)<div class="admin-panel-body"><form class="admin-search" action="{{ route('admin.content.index', $type) }}" method="GET" data-spa><input name="q" value="{{ $term }}" placeholder="Search {{ strtolower($resource['label']) }}…" aria-label="Search content"><button class="button button-dark button-small" type="submit">Search ↗</button>@if($term)<a class="small-action" href="{{ route('admin.content.index', $type) }}" data-spa>Clear</a>@endif</form></div>@endif
<div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Content</th><th>Status</th><th>Last updated</th><th>Actions</th></tr></thead><tbody>
@forelse($records as $record)<tr><td>
@if($type === 'facilities' && !$trash)
    <div class="admin-content-row">
        <img class="admin-content-thumb" src="{{ content_image($record->image_path) }}" alt="" loading="lazy">
        <div class="admin-content-row-copy"><strong>{{ $record->title }}</strong><span class="admin-comment-meta">{{ $record->category ?: 'Stay detail' }}@if($record->guest_capacity) · {{ $record->guest_capacity }} guests @endif</span>@if($record->room_size)<span class="admin-content-submeta">{{ $record->room_size }}</span>@endif</div>
    </div>
@else
    <div>{{ $record->title ?? $record->author_name ?? ('Record #'.$record->id) }}</div>
    <span class="admin-comment-meta">@if(isset($record->step_number))Step {{ $record->step_number }} · {{ $record->stage_label }}@elseif(isset($record->category)){{ $record->category }}@else{{ $record->slug ?? ($record->country ?? '') }}@endif</span>
@endif
</td><td>@if($trash)<span class="status-pill">Archived</span>@elseif($type === 'promotions')<span class="status-pill {{ $record->statusLabel() === 'Active' ? 'status-pill-live' : '' }}">{{ $record->statusLabel() }}</span>@elseif(isset($record->is_published))<span class="status-pill {{ $record->is_published ? 'status-pill-live' : '' }}">{{ $type === 'packages' ? ($record->is_published ? 'Active' : 'Disabled') : ($record->is_published ? 'Published' : 'Draft') }}</span>@else<span class="status-pill status-pill-live">Active</span>@endif
@if($type === 'facilities' && !$trash)
    @php($availabilityLabel = ['available' => 'Available', 'on_request' => 'On request', 'confirm_with_host' => 'Confirm with host', 'not_available' => 'Not available'][$record->availability_status ?? 'confirm_with_host'] ?? 'Confirm with host')
    <span class="status-pill status-pill-internal {{ ($record->availability_status ?? '') === 'available' ? 'status-pill-live' : '' }}">{{ $availabilityLabel }} <small>internal</small></span>
@endif
</td><td>{{ optional($record->updated_at)->format('M d, Y') }}</td><td><div class="table-actions">
@if($trash)<form action="{{ route('admin.content.restore', [$type, $record->id]) }}" method="POST" data-spa>@csrf<button class="small-action" type="submit">Restore</button></form><form action="{{ route('admin.content.force-delete', [$type, $record->id]) }}" method="POST" data-spa data-confirm="Permanently delete this record? This cannot be undone.">@csrf @method('DELETE')<button class="small-action small-action-danger" type="submit">Delete permanently</button></form>
@else<a class="small-action" href="{{ route('admin.content.edit', [$type, $record->id]) }}" data-spa>Edit</a><form action="{{ route('admin.content.destroy', [$type, $record->id]) }}" method="POST" data-spa data-confirm="Archive this record? It can be restored later.">@csrf @method('DELETE')<button class="small-action" type="submit">Archive</button></form>@endif
</div></td></tr>@empty<tr><td colspan="4" class="empty-admin">No records to display.</td></tr>@endforelse
</tbody></table></div><div class="admin-panel-body pagination-links">{{ $records->links() }}</div></div></section>
@endsection

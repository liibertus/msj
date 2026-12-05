<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\JournalActivityNotification;
use App\Models\GettingHereStep;
use App\Models\Facility;
use App\Models\Destination;
use App\Models\JournalComment;
use App\Models\JournalPost;
use App\Models\SurfPackage;
use App\Models\Promotion;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $activityNotifications = JournalActivityNotification::query()
            ->with(['actor', 'post', 'comment'])
            ->latest()
            ->paginate(20, ['*'], 'activity_page');

        return view('admin.dashboard', [
            'stats' => [
                'destinations' => Destination::count(), 'packages' => SurfPackage::count(), 'promotions' => Promotion::count(), 'journals' => JournalPost::count(),
                'getting_here_steps' => GettingHereStep::count(), 'facilities' => Facility::count(), 'faqs' => Faq::count(), 'gallery' => GalleryItem::count(),
                'guests' => User::role('guest')->count(), 'pending_comments' => JournalComment::count(),
                'unread_inquiries' => ContactMessage::where('is_read', false)->count(),
                'unread_activities' => JournalActivityNotification::unread()->count(),
            ],
            'activityNotifications' => $activityNotifications,
            'seo' => ['title' => 'Dashboard | Mentawai Surf Journey', 'description' => 'Manage Mentawai Surf Journey website content.'],
        ]);
    }
}

@extends('layouts.app')
@section('content')
<section class="container-shell admin-shell">
    <div class="admin-heading-row"><div><p class="eyebrow">MENTAWAI SURF JOURNEY / CMS</p><h1>Dashboard.</h1><p>Welcome back, {{ auth()->user()->name }}. Manage the content that powers your website.</p></div><a href="{{ route('home') }}" class="button button-dark" data-spa>View website <span>↗</span></a></div>
    @include('admin.partials-nav')
    <div class="stats-grid" data-aos="fade-up"><div class="stat-card"><span>Active destinations</span><strong>{{ $stats['destinations'] }}</strong></div><div class="stat-card"><span>Surf packages</span><strong>{{ $stats['packages'] }}</strong></div><div class="stat-card"><span>Promotions</span><strong>{{ $stats['promotions'] }}</strong></div><div class="stat-card"><span>Journal articles</span><strong>{{ $stats['journals'] }}</strong></div><div class="stat-card"><span>Getting Here steps</span><strong>{{ $stats['getting_here_steps'] }}</strong></div><div class="stat-card"><span>Stay details</span><strong>{{ $stats['facilities'] }}</strong></div><div class="stat-card"><span>FAQ entries</span><strong>{{ $stats['faqs'] }}</strong></div><div class="stat-card"><span>Gallery items</span><strong>{{ $stats['gallery'] }}</strong></div><div class="stat-card"><span>Guest accounts</span><strong>{{ $stats['guests'] }}</strong></div><div class="stat-card"><span>Community messages</span><strong>{{ $stats['pending_comments'] }}</strong></div><div class="stat-card"><span>Unread activity alerts</span><strong>{{ $stats['unread_activities'] }}</strong></div><div class="stat-card"><span>Unread inquiries</span><strong>{{ $stats['unread_inquiries'] }}</strong></div></div>

    <div class="admin-panel activity-notifications-panel" id="activity-notifications">
        <div class="admin-panel-header"><div><p class="eyebrow" style="margin:0 0 5px">LIVE COMMUNITY ACTIVITY</p><h2>Notifications</h2></div><span class="notification-count-pill">{{ $stats['unread_activities'] }} unread</span></div>
        <div class="activity-notification-list">
            @forelse($activityNotifications as $notification)
                @php
                    $actorName = $notification->actor?->name ?: 'A guest';
                    $isComment = $notification->activity_type === 'comment';
                    $postTitle = $notification->post?->title ?: 'a journal article';
                    $preview = $isComment ? ($notification->comment?->body ?: 'A comment was added.') : 'Liked this journal article.';
                @endphp
                <article class="activity-notification {{ $notification->read_at ? 'is-read' : 'is-unread' }}">
                    <span class="activity-notification-icon" aria-hidden="true">{{ $isComment ? '↳' : '♥' }}</span>
                    <div class="activity-notification-copy">
                        <div class="activity-notification-heading"><strong>{{ $actorName }}</strong><span>{{ $isComment ? 'commented on' : 'liked' }}</span><a href="{{ $notification->post ? route('journal.show', $notification->post->slug) : route('admin.dashboard') }}" target="_blank" rel="noopener">{{ $postTitle }}</a></div>
                        <p>{{ \Illuminate\Support\Str::limit($preview, 170) }}</p>
                        <time datetime="{{ $notification->created_at->toAtomString() }}">{{ $notification->created_at->diffForHumans() }}</time>
                    </div>
                    <div class="activity-notification-action">
                        @if(!$notification->read_at && $notification->post)
                            <form action="{{ route('admin.activity-notifications.read', $notification) }}" method="POST" data-spa>@csrf<button type="submit" class="small-action notification-read-button">Read & open <span>↗</span></button></form>
                        @elseif($notification->read_at)
                            <span class="notification-read-label"><span aria-hidden="true">✓</span> Read</span>
                        @else
                            <span class="notification-read-label">Article unavailable</span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="activity-empty"><span class="activity-empty-icon">✦</span><strong>You’re all caught up.</strong><p>New guest likes and comments will appear here. Select Read & open to mark an alert as read and jump to its article.</p></div>
            @endforelse
        </div>
        <div class="admin-panel-body activity-panel-footer"><a href="{{ route('admin.comments.index') }}" class="text-link" data-spa>Open conversation inbox <span>↗</span></a><div class="pagination-links">{{ $activityNotifications->links() }}</div></div>
    </div>

    <div class="admin-panel"><div class="admin-panel-header"><h2>Quick actions</h2><span class="eyebrow" style="margin:0">CONTENT MANAGEMENT</span></div><div class="admin-panel-body"><div class="admin-shortcuts"><a class="admin-shortcut" href="{{ route('admin.content.create', 'packages') }}" data-spa><strong>Add a surf package</strong><span>↗</span></a><a class="admin-shortcut" href="{{ route('admin.content.create', 'promotions') }}" data-spa><strong>Create a promotion</strong><span>↗</span></a><a class="admin-shortcut" href="{{ route('admin.content.create', 'destinations') }}" data-spa><strong>Add a destination</strong><span>↗</span></a><a class="admin-shortcut" href="{{ route('admin.content.create', 'journals') }}" data-spa><strong>Write a journal article</strong><span>↗</span></a><a class="admin-shortcut" href="{{ route('admin.content.create', 'getting-here') }}" data-spa><strong>Add a Getting Here step</strong><span>↗</span></a><a class="admin-shortcut" href="{{ route('admin.content.create', 'facilities') }}" data-spa><strong>Add stay details</strong><span>↗</span></a><a class="admin-shortcut" href="{{ route('admin.content.create', 'faqs') }}" data-spa><strong>Add a FAQ</strong><span>↗</span></a><a class="admin-shortcut" href="{{ route('admin.content.create', 'gallery') }}" data-spa><strong>Add gallery media</strong><span>↗</span></a><a class="admin-shortcut" href="{{ route('admin.settings') }}" data-spa><strong>Update website settings</strong><span>↗</span></a></div></div></div>
    <p class="admin-intro">Journal comments and replies publish immediately. Guest likes and comments create activity notifications. Archive actions for other CMS content continue to use Laravel SoftDeletes.</p>
</section>
@endsection

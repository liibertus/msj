<nav class="admin-nav" aria-label="CMS navigation">
    @php($unreadJournalActivities = \App\Models\JournalActivityNotification::unread()->count())
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" data-spa>Dashboard @if($unreadJournalActivities > 0)<span class="admin-nav-notification-badge">{{ $unreadJournalActivities > 99 ? '99+' : $unreadJournalActivities }}</span>@endif</a>
    <a href="{{ route('admin.content.index', 'packages') }}" class="{{ request()->is('admin/content/packages*') ? 'active' : '' }}" data-spa>Packages</a>
    <a href="{{ route('admin.content.index', 'promotions') }}" class="{{ request()->is('admin/content/promotions*') ? 'active' : '' }}" data-spa>Promotions</a>
    <a href="{{ route('admin.content.index', 'destinations') }}" class="{{ request()->is('admin/content/destinations*') ? 'active' : '' }}" data-spa>Destinations</a>
    <a href="{{ route('admin.content.index', 'getting-here') }}" class="{{ request()->is('admin/content/getting-here*') ? 'active' : '' }}" data-spa>Getting Here</a>
    <a href="{{ route('admin.content.index', 'facilities') }}" class="{{ request()->is('admin/content/facilities*') ? 'active' : '' }}" data-spa>Stay & Accommodation</a>
    <a href="{{ route('admin.content.index', 'faqs') }}" class="{{ request()->is('admin/content/faqs*') ? 'active' : '' }}" data-spa>FAQ</a>
    <a href="{{ route('admin.content.index', 'gallery') }}" class="{{ request()->is('admin/content/gallery*') ? 'active' : '' }}" data-spa>Gallery</a>
    <a href="{{ route('admin.content.index', 'journals') }}" class="{{ request()->is('admin/content/journals*') ? 'active' : '' }}" data-spa>Journal</a>
    <a href="{{ route('admin.comments.index') }}" class="{{ request()->routeIs('admin.comments.*') ? 'active' : '' }}" data-spa>Comments</a>
    <a href="{{ route('admin.inquiries.index') }}" class="{{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}" data-spa>Inquiries</a>
    <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}" data-spa>Site settings</a>
    <a href="{{ route('home') }}" target="_blank" rel="noopener">View website ↗</a>
</nav>

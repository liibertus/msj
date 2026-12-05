@extends('layouts.app')
@section('content')
<section class="container-shell admin-shell">
    <div class="admin-heading-row"><div><p class="eyebrow">INCOMING TRIP REQUESTS</p><h1>Trip inquiries.</h1><p>Follow up with travellers who submitted a Mentawai Surf Journey enquiry.</p></div></div>
    @include('admin.partials-nav')
    <div class="admin-panel">
        <div class="admin-panel-header"><h2>Recent enquiries</h2><span class="status-pill">{{ $messages->total() }} total</span></div>
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Guest</th><th>Trip details</th><th>Message</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        @forelse($messages as $message)
            <tr>
                <td>{{ $message->name }}<br><span class="admin-comment-meta">{{ $message->email }}</span>@if($message->phone_number)<br><span class="admin-comment-meta">{{ $message->phone_country_code }} {{ $message->phone_number }}</span>@endif</td>
                <td>{{ $message->check_in ? $message->check_in->format('d M Y') : ($message->travel_dates ?: 'Dates not provided') }}@if($message->check_out)<br>to {{ $message->check_out->format('d M Y') }}@endif<br><span class="admin-comment-meta">{{ $message->guests ?: 'Guest count unknown' }} guests · {{ $message->package_interest ?: 'Package undecided' }}</span></td>
                <td>{{ \Illuminate\Support\Str::limit($message->message, 130) }}</td>
                <td><span class="status-pill {{ !$message->is_read ? 'status-pill-live' : '' }}">{{ $message->is_read ? 'Read' : 'Unread' }}</span></td>
                <td><div class="table-actions">@unless($message->is_read)<form action="{{ route('admin.inquiries.read', $message) }}" method="POST" data-spa>@csrf<button class="small-action" type="submit">Mark read</button></form>@endunless<a class="small-action" href="mailto:{{ $message->email }}?subject={{ rawurlencode('Mentawai Surf Journey trip enquiry') }}">Reply by email ↗</a>@if($message->phone_number)@endif<form action="{{ route('admin.inquiries.destroy', $message) }}" method="POST" data-spa data-confirm="Archive this enquiry?">@csrf @method('DELETE')<button class="small-action" type="submit">Archive</button></form></div></td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty-admin">No inquiries have been received yet.</td></tr>
        @endforelse
        </tbody></table></div>
        <div class="admin-panel-body pagination-links">{{ $messages->links() }}</div>
    </div>
</section>
@endsection

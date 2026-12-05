@if (session('status') || session('success') || session('error') || $errors->any())
    <div class="container-shell flash-wrap site-toast-stack" data-toast-stack aria-live="polite" aria-atomic="false">
        @if(session('status') || session('success'))
            <section class="site-toast site-toast-success" role="status" data-toast>
                <span class="site-toast-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg></span>
                <div class="site-toast-copy"><strong>All set</strong><p>{{ session('status') ?: session('success') }}</p></div>
                <button type="button" class="site-toast-close" aria-label="Dismiss message" data-dismiss-flash>×</button>
                <span class="site-toast-progress" aria-hidden="true"></span>
            </section>
        @endif
        @if(session('error') || $errors->any())
            <section class="site-toast site-toast-error" role="alert" data-toast>
                <span class="site-toast-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 8v5m0 4h.01M10.2 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.6 0Z"/></svg></span>
                <div class="site-toast-copy"><strong>{{ session('error') ? 'Something needs attention' : 'Please check the form' }}</strong>
                    @if(session('error'))<p>{{ session('error') }}</p>@else<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
                </div>
                <button type="button" class="site-toast-close" aria-label="Dismiss message" data-dismiss-flash>×</button>
            </section>
        @endif
    </div>
@endif

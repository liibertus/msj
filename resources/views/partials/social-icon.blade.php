@php($platform = $platform ?? 'website')
<svg class="social-brand-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
    @switch($platform)
        @case('instagram')
            <rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.7" r=".8" fill="currentColor" stroke="none"/>
            @break
        @case('facebook')
            <path d="M14.2 21v-8h2.7l.5-3h-3.2V8.1c0-.9.3-1.5 1.6-1.5h1.8V3.8c-.4-.1-1.5-.2-2.7-.2-2.8 0-4.6 1.7-4.6 4.8V10H7.5v3h2.8v8h3.9Z" fill="currentColor" stroke="none"/>
            @break
        @case('tiktok')
            <path d="M14 3v11.1a3.2 3.2 0 1 1-2.6-3.1V7.8a6.3 6.3 0 1 0 5.8 6.3V9.4a8 8 0 0 0 4 1.1V7.3A4.8 4.8 0 0 1 16.5 3H14Z" fill="currentColor" stroke="none"/>
            @break
        @case('youtube')
            <rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="m10 9 5 3-5 3V9Z" fill="currentColor" stroke="none"/>
            @break
        @case('x')
            <path d="M18.9 2H22l-7 8 8.2 12h-6.5l-5.1-7.2L5.3 22H2.1l7.5-8.7L1.7 2h6.7l4.6 6.8L18.9 2Zm-1.1 17.9h1.7L7.7 4H5.9l11.9 15.9Z" fill="currentColor" stroke="none"/>
            @break
        @case('whatsapp')
            <path d="M20.1 11.6a8 8 0 0 1-11.9 7L4 19.8l1.2-4A8 8 0 1 1 20.1 11.6Z"/><path d="M9 8.2c.2-.4.4-.4.7-.4h.5c.2 0 .3.1.4.4l.7 1.7c.1.2.1.4-.1.6l-.5.6c-.2.2-.2.4 0 .6.5.9 1.3 1.6 2.2 2.1.2.1.4.1.6-.1l.7-.8c.2-.2.4-.2.6-.1l1.6.8c.3.1.3.3.3.5-.1.6-.5 1.1-1 1.3-.7.3-1.6.2-2.7-.3-1.4-.6-3.1-2.1-4-3.5-.6-1-.8-1.9-.5-2.6.1-.3.3-.6.5-.8Z" fill="currentColor" stroke="none"/>
            @break
        @case('linkedin')
            <path d="M4 9h3v11H4zM5.5 4a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6ZM10 9h2.9v1.5c.5-1 1.5-1.8 3.2-1.8 3.2 0 3.9 2.1 3.9 4.8V20h-3v-5.8c0-1.4 0-3.1-1.9-3.1s-2.1 1.5-2.1 3V20h-3V9Z" fill="currentColor" stroke="none"/>
            @break
        @case('pinterest')
            <circle cx="12" cy="12" r="9"/><path d="m10.2 15.5-.8 4.2 2-1.8 1-3.3c.4.7 1.1 1.3 2.3 1.3 2.7 0 4.4-2.5 4.4-5.8 0-2.5-2.1-4.8-5.5-4.8-4 0-6.1 2.9-6.1 5.3 0 1.5.6 2.9 1.8 3.4.2.1.4 0 .5-.2l.2-.8c.1-.3.1-.4-.1-.6-.4-.5-.7-1.1-.7-2 0-2.6 1.9-4.9 4.8-4.9 2.6 0 4 1.6 4 3.8 0 2.9-1.3 5.3-3.2 5.3-1 0-1.7-.8-1.4-1.8l.8-3.2c.3-1.1.1-2-.9-2-1.2 0-2.1 1.3-2.1 3 0 1.1.4 1.8.4 1.8Z" fill="currentColor" stroke="none"/>
            @break
        @case('threads')
            <path d="M18.8 10.2c-.5-4.1-3-6.5-6.8-6.5-4.4 0-7.2 3.3-7.2 8.3 0 5.1 2.8 8.4 7.3 8.4 3.8 0 6.4-2 6.4-5 0-2.2-1.3-3.7-3.8-4.3-1-.3-2-.4-3.1-.4v2.2c1.1 0 2 .1 2.8.4 1.3.4 1.9 1.1 1.9 2.2 0 1.6-1.4 2.7-3.9 2.7-3.2 0-5.1-2.4-5.1-6.2 0-3.8 1.8-6.1 4.8-6.1 2.4 0 3.9 1.4 4.4 4.2l2.3-.1Z" fill="currentColor" stroke="none"/>
            @break
        @case('telegram')
            <circle cx="12" cy="12" r="9"/><path d="m6.5 11.6 10.9-4.2c.5-.2.9.1.7.8l-1.9 9.1c-.1.6-.5.7-1 .4l-3-2.2-1.5 1.5c-.2.2-.4.2-.5.1l.2-3.2 5.8-5.2c.2-.2 0-.3-.3-.1l-7.2 4.5-3.1-1c-.7-.2-.7-.5.9-.5Z" fill="currentColor" stroke="none"/>
            @break
        @case('twitch')
            <path d="M5 3h17v12l-5 5h-4l-3 2v-2H5V3Zm2 2v13h4v1l2-1h3l4-4V5H7Z" fill="currentColor" stroke="none"/><path d="M11 8h2v5h-2zm5 0h2v5h-2z" fill="currentColor" stroke="none"/>
            @break
        @case('discord')
            <path d="M19.6 5.8A18 18 0 0 0 15.3 4l-.5 1a16 16 0 0 0-5.6 0l-.5-1a18 18 0 0 0-4.3 1.8C1.7 9.8 1 13.7 1.4 17.5a17 17 0 0 0 5.3 2.7l1.1-1.8-1.7-.8.4-.3a12 12 0 0 0 11 0l.4.3-1.7.8 1.1 1.8a17 17 0 0 0 5.3-2.7c.5-4.4-.8-8.3-3-11.7ZM8.7 14.8c-1 0-1.7-.9-1.7-2s.8-2 1.7-2 1.7.9 1.7 2-.7 2-1.7 2Zm6.6 0c-1 0-1.7-.9-1.7-2s.8-2 1.7-2 1.7.9 1.7 2-.7 2-1.7 2Z" fill="currentColor" stroke="none"/>
            @break
        @case('snapchat')
            <path d="M12 3c-2.5 0-4 1.8-4 4.3 0 1.4.2 2.3-.1 3.1-.2.7-.8 1.5-2 1.8-.6.2-.7.6-.3 1 .4.4 1.3.6 1.8.7.3.1.3.6.1 1.1-.2.4-.7 1-1.5 1.4-.7.3-.9.7-.4 1 .4.3 1 .3 1.7.3.6 0 1 .2 1.5.7.8.8 1.8 1.2 3.2 1.2s2.4-.4 3.2-1.2c.5-.5.9-.7 1.5-.7.7 0 1.3 0 1.7-.3.5-.3.3-.7-.4-1-.8-.4-1.3-1-1.5-1.4-.2-.5-.2-1 .1-1.1.5-.1 1.4-.3 1.8-.7.4-.4.3-.8-.3-1-1.2-.3-1.8-1.1-2-1.8-.3-.8-.1-1.7-.1-3.1C16 4.8 14.5 3 12 3Z" fill="currentColor" stroke="none"/>
            @break
        @case('spotify')
            <circle cx="12" cy="12" r="9"/><path d="M6.5 9.2c3.7-1.1 7.8-.8 10.9 1.1M7.1 12.2c3.1-.8 6.5-.5 9.2 1M7.7 15c2.5-.6 5-.3 7.2.9"/>
            @break
        @default
            <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>
    @endswitch
</svg>

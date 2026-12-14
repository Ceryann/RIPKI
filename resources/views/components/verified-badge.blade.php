{{-- Lencana centang perusahaan terverifikasi oleh Admin RIPKI. Pakai: <x-verified-badge :user="$job->employer" /> --}}
@props(['user' => null, 'variant' => 'default', 'withLabel' => false])
@if ($user?->company_verified_at)
    @once
        <style>
            .ripki-verified-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 16px;
                height: 16px;
                border-radius: 999px;
                background: #059669;
                color: #ffffff;
                vertical-align: middle;
                flex-shrink: 0;
                box-shadow: 0 1px 3px rgba(5, 150, 105, 0.35);
            }

            .ripki-verified-icon svg {
                width: 11px;
                height: 11px;
                fill: currentColor;
            }

            .ripki-verified-icon--hero {
                width: 22px;
                height: 22px;
                background: #10b981;
                box-shadow: 0 2px 8px rgba(16, 185, 129, 0.45);
            }

            .ripki-verified-icon--hero svg {
                width: 14px;
                height: 14px;
            }

            .ripki-verified-pill {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 2px 9px;
                border-radius: 999px;
                font-family: 'Lato', 'Poppins', system-ui, sans-serif;
                font-size: 11.5px;
                font-weight: 700;
                line-height: 1.3;
                white-space: nowrap;
                vertical-align: middle;
                background: #ecfdf5;
                color: #047857;
                border: 1px solid rgba(5, 150, 105, 0.28);
            }

            .ripki-verified-pill svg {
                width: 12px;
                height: 12px;
                flex-shrink: 0;
                fill: currentColor;
            }
        </style>
    @endonce
    @if ($withLabel)
        <span title="Perusahaan Terverifikasi oleh Admin RIPKI"
              aria-label="Perusahaan Terverifikasi"
              {{ $attributes->class(['ripki-verified-pill']) }}>
            <svg viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
            Terverifikasi
        </span>
    @else
        <span title="Perusahaan Terverifikasi oleh Admin RIPKI"
              aria-label="Perusahaan Terverifikasi"
              {{ $attributes->class(['ripki-verified-icon', 'ripki-verified-icon--hero' => $variant === 'hero']) }}>
            <svg viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
        </span>
    @endif
@endif

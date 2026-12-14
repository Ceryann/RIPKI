{{-- Lencana HRD / perusahaan terverifikasi oleh Admin RIPKI. Pakai: <x-verified-badge :user="$job->employer" /> --}}
@props(['user' => null, 'variant' => 'default', 'label' => 'HRD Terverifikasi'])
@if ($user?->company_verified_at)
    @once
        <style>
            .ripki-verified-badge {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 2px 8px;
                border-radius: 999px;
                font-family: 'Lato', 'Poppins', system-ui, sans-serif;
                font-size: 11px;
                font-weight: 700;
                line-height: 1.3;
                letter-spacing: 0.01em;
                white-space: nowrap;
                vertical-align: middle;
                background: #ecfdf5;
                color: #047857;
                border: 1px solid rgba(5, 150, 105, 0.28);
            }

            .ripki-verified-badge svg {
                width: 12px;
                height: 12px;
                flex-shrink: 0;
                fill: currentColor;
            }

            .ripki-verified-badge--hero {
                background: rgba(16, 185, 129, 0.22);
                color: #d1fae5;
                border-color: rgba(110, 231, 183, 0.55);
            }
        </style>
    @endonce
    <span title="HRD / Perusahaan ini sudah diverifikasi oleh Admin RIPKI"
          {{ $attributes->class(['ripki-verified-badge', 'ripki-verified-badge--hero' => $variant === 'hero']) }}>
        <svg viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
        {{ $label }}
    </span>
@endif

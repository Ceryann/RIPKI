@php
    $applicant = $application->name;
    $headline = match ($kind) {
        'proposed' => "Halo {$applicant}, {$job->company} mengundang Anda wawancara untuk posisi {$job->title}.",
        'cancelled' => "Halo {$applicant}, jadwal wawancara untuk posisi {$job->title} di {$job->company} dibatalkan oleh HR.",
        'confirmed' => "{$applicant} mengonfirmasi jadwal wawancara untuk posisi {$job->title}.",
        'declined' => "{$applicant} menolak jadwal wawancara untuk posisi {$job->title}.",
        default => $audience === 'employer'
            ? "Pengingat: wawancara dengan {$applicant} untuk posisi {$job->title} segera dimulai."
            : "Halo {$applicant}, pengingat: wawancara Anda untuk posisi {$job->title} di {$job->company} segera dimulai.",
    };
    $locationUrl = $interview->locationUrl();
@endphp
<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:24px;background:#f8fafc;font-family:Arial,Helvetica,sans-serif;color:#1e293b;line-height:1.5">
    <div style="max-width:520px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;padding:24px">
        <p style="margin:0 0 16px;font-size:16px">{{ $headline }}</p>

        <table style="width:100%;border-collapse:collapse;font-size:14px">
            <tr><td style="padding:6px 0;color:#64748b;width:120px">Waktu</td><td style="padding:6px 0">{{ $interview->scheduleLabel() }}</td></tr>
            <tr><td style="padding:6px 0;color:#64748b">Durasi</td><td style="padding:6px 0">{{ $interview->duration_minutes }} menit</td></tr>
            <tr><td style="padding:6px 0;color:#64748b">Format</td><td style="padding:6px 0">{{ $interview->modeLabel() }}</td></tr>
            <tr>
                <td style="padding:6px 0;color:#64748b">{{ $interview->mode === 'online' ? 'Tautan' : 'Lokasi' }}</td>
                <td style="padding:6px 0">
                    @if ($locationUrl)
                        <a href="{{ $locationUrl }}" style="color:#4338ca">{{ $interview->location }}</a>
                    @else
                        {{ $interview->location }}
                    @endif
                </td>
            </tr>
            @if (filled($interview->note))
                <tr><td style="padding:6px 0;color:#64748b;vertical-align:top">Catatan</td><td style="padding:6px 0;white-space:pre-line">{{ $interview->note }}</td></tr>
            @endif
            @if (in_array($kind, ['confirmed', 'declined'], true) && filled($interview->response_note))
                <tr><td style="padding:6px 0;color:#64748b;vertical-align:top">Catatan pelamar</td><td style="padding:6px 0;white-space:pre-line">{{ $interview->response_note }}</td></tr>
            @endif
        </table>

        @if ($kind === 'proposed')
            <p style="margin:16px 0 0;font-size:14px">Buka halaman lamaran Anda untuk mengonfirmasi atau menolak jadwal ini.</p>
        @endif

        <p style="margin:20px 0 0">
            <a href="{{ $openUrl }}" style="display:inline-block;background:#4338ca;color:#ffffff;text-decoration:none;padding:10px 16px;border-radius:6px;font-size:14px">Buka lamaran</a>
        </p>
        <p style="margin:24px 0 0;font-size:12px;color:#94a3b8">Email otomatis dari RIPKI.</p>
    </div>
</body>
</html>

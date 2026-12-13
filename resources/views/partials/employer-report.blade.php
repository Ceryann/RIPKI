@if ($report && ($report['rated'] || $report['low_response']))
  <p style="font-size: 12px; margin: 8px 0; color: {{ $report['low_response'] ? '#b91c1c' : '#0e724d' }};">
    @if ($report['low_response'])
      <strong><i class="fa-solid fa-hourglass-half"></i> Kurang responsif.</strong>
    @endif
    @if ($report['rated'])
      HR membuka {{ $report['open_rate'] }}% lamaran{{ $report['average_days'] !== null ? ($report['average_days'] < 1 ? ', rata-rata kurang dari 1 hari' : ', rata-rata '.$report['average_days'].' hari') : '' }}.
    @endif
  </p>
@endif

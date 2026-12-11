@php
  $en = ($cv['lang'] ?? 'id') === 'en';
  $t = $en
    ? ['summary' => 'Professional Summary', 'exp' => 'Work Experience', 'edu' => 'Education', 'skills' => 'Skills', 'cert' => 'Certifications', 'lang' => 'Languages', 'gpa' => 'GPA']
    : ['summary' => 'Ringkasan Profesional', 'exp' => 'Pengalaman Kerja', 'edu' => 'Pendidikan', 'skills' => 'Keahlian', 'cert' => 'Sertifikasi', 'lang' => 'Bahasa', 'gpa' => 'IPK'];
@endphp
<!DOCTYPE html>
<html lang="{{ $en ? 'en' : 'id' }}">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>CV - {{ $cv['name'] }}</title>
<style>
  @page { margin: 34pt 40pt; }
  body { font-family: Helvetica, Arial, sans-serif; font-size: 10pt; line-height: 1.42; color: #111; }
  h1 { font-size: 20pt; margin: 0; letter-spacing: 0.2pt; }
  .headline { font-size: 11pt; margin-top: 2pt; color: #222; }
  .contact { font-size: 9pt; margin-top: 4pt; color: #333; }
  h2 { font-size: 10.5pt; text-transform: uppercase; letter-spacing: 1pt; border-bottom: 1pt solid #111; padding-bottom: 2pt; margin: 14pt 0 6pt; }
  .item { margin-bottom: 8pt; page-break-inside: avoid; }
  .role { font-weight: bold; }
  .meta { font-size: 9pt; color: #333; margin-top: 1pt; }
  ul { margin: 3pt 0 0 14pt; padding: 0; }
  li { margin-bottom: 1.5pt; }
  p { margin: 0; }
</style>
</head>
<body>

  <h1>{{ $cv['name'] }}</h1>
  @if (! empty($cv['headline']))<div class="headline">{{ $cv['headline'] }}</div>@endif
  @if (! empty($cv['contact']))<div class="contact">{{ implode(' | ', $cv['contact']) }}</div>@endif

  @if (! empty($cv['summary']))
    <h2>{{ $t['summary'] }}</h2>
    <p>{!! nl2br(e($cv['summary'])) !!}</p>
  @endif

  @if (! empty($cv['experiences']))
    <h2>{{ $t['exp'] }}</h2>
    @foreach ($cv['experiences'] as $e)
      <div class="item">
        <div class="role">{{ $e['title'] ?? '' }}{{ ! empty($e['company']) ? ' - '.$e['company'] : '' }}</div>
        @if (! empty($e['period']) || ! empty($e['location']))
          <div class="meta">{{ implode(' | ', array_filter([$e['period'] ?? null, $e['location'] ?? null])) }}</div>
        @endif
        @if (! empty($e['bullet_list']))
          <ul>@foreach ($e['bullet_list'] as $b)<li>{{ $b }}</li>@endforeach</ul>
        @endif
      </div>
    @endforeach
  @endif

  @if (! empty($cv['educations']))
    <h2>{{ $t['edu'] }}</h2>
    @foreach ($cv['educations'] as $ed)
      <div class="item">
        <div class="role">{{ $ed['degree'] ?? '' }}{{ ! empty($ed['school']) ? ' - '.$ed['school'] : '' }}</div>
        @if (! empty($ed['period']) || ! empty($ed['gpa']))
          <div class="meta">{{ implode(' | ', array_filter([$ed['period'] ?? null, ! empty($ed['gpa']) ? $t['gpa'].': '.$ed['gpa'] : null])) }}</div>
        @endif
      </div>
    @endforeach
  @endif

  @if (! empty($cv['skill_list']))
    <h2>{{ $t['skills'] }}</h2>
    <p>{{ implode(', ', $cv['skill_list']) }}</p>
  @endif

  @if (! empty($cv['cert_list']))
    <h2>{{ $t['cert'] }}</h2>
    <ul>@foreach ($cv['cert_list'] as $c)<li>{{ $c }}</li>@endforeach</ul>
  @endif

  @if (! empty($cv['language_list']))
    <h2>{{ $t['lang'] }}</h2>
    <p>{{ implode(', ', $cv['language_list']) }}</p>
  @endif

</body>
</html>

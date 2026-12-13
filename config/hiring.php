<?php

return [

    // Lamaran yang belum dibuka selama sekian hari dianggap terbengkalai.
    'unopened_days' => 14,

    // Jumlah minimal lamaran yang sudah bisa dinilai sebelum rapor HR ditampilkan.
    'rating_min_applications' => 3,

    // Jumlah lamaran terbengkalai sebelum lowongan HR diberi label "Kurang responsif".
    'low_response_overdue' => 3,

    // Jumlah lamaran terbengkalai sebelum HR tidak bisa memasang lowongan baru.
    'block_posting_overdue' => 5,

    // Jumlah laporan (dari akun berbeda) sebelum lowongan disembunyikan untuk ditinjau.
    'report_hide_threshold' => 3,

];

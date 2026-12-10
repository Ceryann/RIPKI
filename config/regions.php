<?php

/*
|--------------------------------------------------------------------------
| Data Wilayah untuk Peta Pulau
|--------------------------------------------------------------------------
|
| Struktur: pulau => [label, provinces => [provinsi => [daftar kota]]].
| Kunci pulau (sumatera, jawa, ...) harus sama dengan atribut data-island
| pada SVG di resources/views/partials/island-map.blade.php.
|
| Daftar kota sengaja berisi kota-kota utama saja. Untuk menambah kota,
| cukup tambahkan nama di array provinsi terkait; form HR dan peta
| akan langsung ikut menyesuaikan.
|
*/

return [

    'sumatera' => [
        'label' => 'Sumatera',
        'provinces' => [
            'Aceh' => ['Banda Aceh', 'Lhokseumawe', 'Langsa', 'Sabang'],
            'Sumatera Utara' => ['Medan', 'Binjai', 'Pematangsiantar', 'Tebing Tinggi', 'Padangsidimpuan'],
            'Sumatera Barat' => ['Padang', 'Bukittinggi', 'Payakumbuh', 'Solok'],
            'Riau' => ['Pekanbaru', 'Dumai', 'Siak'],
            'Kepulauan Riau' => ['Batam', 'Tanjungpinang', 'Bintan'],
            'Jambi' => ['Jambi', 'Sungai Penuh'],
            'Sumatera Selatan' => ['Palembang', 'Lubuklinggau', 'Prabumulih', 'Pagar Alam'],
            'Bengkulu' => ['Bengkulu'],
            'Lampung' => ['Bandar Lampung', 'Metro'],
            'Kepulauan Bangka Belitung' => ['Pangkalpinang', 'Tanjung Pandan'],
        ],
    ],

    'jawa' => [
        'label' => 'Jawa',
        'provinces' => [
            'DKI Jakarta' => ['Jakarta Pusat', 'Jakarta Utara', 'Jakarta Barat', 'Jakarta Selatan', 'Jakarta Timur'],
            'Banten' => ['Tangerang', 'Tangerang Selatan', 'Serang', 'Cilegon'],
            'Jawa Barat' => ['Bandung', 'Bekasi', 'Depok', 'Bogor', 'Cimahi', 'Cirebon', 'Sukabumi', 'Karawang'],
            'Jawa Tengah' => ['Semarang', 'Surakarta', 'Magelang', 'Salatiga', 'Pekalongan', 'Tegal'],
            'DI Yogyakarta' => ['Yogyakarta', 'Sleman', 'Bantul'],
            'Jawa Timur' => ['Surabaya', 'Malang', 'Sidoarjo', 'Gresik', 'Kediri', 'Batu', 'Madiun', 'Jember'],
        ],
    ],

    'kalimantan' => [
        'label' => 'Kalimantan',
        'provinces' => [
            'Kalimantan Barat' => ['Pontianak', 'Singkawang'],
            'Kalimantan Tengah' => ['Palangka Raya', 'Sampit'],
            'Kalimantan Selatan' => ['Banjarmasin', 'Banjarbaru'],
            'Kalimantan Timur' => ['Samarinda', 'Balikpapan', 'Bontang'],
            'Kalimantan Utara' => ['Tarakan', 'Tanjung Selor'],
        ],
    ],

    'sulawesi' => [
        'label' => 'Sulawesi',
        'provinces' => [
            'Sulawesi Utara' => ['Manado', 'Bitung', 'Tomohon'],
            'Gorontalo' => ['Gorontalo'],
            'Sulawesi Tengah' => ['Palu', 'Luwuk'],
            'Sulawesi Barat' => ['Mamuju'],
            'Sulawesi Selatan' => ['Makassar', 'Parepare', 'Palopo'],
            'Sulawesi Tenggara' => ['Kendari', 'Baubau'],
        ],
    ],

    'balinusa' => [
        'label' => 'Bali & Nusa Tenggara',
        'provinces' => [
            'Bali' => ['Denpasar', 'Badung', 'Gianyar'],
            'Nusa Tenggara Barat' => ['Mataram', 'Bima'],
            'Nusa Tenggara Timur' => ['Kupang', 'Maumere', 'Labuan Bajo'],
        ],
    ],

    'maluku' => [
        'label' => 'Maluku',
        'provinces' => [
            'Maluku' => ['Ambon', 'Tual'],
            'Maluku Utara' => ['Ternate', 'Tidore'],
        ],
    ],

    'papua' => [
        'label' => 'Papua',
        'provinces' => [
            'Papua' => ['Jayapura'],
            'Papua Barat' => ['Manokwari'],
            'Papua Barat Daya' => ['Sorong'],
            'Papua Tengah' => ['Nabire', 'Timika'],
            'Papua Pegunungan' => ['Wamena'],
            'Papua Selatan' => ['Merauke'],
        ],
    ],

];

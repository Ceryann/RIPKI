<?php

/*
|--------------------------------------------------------------------------
| Data Wilayah untuk Peta 3D Lowongan
|--------------------------------------------------------------------------
|
| Struktur: pulau => [label, provinces => [provinsi => [kota => [lat, lng]]]].
| Kunci pulau harus sama dengan properti `island` pada
| public/geo/indonesia-provinsi.json. Koordinat kota dipakai sebagai titik
| pusat zoom dan sebagai cadangan bila lowongan belum punya titik lokasi.
| Untuk menambah kota, tambahkan satu baris `'Nama Kota' => [lat, lng]`.
|
*/

return [

    'sumatera' => [
        'label' => 'Sumatera',
        'provinces' => [
            'Aceh' => [
                'Banda Aceh' => [5.5483, 95.3238],
                'Lhokseumawe' => [5.1801, 97.1507],
                'Langsa' => [4.4683, 97.9683],
                'Sabang' => [5.8947, 95.3222],
            ],
            'Sumatera Utara' => [
                'Medan' => [3.5952, 98.6722],
                'Binjai' => [3.6001, 98.4854],
                'Pematangsiantar' => [2.9595, 99.0687],
                'Tebing Tinggi' => [3.3285, 99.1625],
                'Padangsidimpuan' => [1.3794, 99.2733],
            ],
            'Sumatera Barat' => [
                'Padang' => [-0.9471, 100.4172],
                'Bukittinggi' => [-0.3055, 100.3692],
                'Payakumbuh' => [-0.2299, 100.633],
                'Solok' => [-0.7912, 100.6538],
            ],
            'Riau' => [
                'Pekanbaru' => [0.5071, 101.4478],
                'Dumai' => [1.6671, 101.4472],
                'Siak' => [0.804, 102.05],
            ],
            'Kepulauan Riau' => [
                'Batam' => [1.0456, 104.0305],
                'Tanjungpinang' => [0.9186, 104.4466],
                'Bintan' => [1.109, 104.52],
            ],
            'Jambi' => [
                'Jambi' => [-1.6101, 103.6131],
                'Sungai Penuh' => [-2.0634, 101.3913],
            ],
            'Sumatera Selatan' => [
                'Palembang' => [-2.9761, 104.7754],
                'Lubuklinggau' => [-3.2993, 102.8611],
                'Prabumulih' => [-3.4322, 104.2352],
                'Pagar Alam' => [-4.027, 103.2527],
            ],
            'Bengkulu' => [
                'Bengkulu' => [-3.8004, 102.2655],
            ],
            'Lampung' => [
                'Bandar Lampung' => [-5.4292, 105.261],
                'Metro' => [-5.1131, 105.3067],
            ],
            'Kepulauan Bangka Belitung' => [
                'Pangkalpinang' => [-2.1316, 106.1169],
                'Tanjung Pandan' => [-2.7411, 107.6498],
            ],
        ],
    ],

    'jawa' => [
        'label' => 'Jawa',
        'provinces' => [
            'DKI Jakarta' => [
                'Jakarta Pusat' => [-6.1805, 106.8284],
                'Jakarta Utara' => [-6.1384, 106.8631],
                'Jakarta Barat' => [-6.1683, 106.7588],
                'Jakarta Selatan' => [-6.2615, 106.8106],
                'Jakarta Timur' => [-6.225, 106.9004],
            ],
            'Banten' => [
                'Tangerang' => [-6.1783, 106.6319],
                'Tangerang Selatan' => [-6.2886, 106.7179],
                'Serang' => [-6.1201, 106.1503],
                'Cilegon' => [-6.0024, 106.0511],
            ],
            'Jawa Barat' => [
                'Bandung' => [-6.9175, 107.6191],
                'Bekasi' => [-6.2383, 106.9756],
                'Depok' => [-6.4025, 106.7942],
                'Bogor' => [-6.595, 106.8166],
                'Cimahi' => [-6.8721, 107.542],
                'Cirebon' => [-6.7063, 108.557],
                'Sukabumi' => [-6.9277, 106.93],
                'Karawang' => [-6.3016, 107.3076],
            ],
            'Jawa Tengah' => [
                'Semarang' => [-6.9667, 110.4167],
                'Surakarta' => [-7.5666, 110.8283],
                'Magelang' => [-7.4797, 110.2177],
                'Salatiga' => [-7.3305, 110.5084],
                'Pekalongan' => [-6.8886, 109.6753],
                'Tegal' => [-6.8694, 109.1402],
            ],
            'DI Yogyakarta' => [
                'Yogyakarta' => [-7.7956, 110.3695],
                'Sleman' => [-7.716, 110.3556],
                'Bantul' => [-7.888, 110.328],
            ],
            'Jawa Timur' => [
                'Surabaya' => [-7.2575, 112.7521],
                'Malang' => [-7.9666, 112.6326],
                'Sidoarjo' => [-7.4478, 112.7183],
                'Gresik' => [-7.1539, 112.6561],
                'Kediri' => [-7.848, 112.0178],
                'Batu' => [-7.8671, 112.5239],
                'Madiun' => [-7.6298, 111.5239],
                'Jember' => [-8.1845, 113.6681],
            ],
        ],
    ],

    'kalimantan' => [
        'label' => 'Kalimantan',
        'provinces' => [
            'Kalimantan Barat' => [
                'Pontianak' => [-0.0263, 109.3425],
                'Singkawang' => [0.9068, 108.984],
            ],
            'Kalimantan Tengah' => [
                'Palangka Raya' => [-2.2161, 113.9135],
                'Sampit' => [-2.5328, 112.95],
            ],
            'Kalimantan Selatan' => [
                'Banjarmasin' => [-3.3194, 114.5908],
                'Banjarbaru' => [-3.4419, 114.832],
            ],
            'Kalimantan Timur' => [
                'Samarinda' => [-0.5022, 117.1536],
                'Balikpapan' => [-1.2379, 116.8529],
                'Bontang' => [0.133, 117.5],
            ],
            'Kalimantan Utara' => [
                'Tarakan' => [3.3, 117.6333],
                'Tanjung Selor' => [2.8375, 117.3683],
            ],
        ],
    ],

    'sulawesi' => [
        'label' => 'Sulawesi',
        'provinces' => [
            'Sulawesi Utara' => [
                'Manado' => [1.4748, 124.8421],
                'Bitung' => [1.4404, 125.1217],
                'Tomohon' => [1.3259, 124.84],
            ],
            'Gorontalo' => [
                'Gorontalo' => [0.5435, 123.0568],
            ],
            'Sulawesi Tengah' => [
                'Palu' => [-0.9003, 119.8779],
                'Luwuk' => [-0.9516, 122.7875],
            ],
            'Sulawesi Barat' => [
                'Mamuju' => [-2.6748, 118.8885],
            ],
            'Sulawesi Selatan' => [
                'Makassar' => [-5.1477, 119.4327],
                'Parepare' => [-4.0135, 119.6255],
                'Palopo' => [-2.9925, 120.1969],
            ],
            'Sulawesi Tenggara' => [
                'Kendari' => [-3.9985, 122.5129],
                'Baubau' => [-5.4676, 122.6061],
            ],
        ],
    ],

    'balinusa' => [
        'label' => 'Bali & Nusa Tenggara',
        'provinces' => [
            'Bali' => [
                'Denpasar' => [-8.6705, 115.2126],
                'Badung' => [-8.5819, 115.177],
                'Gianyar' => [-8.5389, 115.3257],
            ],
            'Nusa Tenggara Barat' => [
                'Mataram' => [-8.5833, 116.1167],
                'Bima' => [-8.4607, 118.7265],
            ],
            'Nusa Tenggara Timur' => [
                'Kupang' => [-10.1772, 123.607],
                'Maumere' => [-8.6199, 122.2111],
                'Labuan Bajo' => [-8.4967, 119.8877],
            ],
        ],
    ],

    'maluku' => [
        'label' => 'Maluku',
        'provinces' => [
            'Maluku' => [
                'Ambon' => [-3.6954, 128.1814],
                'Tual' => [-5.6333, 132.75],
            ],
            'Maluku Utara' => [
                'Ternate' => [0.7833, 127.3667],
                'Tidore' => [0.686, 127.402],
            ],
        ],
    ],

    'papua' => [
        'label' => 'Papua',
        'provinces' => [
            'Papua' => [
                'Jayapura' => [-2.5337, 140.7181],
            ],
            'Papua Barat' => [
                'Manokwari' => [-0.8615, 134.062],
            ],
            'Papua Barat Daya' => [
                'Sorong' => [-0.8762, 131.2558],
            ],
            'Papua Tengah' => [
                'Nabire' => [-3.3667, 135.4833],
                'Timika' => [-4.546, 136.889],
            ],
            'Papua Pegunungan' => [
                'Wamena' => [-4.0955, 138.946],
            ],
            'Papua Selatan' => [
                'Merauke' => [-8.4932, 140.4018],
            ],
        ],
    ],

];

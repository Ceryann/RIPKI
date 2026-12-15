<?php

namespace Database\Seeders;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder lowongan kerja RIPKI.
 *
 * Data dirangkum dari informasi publik (situs karier resmi, media, dan
 * portal lowongan) per Desember 2026. Teks ditulis ulang singkat, bukan
 * salinan iklan asli. Tanggal penutupan tiap program berbeda, jadi selalu
 * cek situs resmi perusahaan sebelum melamar sungguhan.
 *
 * Detail lengkap (tanggung jawab dan kualifikasi) hanya diisi bila
 * sumbernya memuatnya. Kolom yang kosong tidak ditampilkan di halaman
 * detail, jadi tidak ada informasi yang dikarang.
 *
 * Kolom `apply_url` berisi tautan ke situs karier / rekrutmen resmi
 * perusahaan supaya pencari kerja bisa melamar langsung di sana. Lowongan
 * tanpa `apply_url` hanya menampilkan catatan di `apply_note`.
 *
 * Konvensi kolom `category` (dipakai filter di JobController):
 *   - tab        : freshgrad | bumn | profesional | remote
 *   - industri   : tech | bumn | fmcg | logistik
 * Beberapa kata boleh digabung dengan spasi, contoh: "freshgrad bumn".
 *
 * Kolom `location` harus memuat nama kota (Jakarta, Bandung, Surabaya,
 * Medan) supaya filter lokasi di /loker bekerja; JobRegionResolver juga
 * menurunkan pulau/provinsi/kota untuk peta otomatis saat model disimpan
 * (hanya bila nama kotanya ada di config/regions.php).
 *
 * Jalankan:  php artisan db:seed --class=JobPostSeeder
 * Aman dijalankan berulang kali (updateOrCreate berdasarkan title + company).
 */
class JobPostSeeder extends Seeder
{
    private const BANK_MANDIRI_URL = 'https://www.bankmandiri.co.id/karir';

    private const BANK_MANDIRI_TASPEN_URL = 'https://www.bankmandiritaspen.co.id';

    private const BRI_URL = 'https://e-recruitment.bri.co.id/jobs';

    private const BCA_URL = 'https://karir.bca.co.id';

    private const KAI_URL = 'https://karier.kai.id';

    private const INDOFOOD_URL = 'https://career.indofood.com';

    private const GARUDAFOOD_URL = 'https://career.garudafood.co.id';

    private const LIPPO_URL = 'https://lippokarawaci.co.id/Careers/';

    private const JAPFA_URL = 'https://www.japfacomfeed.co.id/karir';

    private const SEVIMA_URL = 'https://sevima.com';

    private const TRANSJAKARTA_URL = 'https://transjakarta.co.id';

    private const DEXA_URL = 'https://dexa-group.com';

    private const LAWENCON_URL = 'https://lawencon.com';

    private const PARKEE_URL = 'https://parkee.app';

    private const GUDANGADA_URL = 'https://gudangada.com';

    private const PORTCAST_URL = 'https://portcast.io';

    private const FREEPORT_URL = 'https://ptfi.co.id/en/career';

    private const AMMAN_URL = 'https://www.amman.co.id';

    private const BANK_MANDIRI_IMAGE = 'https://www.bankmandiri.co.id/documents/20143/44646000/ag-karir-value-chat-mitra.png/a22a100f-aef3-38b3-bb0c-ac563c0469e4?t=1631616342396';

    private const BCA_IMAGE = 'https://karir.bca.co.id/public/assets/img/social-share.jpg';

    private const INDOFOOD_IMAGE = 'https://career.indofood.com/assets/img/home-banner.jpeg';

    private const JAPFA_IMAGE = 'https://d1be5sn7lppxuh.cloudfront.net/assets/files/thumb/images/carousels/cover_w436_h320_tw367_th269_x13_y1103_banner_poultry_574px.jpg';

    private const SEVIMA_IMAGE = 'https://sevima.com/wp-content/themes/sevima2024-v2/img/Home-new.webp';

    private const TRANSJAKARTA_IMAGE = 'https://smk.transjakarta.co.id/aset/berkas/spanduk/100169-1721729385_5959eb8269831971dc15.jpg';

    private const PARKEE_IMAGE = 'https://parkee.app/thumbnail.png';

    private const GUDANGADA_IMAGE = 'https://gudangada.com/wp-content/uploads/2026/02/General-Trade.png';

    private const PORTCAST_IMAGE = 'https://cdn.prod.website-files.com/643006af9e6f61169be0dfb1/69cb5d2c8dcff67c6a8159ec_Open%20Graph.png';

    private const FREEPORT_IMAGE = 'https://ptfi.co.id/site/uploads/images/5bd2a020b457c-thumb-about.jpg';

    private const AMMAN_IMAGE = 'https://www.amman.co.id/rails/active_storage/blobs/proxy/eyJfcmFpbHMiOnsiZGF0YSI6MzA5NSwicHVyIjoiYmxvYl9pZCJ9fQ==--1f43f40b9573dca8f2f4855b08b0be798947a6d3/company_profile_video.webp';

    /**
     * Perusahaan nasional/multinasional ternama yang akun HR-nya otomatis ditandai
     * Terverifikasi Admin saat seeding agar pencari kerja langsung melihat lencana.
     *
     * @var array<string, array{email: string, website: string}>
     */
    private const VERIFIED_COMPANIES = [
        'PT Freeport Indonesia' => ['email' => 'hr-freeport@ripki.test', 'website' => self::FREEPORT_URL],
        'PT Japfa Comfeed Indonesia Tbk' => ['email' => 'hr-japfa@ripki.test', 'website' => self::JAPFA_URL],
        'Bank Mandiri' => ['email' => 'hr-mandiri@ripki.test', 'website' => self::BANK_MANDIRI_URL],
        'Bank Mandiri Taspen' => ['email' => 'hr-mandiritaspen@ripki.test', 'website' => self::BANK_MANDIRI_TASPEN_URL],
        'Bank Rakyat Indonesia (BRI)' => ['email' => 'hr-bri@ripki.test', 'website' => self::BRI_URL],
        'Bank Central Asia (BCA)' => ['email' => 'hr-bca@ripki.test', 'website' => self::BCA_URL],
        'PT Kereta Api Indonesia (Persero)' => ['email' => 'hr-kai@ripki.test', 'website' => self::KAI_URL],
        'PT Indofood CBP Sukses Makmur Tbk' => ['email' => 'hr-indofood@ripki.test', 'website' => self::INDOFOOD_URL],
        'Garudafood' => ['email' => 'hr-garudafood@ripki.test', 'website' => self::GARUDAFOOD_URL],
        'PT Amman Mineral Nusa Tenggara' => ['email' => 'hr-amman@ripki.test', 'website' => self::AMMAN_URL],
        'Transjakarta' => ['email' => 'hr-transjakarta@ripki.test', 'website' => self::TRANSJAKARTA_URL],
        'Dexa Group' => ['email' => 'hr-dexa@ripki.test', 'website' => self::DEXA_URL],
        'Lippo Indonesia' => ['email' => 'hr-lippo@ripki.test', 'website' => self::LIPPO_URL],
    ];

    public function run(): void
    {
        // Akun HR penampung lowongan seed umum (belum terverifikasi).
        $defaultEmployer = User::firstOrNew(['email' => 'seed-hr@ripki.test']);

        if (! $defaultEmployer->exists) {
            $defaultEmployer->forceFill([
                'name' => 'RIPKI Data Seeder',
                'password' => 'RipkiSeed2026!',
                'role' => 'employer',
            ])->save();
        }

        $verifiedEmployers = [];
        foreach (self::VERIFIED_COMPANIES as $companyName => $meta) {
            $companyUser = User::firstOrNew(['email' => $meta['email']]);

            if (! $companyUser->exists) {
                $companyUser->forceFill([
                    'name' => $companyName,
                    'password' => 'RipkiSeed2026!',
                    'role' => 'employer',
                ]);
            }

            if (! $companyUser->hasVerifiedCompany()) {
                $companyUser->forceFill([
                    'company_verified_at' => now(),
                    'company_verification_status' => 'approved',
                    'company_website' => $meta['website'],
                    'company_verification_note' => 'Perusahaan nasional/multinasional terverifikasi resmi.',
                ]);
            }

            if (! $companyUser->isMember()) {
                $companyUser->forceFill([
                    'member_since' => now(),
                ]);
            }

            $companyUser->save();
            $verifiedEmployers[$companyName] = $companyUser;
        }

        foreach ($this->jobs() as $job) {
            $owner = $verifiedEmployers[$job['company']] ?? $defaultEmployer;

            JobPost::updateOrCreate(
                ['title' => $job['title'], 'company' => $job['company']],
                $job + ['user_id' => $owner->id],
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function jobs(): array
    {
        return [
            // ================= FRESH GRADUATE - BUMN & PERBANKAN =================
            [
                'title' => 'Officer Development Program (ODP) 2026',
                'company' => 'Bank Mandiri',
                'category' => 'freshgrad bumn',
                'location' => 'Jakarta (Penempatan Seluruh Indonesia)',
                'salary' => 'Sesuai skala perusahaan',
                'badge' => 'BUMN',
                'job_type' => 'Officer Development Program',
                'perk' => 'Rekrutmen digital nasional',
                'image_url' => self::BANK_MANDIRI_IMAGE,
                'description' => 'Program akselerasi karier perbankan untuk lulusan baru yang disiapkan menjadi calon pemimpin cabang dan fungsi bisnis Bank Mandiri. Proses seleksi dilakukan secara digital dari awal sampai akhir.',
                'apply_url' => self::BANK_MANDIRI_URL,
                'apply_note' => 'Syarat, jadwal, dan batas pendaftaran mengikuti pengumuman resmi Bank Mandiri. Cek situs karier resmi Bank Mandiri.',
            ],
            [
                'title' => 'Officer Development Program (ODP)',
                'company' => 'Bank Mandiri Taspen',
                'category' => 'freshgrad bumn',
                'location' => 'Jakarta Pusat',
                'salary' => 'Sesuai skala perusahaan',
                'badge' => 'Fresh Graduate',
                'job_type' => 'Officer Development Program',
                'perk' => 'Pelatihan 4 bulan',
                'image_url' => null,
                'description' => 'Program akselerasi selama 4 bulan untuk membentuk banker profesional sekaligus calon pemimpin Bank Mandiri Taspen.',
                'experience' => 'Fresh graduate atau maks. 2 tahun',
                'requirements' => [
                    'Fresh graduate atau memiliki pengalaman kerja maksimal 2 tahun.',
                    'Aktif berorganisasi atau memiliki pengalaman kepemimpinan.',
                    'Bersedia mengikuti program akselerasi selama 4 bulan.',
                ],
                'apply_url' => self::BANK_MANDIRI_TASPEN_URL,
                'apply_note' => 'Cek batch dan jadwal terbaru di kanal karier resmi Bank Mandiri Taspen.',
            ],
            [
                'title' => 'BRI Banking Associate Program (BBAP) 2026 - Mantri Muda & RM Funding',
                'company' => 'Bank Rakyat Indonesia (BRI)',
                'category' => 'freshgrad bumn',
                'location' => 'Semarang (Region Jawa Tengah)',
                'salary' => 'Sesuai skala perusahaan',
                'badge' => 'BUMN',
                'job_type' => 'Banking Associate Program',
                'perk' => 'Pendaftaran s.d. 31 Des 2026',
                'image_url' => null,
                'description' => 'Rekrutmen talenta perbankan BRI melalui BBAP 2026 untuk posisi Mantri Muda dan RM Funding dengan penempatan Region Semarang, Jawa Tengah.',
                'requirements' => [
                    'Mengikuti seleksi BBAP 2026 untuk posisi Mantri Muda atau RM Funding.',
                    'Bersedia ditempatkan di Region Semarang, Jawa Tengah.',
                ],
                'apply_url' => self::BRI_URL,
                'apply_note' => 'Pendaftaran ditutup 31 Desember 2026. Daftar hanya melalui kanal resmi BRI.',
            ],
            [
                'title' => 'Management Development Program (MDP)',
                'company' => 'Bank Central Asia (BCA)',
                'category' => 'freshgrad bumn',
                'location' => 'Jakarta (Penempatan Seluruh Indonesia)',
                'salary' => 'Sesuai skala perusahaan',
                'badge' => 'Fresh Graduate',
                'job_type' => 'Management Development Program',
                'perk' => 'Karyawan tetap',
                'image_url' => self::BCA_IMAGE,
                'description' => 'Program karier untuk menyiapkan calon pemimpin masa depan di industri perbankan.',
                'education' => 'S1 semua jurusan (IPK min. 3,00) atau S2',
                'experience' => 'Fresh graduate',
                'requirements' => [
                    'Warga Negara Indonesia.',
                    'Lulusan S1 semua jurusan dengan IPK minimal 3,00.',
                    'Usia maksimal 24 tahun (S1) atau 26 tahun (S2).',
                    'Bersedia ditempatkan di seluruh Indonesia.',
                ],
                'apply_url' => self::BCA_URL,
                'apply_note' => 'Pendaftaran dibuka sampai 31 Desember 2026 melalui situs karier resmi BCA.',
            ],
            [
                'title' => 'Wealth Management Program (WMP)',
                'company' => 'Bank Central Asia (BCA)',
                'category' => 'freshgrad bumn',
                'location' => 'Jakarta (Penempatan Seluruh Indonesia)',
                'salary' => 'Sesuai skala perusahaan',
                'badge' => 'Fresh Graduate',
                'job_type' => 'Wealth Management Program',
                'perk' => 'Karyawan tetap',
                'image_url' => self::BCA_IMAGE,
                'description' => 'Program pengembangan kemampuan di bidang investasi, perencanaan keuangan, dan pemasaran produk wealth management untuk nasabah.',
                'experience' => 'Fresh graduate / first jobber',
                'requirements' => [
                    'Terbuka bagi mahasiswa tingkat akhir, fresh graduate, dan first jobber.',
                ],
                'apply_url' => self::BCA_URL,
                'apply_note' => 'Detail dan jadwal pendaftaran tersedia di situs karier resmi BCA.',
            ],
            [
                'title' => 'Software Engineer (IT Engineer)',
                'company' => 'Bank Central Asia (BCA)',
                'category' => 'profesional tech',
                'location' => 'Jakarta',
                'salary' => 'Sesuai kesepakatan',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time',
                'perk' => 'Perbankan digital',
                'image_url' => self::BCA_IMAGE,
                'description' => 'Posisi IT Engineer yang termasuk dalam daftar lowongan BCA per akhir 2026. Lingkup pekerjaan mengikuti kebutuhan unit teknologi bank.',
                'apply_url' => self::BCA_URL,
                'apply_note' => 'Kualifikasi lengkap dan status pendaftaran tersedia di situs karier resmi BCA.',
            ],

            // ================= BUMN - TRANSPORTASI & LOGISTIK =================
            [
                'title' => 'Masinis (Formasi Operasional Perkeretaapian)',
                'company' => 'PT Kereta Api Indonesia (Persero)',
                'category' => 'bumn logistik',
                'location' => 'Bandung (Penempatan Sesuai Formasi)',
                'salary' => 'Sesuai ketentuan KAI',
                'badge' => 'BUMN',
                'job_type' => 'Full-Time',
                'perk' => 'Pegawai BUMN',
                'image_url' => null,
                'description' => 'Rekrutmen KAI 2026 membuka formasi operasional perkeretaapian, termasuk masinis, sesuai kebutuhan perusahaan.',
                'education' => 'SLTA, D3, atau D4/S1 sesuai formasi',
                'apply_url' => self::KAI_URL,
                'apply_note' => 'Daftar hanya melalui situs karier resmi KAI. Waspadai penipuan yang mengatasnamakan rekrutmen KAI.',
            ],
            [
                'title' => 'Legal Officer',
                'company' => 'PT Kereta Api Indonesia (Persero)',
                'category' => 'bumn logistik',
                'location' => 'Bandung',
                'salary' => 'Sesuai ketentuan KAI',
                'badge' => 'BUMN',
                'job_type' => 'Full-Time',
                'perk' => 'Pegawai BUMN',
                'image_url' => null,
                'description' => 'Formasi bidang hukum dalam rekrutmen KAI 2026. Mendukung aspek legal operasional dan korporasi perusahaan perkeretaapian nasional.',
                'education' => 'D4/S1 sesuai formasi',
                'apply_url' => self::KAI_URL,
                'apply_note' => 'Daftar hanya melalui situs karier resmi KAI. Waspadai penipuan yang mengatasnamakan rekrutmen KAI.',
            ],

            // ================= FRESH GRADUATE - FMCG & MULTI-INDUSTRI =================
            [
                'title' => 'I-FUEL 2026 Fresh Graduate Program',
                'company' => 'PT Indofood CBP Sukses Makmur Tbk',
                'category' => 'freshgrad fmcg',
                'location' => 'Jakarta (Penempatan Seluruh Indonesia)',
                'salary' => 'Sesuai kebijakan perusahaan',
                'badge' => 'Fresh Graduate',
                'job_type' => 'Management Trainee',
                'perk' => 'Pilihan bidang HR, Sales, Warehouse, QC',
                'image_url' => self::INDOFOOD_IMAGE,
                'description' => 'Program pengembangan terstruktur untuk lulusan baru di industri makanan dan minuman.',
                'education' => 'S1, IPK min. 3,00',
                'experience' => 'Fresh graduate',
                'requirements' => [
                    'Lulusan S1 dengan IPK minimal 3,00.',
                    'Aktif berorganisasi.',
                    'Bersedia ditempatkan di seluruh Indonesia.',
                    'Bidang yang dibuka: HR, Sales, Warehouse, dan Quality Control.',
                ],
                'apply_url' => self::INDOFOOD_URL,
                'apply_note' => 'Cek jadwal dan batas pendaftaran terbaru di situs karier resmi Indofood.',
            ],
            [
                'title' => 'Champion Trainee',
                'company' => 'Garudafood',
                'category' => 'freshgrad fmcg',
                'location' => 'Indonesia (Sesuai Penempatan)',
                'salary' => 'Sesuai kebijakan perusahaan',
                'badge' => 'Fresh Graduate',
                'job_type' => 'Management Trainee',
                'perk' => 'Fast-track learning',
                'image_url' => null,
                'description' => 'Program Management Trainee Garudafood yang dirancang untuk mengembangkan lulusan terbaik lewat sistem belajar cepat (fast-track). Cocok bagi fresh graduate yang ingin masuk industri FMCG dengan jalur karier terstruktur.',
                'experience' => 'Fresh graduate',
                'apply_url' => self::GARUDAFOOD_URL,
                'apply_note' => 'Syarat dan jadwal mengikuti pengumuman resmi Garudafood.',
            ],
            [
                'title' => 'Management Development Program 2026',
                'company' => 'Lippo Indonesia',
                'category' => 'freshgrad',
                'location' => 'Indonesia (Sesuai Penempatan)',
                'salary' => 'Sesuai kebijakan perusahaan',
                'badge' => 'Fresh Graduate',
                'job_type' => 'Management Development Program',
                'perk' => 'Eksposur multi-industri',
                'image_url' => null,
                'description' => 'Program pengembangan talenta muda berpotensi tinggi dengan paparan ke berbagai lini bisnis dalam ekosistem Lippo. Peserta belajar langsung dinamika bisnis nyata untuk memperluas wawasan dan kemampuan kepemimpinan.',
                'experience' => 'Fresh graduate',
                'apply_url' => self::LIPPO_URL,
                'apply_note' => 'Syarat dan jadwal mengikuti pengumuman resmi Lippo Indonesia.',
            ],

            // ================= MEDAN =================
            [
                'title' => 'Plant Manager AF',
                'company' => 'PT Japfa Comfeed Indonesia Tbk',
                'category' => 'profesional fmcg',
                'location' => 'Medan',
                'salary' => 'Sesuai kesepakatan',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Agri-food & pakan ternak',
                'image_url' => self::JAPFA_IMAGE,
                'description' => 'Memimpin operasional pabrik pada perusahaan agri-food terkemuka di Indonesia, dari perencanaan produksi sampai pengembangan tim dan penjagaan standar keselamatan kerja.',
                'education' => 'S1 Teknik Mesin / Elektro / Mekatronika / Industri',
                'experience' => 'Min. 3 tahun sebagai Plant Manager (industri sama), 5 tahun (industri berbeda), atau 6 tahun sebagai Supervisor Produksi/ME',
                'responsibilities' => [
                    'Merencanakan dan mencapai target produksi dengan menjaga kualitas dan kuantitas produk.',
                    'Memimpin, memantau, dan mengevaluasi kinerja tim plant serta mengembangkan SDM.',
                    'Mengelola biaya, investasi, dan pengembangan operasional plant.',
                    'Menganalisis masalah operasional dan mengembangkan strategi serta inovasi berkelanjutan.',
                    'Memastikan lingkungan kerja aman, sehat, dan sesuai standar K3 dan 5S.',
                ],
                'requirements' => [
                    'Minimal S1 Teknik Mesin, Elektro, Mekatronika, atau Industri.',
                    'Pengalaman minimal 3 tahun sebagai Plant Manager di industri yang sama atau 5 tahun di industri berbeda; atau minimal 6 tahun sebagai Supervisor Produksi/ME.',
                    'Kemampuan leadership, analitis, dan problem solving yang baik.',
                    'Bahasa Inggris lisan dan tulisan (wajib); Bahasa Mandarin menjadi nilai tambah.',
                    'Bersedia ditempatkan di Medan.',
                ],
                'apply_url' => self::JAPFA_URL,
                'apply_note' => 'Daftar melalui situs karier resmi Japfa. Proses rekrutmen Japfa tidak dipungut biaya apa pun; waspadai pihak yang mengatasnamakan Japfa.',
            ],
            [
                'title' => 'P & GA Assistant Manager AF',
                'company' => 'PT Japfa Comfeed Indonesia Tbk',
                'category' => 'profesional fmcg',
                'location' => 'Medan',
                'salary' => 'Sesuai kesepakatan',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Min. pengalaman 5 tahun',
                'image_url' => self::JAPFA_IMAGE,
                'description' => 'Mengawasi operasional General Affairs di seluruh unit kerja dan berkoordinasi dengan tim HR, SHE, IT, dan Operasional untuk menjaga layanan pendukung berjalan baik.',
                'education' => 'S1 Psikologi, Ilmu Hukum, Manajemen SDM, atau terkait',
                'experience' => 'Min. 5 tahun di General Affairs, facility management, atau operasional pendukung',
                'responsibilities' => [
                    'Mengawasi operasional General Affairs secara menyeluruh di seluruh lokasi atau unit kerja.',
                    'Memantau KPI layanan, biaya operasional, dan kepatuhan vendor terhadap standar serta perjanjian.',
                    'Mendukung tata kelola perusahaan, audit, dan manajemen risiko.',
                    'Berkoordinasi dengan tim HR, SHE (Safety, Health & Environment), IT, dan Operasional.',
                    'Memimpin penyelesaian masalah dan inisiatif perbaikan berkelanjutan.',
                ],
                'requirements' => [
                    'Minimal S1 Psikologi, Ilmu Hukum, Manajemen SDM, atau jurusan terkait.',
                    'Pengalaman minimal 5 tahun di General Affairs, facility management, atau operasional pendukung perusahaan.',
                    'Memahami pengelolaan vendor, kontrol biaya, KPI layanan, serta administrasi dan fasilitas perusahaan.',
                    'Kemampuan leadership, problem solving, dan koordinasi lintas fungsi yang baik.',
                    'Mahir Microsoft Office, serta komunikasi dan analisis yang kuat.',
                    'Bersedia ditempatkan di Medan.',
                ],
                'apply_url' => self::JAPFA_URL,
                'apply_note' => 'Daftar melalui situs karier resmi Japfa. Proses rekrutmen Japfa tidak dipungut biaya apa pun; waspadai pihak yang mengatasnamakan Japfa.',
            ],

            // ================= SURABAYA =================
            [
                'title' => 'Cloud Security Engineer',
                'company' => 'PT Sentra Vidya Utama (SEVIMA)',
                'category' => 'profesional tech',
                'location' => 'Surabaya',
                'salary' => 'Rp 8.000.000 - 12.000.000',
                'badge' => 'Profesional',
                'job_type' => 'Kontrak (On-site)',
                'perk' => 'Min. pengalaman 4 tahun',
                'image_url' => self::SEVIMA_IMAGE,
                'description' => 'Menjaga keamanan infrastruktur cloud dan layanan teknologi pendidikan SEVIMA.',
                'experience' => 'Min. 4 tahun',
                'requirements' => [
                    'Pengalaman kerja minimal 4 tahun.',
                    'Bersedia bekerja on-site di Surabaya dengan status kontrak.',
                ],
                'apply_url' => self::SEVIMA_URL,
                'apply_note' => 'Lamar melalui kanal karier resmi SEVIMA atau portal lowongan tempat iklan ini tayang.',
            ],
            [
                'title' => 'Manual Quality Assurance',
                'company' => 'ORDO Apps',
                'category' => 'freshgrad tech',
                'location' => 'Surabaya',
                'salary' => 'Rp 3.000.000',
                'badge' => 'Fresh Graduate',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Fresh graduate diterima',
                'image_url' => null,
                'description' => 'Menguji aplikasi secara manual, mencatat temuan bug, dan memastikan fitur berjalan sesuai kebutuhan sebelum rilis.',
                'experience' => 'Fresh graduate',
                'requirements' => [
                    'Fresh graduate dapat melamar.',
                    'Bersedia bekerja on-site di Surabaya.',
                ],
                'apply_note' => 'Lamar melalui kanal karier resmi ORDO Apps atau portal lowongan tempat iklan ini tayang.',
            ],
            [
                'title' => 'Accounting',
                'company' => 'Vectorlabs Indonesia',
                'category' => 'profesional fmcg',
                'location' => 'Surabaya',
                'salary' => 'Rp 5.500.000 - 6.500.000',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Min. pengalaman 1 tahun',
                'image_url' => null,
                'description' => 'Mengelola pencatatan keuangan dan pelaporan akuntansi harian untuk operasional perusahaan suplemen dan produk kesehatan.',
                'experience' => 'Min. 1 tahun',
                'requirements' => [
                    'Pengalaman kerja minimal 1 tahun.',
                    'Bersedia bekerja on-site di Surabaya.',
                ],
                'apply_note' => 'Lamar melalui kanal karier resmi Vectorlabs Indonesia atau portal lowongan tempat iklan ini tayang.',
            ],
            [
                'title' => 'Regulatory Staff - BPOM & Food Compliance',
                'company' => 'Vectorlabs Indonesia',
                'category' => 'profesional fmcg',
                'location' => 'Surabaya',
                'salary' => 'Negosiasi',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Min. pengalaman 1 tahun',
                'image_url' => null,
                'description' => 'Mengurus perizinan dan kepatuhan produk pangan serta suplemen, termasuk dokumen registrasi BPOM.',
                'experience' => 'Min. 1 tahun',
                'requirements' => [
                    'Pengalaman kerja minimal 1 tahun.',
                    'Bersedia bekerja on-site di Surabaya.',
                ],
                'apply_note' => 'Lamar melalui kanal karier resmi Vectorlabs Indonesia atau portal lowongan tempat iklan ini tayang.',
            ],
            [
                'title' => 'Gym Area Supervisor (Surabaya)',
                'company' => 'Vectorlabs Indonesia',
                'category' => 'profesional fmcg',
                'location' => 'Surabaya',
                'salary' => 'Rp 5.000.000 - 5.500.000',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Min. pengalaman 1 tahun',
                'image_url' => null,
                'description' => 'Mengawasi wilayah kerja pemasaran dan penjualan produk di area gym dan pusat kebugaran di Surabaya.',
                'experience' => 'Min. 1 tahun',
                'requirements' => [
                    'Pengalaman kerja minimal 1 tahun.',
                    'Bersedia bekerja on-site di Surabaya.',
                ],
                'apply_note' => 'Lamar melalui kanal karier resmi Vectorlabs Indonesia atau portal lowongan tempat iklan ini tayang.',
            ],
            [
                'title' => 'Teknisi Panel Surya',
                'company' => 'Arysun Energy Group',
                'category' => 'profesional',
                'location' => 'Surabaya',
                'salary' => 'Rp 5.700.000 - 6.500.000',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Min. pengalaman 1 tahun',
                'image_url' => null,
                'description' => 'Memasang dan merawat sistem panel surya untuk pelanggan rumah dan usaha di wilayah Surabaya.',
                'experience' => 'Min. 1 tahun',
                'requirements' => [
                    'Pengalaman teknis minimal 1 tahun.',
                    'Siap bekerja di lapangan wilayah Surabaya.',
                ],
                'apply_note' => 'Lamar melalui kanal karier resmi Arysun Energy Group atau portal lowongan tempat iklan ini tayang.',
            ],

            // ================= PROFESIONAL - TEKNOLOGI (JAKARTA & SEKITARNYA) =================
            [
                'title' => 'Backend Engineer',
                'company' => 'Transjakarta',
                'category' => 'profesional tech',
                'location' => 'Jakarta',
                'salary' => 'Sesuai kesepakatan',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time',
                'perk' => 'Transportasi publik',
                'image_url' => self::TRANSJAKARTA_IMAGE,
                'description' => 'Posisi teknologi di Transjakarta pada periode rekrutmen 2026, bersama formasi Business Analyst IT dan jabatan manajerial.',
                'apply_url' => self::TRANSJAKARTA_URL,
                'apply_note' => 'Cek status dan kualifikasi terbaru di kanal karier resmi Transjakarta.',
            ],
            [
                'title' => 'Software Quality Assurance Engineer',
                'company' => 'Dexa Group',
                'category' => 'profesional tech',
                'location' => 'Tangerang Selatan',
                'salary' => 'Negosiasi',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Min. pengalaman 1 tahun',
                'image_url' => null,
                'description' => 'Memastikan kualitas perangkat lunak melalui perencanaan dan eksekusi pengujian di lingkungan perusahaan farmasi dan kesehatan.',
                'experience' => 'Min. 1 tahun',
                'requirements' => [
                    'Pengalaman minimal 1 tahun di bidang QA atau pengujian software.',
                    'Bersedia bekerja on-site di Tangerang Selatan.',
                ],
                'apply_url' => self::DEXA_URL,
                'apply_note' => 'Lamar melalui kanal karier resmi Dexa Group atau portal lowongan tempat iklan ini tayang.',
            ],
            [
                'title' => 'Software Engineer (Java)',
                'company' => 'PT Lawencon Internasional',
                'category' => 'profesional tech',
                'location' => 'Jakarta Selatan',
                'salary' => 'Negosiasi',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Min. pengalaman 4 tahun',
                'image_url' => null,
                'description' => 'Mengembangkan dan memelihara aplikasi enterprise berbasis Java untuk klien perusahaan.',
                'experience' => 'Min. 4 tahun',
                'requirements' => [
                    'Pengalaman minimal 4 tahun sebagai software engineer.',
                    'Bersedia bekerja on-site di Jakarta Selatan.',
                ],
                'apply_url' => self::LAWENCON_URL,
                'apply_note' => 'Lamar melalui kanal karier resmi Lawencon atau portal lowongan tempat iklan ini tayang.',
            ],
            [
                'title' => 'Software Development Engineer in Test (SDET)',
                'company' => 'PT Inovasi Anak Indonesia (Parkee)',
                'category' => 'profesional tech',
                'location' => 'Jakarta Pusat',
                'salary' => 'Negosiasi',
                'badge' => 'Profesional',
                'job_type' => 'Kontrak (On-site)',
                'perk' => 'Min. pengalaman 1 tahun',
                'image_url' => self::PARKEE_IMAGE,
                'description' => 'Membangun otomatisasi pengujian dan menjaga kualitas produk digital sistem parkir Parkee.',
                'experience' => 'Min. 1 tahun',
                'requirements' => [
                    'Pengalaman minimal 1 tahun.',
                    'Bersedia bekerja on-site di Jakarta Pusat dengan status kontrak.',
                ],
                'apply_url' => self::PARKEE_URL,
                'apply_note' => 'Lamar melalui kanal karier resmi Parkee atau portal lowongan tempat iklan ini tayang.',
            ],

            // ================= REMOTE / WFH =================
            [
                'title' => 'Software Engineer Intern (Remote)',
                'company' => 'GudangAda',
                'category' => 'remote tech',
                'location' => 'Remote (Seluruh Indonesia)',
                'salary' => 'Uang saku sesuai kebijakan perusahaan',
                'badge' => 'Remote',
                'job_type' => 'Magang (Remote)',
                'perk' => 'Ekosistem FMCG & ritel',
                'image_url' => self::GUDANGADA_IMAGE,
                'description' => 'Magang software engineering di platform yang menghubungkan pelaku rantai pasok FMCG dengan pengecer tradisional di Indonesia. Dikerjakan jarak jauh bersama tim produk dan engineering.',
                'apply_url' => self::GUDANGADA_URL,
                'apply_note' => 'Lamar melalui kanal karier resmi GudangAda atau portal lowongan tempat iklan ini tayang.',
            ],
            [
                'title' => 'Data Engineer (Remote)',
                'company' => 'Portcast',
                'category' => 'remote tech logistik profesional',
                'location' => 'Remote (Seluruh Indonesia)',
                'salary' => 'Sesuai kesepakatan',
                'badge' => 'Remote',
                'job_type' => 'Full-Time (Remote)',
                'perk' => 'Teknologi supply chain visibility',
                'image_url' => self::PORTCAST_IMAGE,
                'description' => 'Mengelola banyak sumber data dan membangun pipeline untuk platform visibilitas rantai pasok Portcast. Dibutuhkan ketelitian tinggi dan kenyamanan bekerja dengan data dari banyak sistem.',
                'apply_url' => self::PORTCAST_URL,
                'apply_note' => 'Lamar melalui kanal karier resmi Portcast atau portal lowongan tempat iklan ini tayang.',
            ],

            // ================= PAPUA =================
            [
                'title' => 'Fresh Graduate Program (FGP) 2026',
                'company' => 'PT Freeport Indonesia',
                'category' => 'freshgrad',
                'location' => 'Timika, Papua Tengah',
                'salary' => 'Sesuai kebijakan perusahaan',
                'badge' => 'Fresh Graduate',
                'job_type' => 'Fresh Graduate Program',
                'perk' => 'Prioritas putra-putri asli Papua',
                'image_url' => self::FREEPORT_IMAGE,
                'description' => 'Program untuk lulusan baru yang ingin memulai karier di industri pertambangan tembaga dan emas. Batch 2026 membuka 41 posisi untuk 21 jurusan, terbanyak Teknik Mesin (14 posisi), Teknik Elektro (5), dan Teknik Pertambangan (3). Penempatan di wilayah Papua.',
                'education' => 'D4, S1, atau S2 dengan IPK min. 2,80 (skala 4,00)',
                'experience' => 'Fresh graduate (lulus maks. 2 tahun terakhir)',
                'requirements' => [
                    'Warga Negara Indonesia, dengan prioritas putra dan putri asli Papua.',
                    'Lulusan D4, S1, atau S2 dengan IPK minimal 2,80 dari skala 4,00.',
                    'Menyelesaikan pendidikan paling lama dua tahun terakhir.',
                    'Pengalaman kerja maksimal dua tahun.',
                    'Bersedia ditempatkan di wilayah Papua.',
                ],
                'apply_url' => self::FREEPORT_URL,
                'apply_note' => 'Pendaftaran dibuka sampai 16 Desember 2026 melalui situs karier resmi PT Freeport Indonesia. Seluruh proses seleksi gratis; waspadai penipuan yang mengatasnamakan Freeport.',
            ],

            // ================= SULAWESI =================
            [
                'title' => 'Entrance Control Worker Feed',
                'company' => 'PT Japfa Comfeed Indonesia Tbk',
                'category' => 'profesional fmcg',
                'location' => 'Makassar',
                'salary' => 'Sesuai kesepakatan',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Agri-food & pakan ternak',
                'image_url' => self::JAPFA_IMAGE,
                'description' => 'Mengendalikan penerimaan bahan baku pakan: mendokumentasikan barang masuk, memeriksa kualitas awal, dan melaporkan ketidaksesuaian sesuai SOP pada pabrik pakan Japfa.',
                'education' => 'S1 Peternakan / Pertanian / Kimia',
                'experience' => 'Pengalaman di posisi entrance control lebih disukai',
                'responsibilities' => [
                    'Mendokumentasikan seluruh bahan baku pakan yang masuk, termasuk jumlah, pemasok, dan detail pengiriman.',
                    'Menjalankan prosedur kontrol penerimaan sesuai SOP.',
                    'Memeriksa kualitas awal bahan baku untuk menemukan ketidaksesuaian atau penyimpangan.',
                    'Ikut dalam pengendalian kualitas proses selama penerimaan bahan baku.',
                    'Mencatat dan melaporkan masalah kualitas, serta berkoordinasi dengan departemen terkait.',
                    'Menjaga kebersihan dan kerapian area penerimaan bahan baku.',
                ],
                'requirements' => [
                    'Minimal S1 Peternakan, Pertanian, atau Kimia.',
                    'Pengalaman di posisi entrance control lebih disukai.',
                    'Kompetensi di bidang Quality Control.',
                    'Kemampuan analitis dan presentasi.',
                    'Memahami dan mampu menerapkan SOP.',
                    'Teliti dan akurat, serta mahir Microsoft Excel.',
                    'Komunikasi dan kerja sama tim yang baik, serta mampu berbahasa Inggris.',
                ],
                'apply_url' => self::JAPFA_URL,
                'apply_note' => 'Daftar melalui situs karier resmi Japfa. Proses rekrutmen Japfa tidak dipungut biaya apa pun; waspadai pihak yang mengatasnamakan Japfa.',
            ],

            // ================= NUSA TENGGARA (SUMBAWA) =================
            [
                'title' => 'Admin & Document Control',
                'company' => 'PT Amman Mineral Nusa Tenggara',
                'category' => 'profesional',
                'location' => 'Sumbawa Barat, Nusa Tenggara Barat',
                'salary' => 'Sesuai kebijakan perusahaan',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Tambang tembaga & emas',
                'image_url' => self::AMMAN_IMAGE,
                'description' => 'Posisi administrasi dan pengendalian dokumen di PT Amman Mineral Nusa Tenggara, perusahaan tambang tembaga dan emas di Pulau Sumbawa.',
                'apply_url' => self::AMMAN_URL,
                'apply_note' => 'Kualifikasi lengkap dan status lowongan tersedia di situs resmi Amman Mineral. Waspadai penipuan yang mengatasnamakan rekrutmen Amman.',
            ],
            [
                'title' => 'Welder - Process Fix Plant',
                'company' => 'PT Amman Mineral Nusa Tenggara',
                'category' => 'profesional',
                'location' => 'Sumbawa Barat, Nusa Tenggara Barat',
                'salary' => 'Sesuai kebijakan perusahaan',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time (On-site)',
                'perk' => 'Tambang tembaga & emas',
                'image_url' => self::AMMAN_IMAGE,
                'description' => 'Posisi welder untuk area Process Fix Plant di PT Amman Mineral Nusa Tenggara, perusahaan tambang tembaga dan emas di Pulau Sumbawa.',
                'apply_url' => self::AMMAN_URL,
                'apply_note' => 'Kualifikasi lengkap dan status lowongan tersedia di situs resmi Amman Mineral. Waspadai penipuan yang mengatasnamakan rekrutmen Amman.',
            ],
        ];
    }
}

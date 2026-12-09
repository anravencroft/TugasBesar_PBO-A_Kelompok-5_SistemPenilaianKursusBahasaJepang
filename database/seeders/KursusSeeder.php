<?php

namespace Database\Seeders;

use App\Enums\JenisPenilaian;
use App\Enums\LevelKursus;
use App\Models\AnggotaKursus;
use App\Models\KelasKursus;
use App\Models\Pendaftaran;
use App\Models\Pengajar;
use App\Models\Penilaian;
use Illuminate\Database\Seeder;

class KursusSeeder extends Seeder
{
    public function run(): void
    {
        $pengajarIds = $this->buatPengajar();      // 30 data
        $kelasIds = $this->buatKelas($pengajarIds); // 30 data
        $anggotaIds = $this->buatAnggota();         // 30 data
        $pendaftaranIds = $this->buatPendaftaran($anggotaIds, $kelasIds); // 30 data
        $this->buatPenilaian($pendaftaranIds);      // 150 data (30 x 5 jenis)
    }

    private function buatPengajar(): array
    {
        $depan = ['Hiroshi', 'Yuki', 'Kenji', 'Akiko', 'Takeshi', 'Naomi', 'Haruto', 'Sakura', 'Ren', 'Mei'];
        $belakang = ['Tanaka', 'Suzuki', 'Sato'];
        $spesialisasi = ['Percakapan', 'Tata Bahasa', 'Kanji', 'Menyimak', 'Membaca'];

        $ids = [];
        for ($i = 0; $i < 30; $i++) {
            $ids[] = Pengajar::create([
                'nama' => $belakang[intdiv($i, 10)] . ' ' . $depan[$i % 10],
                'email' => sprintf('sensei%02d@kursus.test', $i + 1),
                'spesialisasi' => $spesialisasi[$i % 5],
            ])->id;
        }

        return $ids;
    }

    private function buatKelas(array $pengajarIds): array
    {
        $level = LevelKursus::cases(); // N5, N4, N3, N2, N1
        $tingkat = ['Dasar', 'Pra-Menengah', 'Menengah', 'Lanjut', 'Mahir'];

        $ids = [];
        for ($k = 0; $k < 30; $k++) {
            $ids[] = KelasKursus::create([
                'nama_kelas' => 'Nihongo ' . $tingkat[$k % 5] . ' ' . chr(65 + intdiv($k, 5)),
                'level' => $level[$k % 5],
                'kapasitas' => 15 + ($k % 4) * 5,
                'pengajar_id' => $pengajarIds[$k],
            ])->id;
        }

        return $ids;
    }

    private function buatAnggota(): array
    {
        $nama = [
            'Budi Santoso',
            'Citra Lestari',
            'Dimas Pratama',
            'Eka Putri',
            'Fajar Nugroho',
            'Gita Permata',
            'Hadi Kusuma',
            'Indah Sari',
            'Joko Susilo',
            'Kartika Dewi',
            'Lukman Hakim',
            'Maya Anggraini',
            'Nanda Saputra',
            'Olivia Rahma',
            'Putra Wijaya',
            'Qori Amalia',
            'Rizky Ramadhan',
            'Salsa Maharani',
            'Tegar Prakoso',
            'Umi Kalsum',
            'Vina Octaviani',
            'Wahyu Hidayat',
            'Xena Larasati',
            'Yoga Firmansyah',
            'Zahra Aulia',
            'Agus Setiawan',
            'Bella Safitri',
            'Candra Gunawan',
            'Devi Puspita',
            'Eko Prasetyo',
        ];
        $alamat = ['Surakarta', 'Karanganyar', 'Sukoharjo', 'Klaten', 'Boyolali', 'Sragen'];

        $ids = [];
        foreach ($nama as $i => $n) {
            $ids[] = AnggotaKursus::create([
                'nama' => $n,
                'no_anggota' => sprintf('JP-%03d', $i + 1),
                'umur' => 15 + ($i * 3) % 25,
                'alamat' => $alamat[$i % 6],
            ])->id;
        }

        return $ids;
    }

    private function buatPendaftaran(array $anggotaIds, array $kelasIds): array
    {
        $ids = [];
        foreach ($anggotaIds as $i => $anggotaId) {
            // 3 anggota pertama masuk kelas pertama (N5) sebagai data demo rapor.
            // Sisanya disebar ke kelas lain; 7 koprima 30 sehingga tidak ada kelas yang penuh.
            $kelasId = $i < 3 ? $kelasIds[0] : $kelasIds[($i * 7) % 30];

            $ids[] = Pendaftaran::create([
                'anggota_kursus_id' => $anggotaId,
                'kelas_kursus_id' => $kelasId,
                'tanggal_daftar' => now()->toDateString(),
            ])->id;
        }

        return $ids;
    }

    private function buatPenilaian(array $pendaftaranIds): void
    {
        $demo = [
            [80, 70, 90, 60, 100], // Budi  -> 78.50 LULUS
            [90, 85, 88, 92, 80],  // Citra -> 87.25 LULUS
            [55, 60, 50, 45, 65],  // Dimas -> 54.75 TIDAK LULUS
        ];

        foreach ($pendaftaranIds as $i => $pendaftaranId) {
            foreach (JenisPenilaian::cases() as $j => $jenis) {
                $skor = $demo[$i][$j] ?? 40 + (($i * 7 + $j * 13) % 61); // 40 sampai 100

                Penilaian::create([
                    'pendaftaran_id' => $pendaftaranId,
                    'jenis' => $jenis,
                    'skor' => $skor,
                ]);
            }
        }
    }
}

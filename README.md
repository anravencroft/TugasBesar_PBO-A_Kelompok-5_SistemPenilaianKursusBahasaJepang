<!--
TEMPLATE README TUGAS BESAR PRAKTIKUM PBO A

Cara pakai:
1. Salin file ini ke folder utama project, lalu ganti namanya menjadi README.md.
2. Ganti semua teks dalam [kurung siku] dengan isi project kalian.
3. Teks di dalam tanda komentar seperti ini adalah petunjuk. Tidak tampil di GitHub, boleh dihapus.
4. Delapan bagian utama (Judul, Penjelasan Project, Instalasi, Alur Penggunaan, Endpoint,
   ERD, Class Diagram, Tim Pengembang) WAJIB ada dan urutannya jangan diubah.
-->

# [Sistem Penilaian Kursus Bahasa Jepang*]

> **[Sistem Penilaian Kursus Bahasa Jepang*]** aadalah REST API yang dibangun dengan framework Laravel 13  dan PHP 8.4 untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini berfungsi untuk mengelola proses penilaian peserta pada lembaga kursus Bahasa Jepang, mulai dari pencatatan data peserta, pengelolaan kelas berdasarkan level JLPT (N5 sampai N1), hingga pendaftaran peserta ke kelas. Setiap peserta yang terdaftar dapat dinilai pada lima komponen, yaitu kosakata, tata bahasa, membaca, mendengar, dan berbicara.. Semua respons berupa JSON, tanpa tampilan web.


## Penjelasan Project

**Aplikasi apa:** [Sistem Penilaian Kursus Bahasa Jepang adalah aplikasi berbasis REST API (backend) tanpa antarmuka web. Aplikasi ini dipakai admin atau pengajar di lembaga kursus Bahasa Jepang untuk mengelola data kursus dan menilai peserta. Sistem menyediakan fitur tambah, lihat, ubah, dan hapus data peserta, melihat dan menambah kelas, mendaftarkan peserta ke kelas, mencatat nilai, dan menghasilkan rapor otomatis.
Data yang dikelola:
1. Anggota kursus (peserta): nama, nomor anggota (unik), umur, dan alamat.
2. Pengajar: nama, email (unik), dan spesialisasi, misalnya percakapan atau tata bahasa.
3. Kelas kursus: nama kelas, level JLPT (N5, N4, N3, N2, N1), kapasitas peserta, dan pengajar yang mengampu.
4. Pendaftaran: keikutsertaan seorang peserta di sebuah kelas beserta tanggal daftar. Satu peserta tidak bisa mendaftar dua kali di kelas yang sama, dan pendaftaran ditolak jika kelas sudah penuh.
5. Penilaian: skor 0 sampai 100 untuk lima komponen (kosakata, tata bahasa, membaca, mendengar, berbicara), beserta catatan opsional. Setiap pendaftaran memiliki satu nilai per komponen.
6. Rapor (hasil olahan, tidak disimpan di tabel): dihitung otomatis dari data penilaian, berisi nilai akhir berbobot, predikat A sampai E beserta keterangannya, nilai minimal lulus sesuai level, dan status LULUS atau TIDAK LULUS.]

**Untuk siapa:** [Pengguna utama API ini adalah admin dan pengajar lembaga kursus Bahasa Jepang : 
• Admin kursus mengelola data induk: menambah, mengubah, dan menghapus data peserta, menambah kelas, dan mendaftarkan peserta ke kelas yang sesuai levelnya.
• Pengajar mencatat nilai lima komponen untuk peserta di kelas yang diampunya dan melihat rapor untuk mengetahui nilai akhir, predikat, serta status kelulusan.]

**Fitur utama:**

- [1.Manajemen anggota kursus. Menambah, melihat daftar, melihat detail, mengubah, dan menghapus data peserta. Nomor anggota harus unik dan umur harus 5 sampai 100 tahun.]
- [2.Manajemen kelas kursus. Menampilkan semua kelas beserta pengajarnya, melihat detail kelas, dan menambah kelas baru dengan level JLPT (N5 sampai N1) dan kapasitas.]
- [3.Pendaftaran peserta ke kelas. Mendaftarkan peserta ke kelas dengan validasi otomatis: peserta dan kelas harus ada, peserta tidak boleh mendaftar dua kali di kelas yang sama, dan pendaftaran ditolak bila kelas sudah penuh.]
- [4.Input nilai per komponen. Mencatat skor 0 sampai 100 untuk lima komponen (kosakata, tata bahasa, membaca, mendengar, berbicara) beserta catatan opsional. Input ulang pada komponen yang sama memperbarui nilai lama, sehingga tidak ada data ganda]
- [5.Perhitungan nilai akhir berbobot. Nilai akhir dihitung otomatis dengan bobot berbeda tiap komponen (kosakata 20%, tata bahasa 25%, membaca 20%, mendengar 20%, berbicara 15%).]
- [6.Rapor otomatis. Menampilkan rincian nilai dan kontribusinya, nilai akhir, predikat A sampai E beserta keterangannya, nilai minimal lulus sesuai level kelas, dan status LULUS atau TIDAK LULUS.]
- [7.Penanganan kesalahan terstruktur. Kesalahan seperti data tidak ditemukan (404), pendaftaran ganda (409), serta kelas penuh atau skor tidak valid (422) dikembalikan dalam format JSON yang seragam dengan pesan yang jelas.]
- [8.Data awal lewat seeder. Dua pengajar, dua kelas, dan tiga peserta contoh lengkap dengan nilainya, sehingga API bisa langsung dicoba setelah migrasi.]

**Aturan bisnis yang dijaga:**

<!-- Tulis aturan yang dicek oleh aplikasi. Aturan inilah yang nanti memicu custom exception. -->

1. [Nomor anggota harus unik. Dua peserta tidak boleh memiliki no_anggota yang sama, dan umur peserta harus antara 5 dan 100 tahun.]
2. [Peserta tidak boleh mendaftar dua kali di kelas yang sama. Jika sudah terdaftar, sistem menolak dengan status 409 (PendaftaranGandaException).]
3. [Kelas tidak boleh melebihi kapasitas. Jika jumlah peserta sudah sama dengan kapasitas, pendaftaran baru ditolak dengan status 422 (KelasPenuhException).]
4. [Peserta dan kelas harus ada saat pendaftaran. Jika ID tidak ditemukan, sistem menolak dengan status 404.]
5. [Nilai hanya boleh diinput untuk pendaftaran yang ada. Jika pendaftaran_id tidak ditemukan, sistem menolak dengan status 404.]
6. [Skor harus 0 sampai 100. Skor di luar rentang ditolak dengan status 422 (SkorTidakValidException). Aturan ini dicek saat input nilai dan saat perhitungan rapor.]
7. [Satu pendaftaran hanya punya satu nilai per komponen. Input ulang pada komponen yang sama memperbarui nilai lama, bukan membuat data baru. Jenis komponen hanya boleh kosakata, tata_bahasa, membaca, mendengar, atau berbicara.]
8. [Nilai akhir dihitung dengan bobot tiap komponen: kosakata 20%, tata bahasa 25%, membaca 20%, mendengar 20%, berbicara 15%.]
9. [Predikat ditentukan dari nilai akhir: A (≥ 85), B (≥ 75), C (≥ 65), D (≥ 50), E (di bawah 50).]
10. [Syarat kelulusan bergantung pada level kelas. Nilai akhir minimal untuk lulus adalah N5 = 60, N4 = 65, N3 = 70, N2 = 75, N1 = 80. Di bawah angka itu, status rapor TIDAK LULUS.]
11. [Level kelas hanya boleh N5, N4, N3, N2, atau N1, dan pengajar harus sudah terdaftar. Kelas baru wajib memiliki pengajar_id yang ada di tabel pengajar, dengan kapasitas minimal 1.]
12. [Penghapusan data berantai. Menghapus peserta ikut menghapus pendaftaran dan nilainya. Menghapus pengajar ikut menghapus kelas yang diampunya]

### Pemenuhan Syarat Teknis

<!-- Tunjukkan di mana setiap syarat ada di kode. Sebut nama class dan foldernya. -->

| No | Syarat                                       | Wujud di project                                                                |
| -- | -------------------------------------------- | ------------------------------------------------------------------------------- |
| 1  | Minimal 8 class, satu tanggung jawab         | [Total 35 class (di luar 5 interface dan 3 enum), dengan tanggung jawab terpisah: 5 Model (`AnggotaKursus`, `Pengajar`, `KelasKursus`, `Pendaftaran`, `Penilaian`), 5 Controller, 5 Service, 4 Repository, 3 class penghitung nilai, 7 Exception, 2 Value Object (`Rapor`, `DetailNilai`), 2 DTO (`NilaiItem`, `InfoPendaftaran`), dan 1 `AppServiceProvider`.] |
| 2  | Inheritance dan composition                  | [Inheritance: `KalkulatorBerbobot` dan `KalkulatorRataRata` meng-extend `AbstractPenghitungNilai`; 6 exception meng-extend `KursusException`; 5 controller meng-extend `Controller`. 
Composition: `Rapor` membuat dan memiliki kumpulan `DetailNilai` di constructor-nya, dan `DetailNilai` tidak hidup di luar `Rapor`. 
]            |
| 3  | Interface dengan minimal 2 implementasi      | [`PenghitungNilaiInterface` (`hitung()`, `nama()`) diimplementasikan oleh `KalkulatorBerbobot` dan `KalkulatorRataRata` melalui `AbstractPenghitungNilai`. Selain itu ada 4 interface repository, masing-masing diimplementasikan oleh class Eloquent-nya. ]                      |
| 4  | Enum dengan behavior                         | [`JenisPenilaian::bobot()` dan `label()`, `LevelKursus::nilaiMinimalLulus()` dan `levelBerikutnya()`, `PredikatNilai::dariSkor()` dan `keterangan()`. Enum menyimpan aturan bisnis, bukan sekadar nilai statis. ]                                              |
| 5  | Minimal 3 custom exception yang membawa data | [6 exception turunan `KursusException`: `AnggotaTidakDitemukanException`, `KelasTidakDitemukanException`, `PendaftaranTidakDitemukanException`, `PendaftaranGandaException`, `KelasPenuhException`, `SkorTidakValidException`. Masing-masing membawa data spesifik (contoh `SkorTidakValidException` membawa `skor` dan `jenis`, `KelasPenuhException` membawa `kelasId` dan `kapasitas`), diekspos lewat `data()` dan ditampilkan di response JSON.]                                        |
| 6  | Repository pattern dan DI lewat constructor  | [Repository Pattern dengan dependency injection lewat constructor. Service menerima interface repository (contoh `PendaftaranService` menerima `AnggotaRepositoryInterface`, `KelasRepositoryInterface`, dan `PendaftaranRepositoryInterface`), dan implementasinya di-bind di `AppServiceProvider`. Alur: Controller → Service → Repository → Model.]       |
| 7  | Minimal 8 unit test lulus                    | [25 unit test dalam 9 file di `tests/Unit/`, semuanya berstatus passed saat `php artisan test` dijalankan. Mencakup enum, kalkulator, exception, value object `Rapor`, dan 3 service (repository di-mock sehingga tidak butuh database).]                               |
| 8  | Class diagram (PlantUML) dan ERD             |[Class Diagram (`docs/diagram/class-diagram.png`) dan ERD (`docs/diagram/erd.png`), keduanya di-link dari README. Sumber diagram: `class-diagram.puml`, `erd.puml`, dan `erd.drawio`]|

## Instalasi

### Prasyarat

Sebelum memulai, pastikan perangkat sudah memiliki:

- **PHP** >= 8.4
- **Composer**
- **MySQL** (melalui Laragon atau XAMPP, nyalakan dulu MySQL-nya)
- **Git**
- **Thunder Client** (ekstensi VS Code) atau **Postman** untuk mencoba endpoint

### 1. Clone Repository

```bash
git clone https://github.com/anravencroft/TugasBesar_PBO-A_Kelompok-5_SistemPenilaianKursusBahasaJepang
cd sistem-penilaian-kursus-jepang
```

### 2. Install Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment (.env)

Untuk Windows (CMD):

```bash
copy .env.example .env
```

Untuk Mac, Linux, Git Bash, atau PowerShell:

```bash
cp .env.example .env
```

Lalu sesuaikan koneksi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=KurJep
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database

Buat tabel sekaligus isi data dummy:

```bash
php artisan migrate --seed
```

Untuk mengosongkan database dan mengisi ulang dari awal:

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Server

```bash
php artisan serve
```

API dapat diakses di `http://localhost:8000/api/...`.

### 7. Jalankan Unit Test

```bash
php artisan test
```

### 8. Import Collection API

Import file `docs/collection/thunder-collection_Kursus Bahasa Jepang.json` ke Thunder Client atau Postman, lalu jalankan request secara berurutan.

## Alur Penggunaan

<!--
Tulis urutan memakai API dari awal sampai akhir, sebutkan endpoint di setiap langkah.
Contoh dari project warung:
1. Login lewat POST /api/login untuk mendapatkan Bearer Token.
2. Kelola data produk lewat /api/produk.
3. Catat transaksi lewat POST /api/transaksi (stok berkurang otomatis).
4. Lihat laporan lewat GET /api/laporan.
-->

1. [Lihat data kelas: GET /api/kelas untuk mengetahui ID kelas dan ID pengajar (dari seeder: kelas 1 = N5, kelas 2 = N3).]
2. [Menambah peserta baru: POST /api/anggota dengan body nama, no_anggota, umur, alamat. Catat id anggota dari respons (misal 4).]
3. [Daftarkan peserta ke kelas: POST /api/pendaftaran dengan body anggota_kursus_id dan kelas_kursus_id. Catat id pendaftaran dari respons (misal 4). Pendaftaran ditolak bila peserta sudah terdaftar di kelas itu (409) atau kelas penuh (422).]
4. [Input nilai: POST /api/penilaian sebanyak 5 kali, satu per jenis (kosakata, tata_bahasa, membaca, mendengar, berbicara), memakai pendaftaran_id dari langkah 3. Skor harus 0 sampai 100. Mengirim jenis yang sama lagi akan memperbarui nilai lama.]
5. [Lihat rapor: GET /api/rapor/{pendaftaran_id} untuk melihat rincian nilai, nilai akhir berbobot, predikat, dan status LULUS atau TIDAK LULUS.]
6. [Ubah atau hapus peserta bila perlu: PUT /api/anggota/{id} atau DELETE /api/anggota/{id}. Menghapus peserta ikut menghapus pendaftaran dan nilainya.]

## Endpoint

Semua request memakai header `Accept: application/json`.

<!-- Jika memakai login, tambahkan: Endpoint yang dilindungi memakai header Authorization: Bearer <token>. -->

<!--
Aturan pengisian tabel:
- URL ditulis lengkap dengan host dan port, contoh http://localhost:8000/api/produk.
- Kolom Hasil berisi JSON ASLI hasil copy-paste dari Thunder Client atau Postman. Jangan dikarang atau disingkat dengan "...".
- Jika hasilnya berupa daftar yang panjang, cukup tampilkan SATU item.
- Untuk POST, PUT, dan PATCH, tulis body request di kolom Deskripsi.
- Tulis kode status HTTP di awal kolom Hasil, misal 200, 201, 404, 422.
-->

| Method | URL                                           | Deskripsi                                                           | Hasil                                                      |
| ------ | --------------------------------------------- | ------------------------------------------------------------------- | ---------------------------------------------------------- |
| GET | http://localhost:8000/api/anggota | Menampilkan semua anggota (30 data, ditampilkan satu) | *200* {"success":true,"message":"Daftar anggota kursus","data":[{"id":26,"nama":"Agus Setiawan","no_anggota":"JP-026","umur":15,"alamat":"Karanganyar","created_at":"2026-12-09T05:34:07.000000Z","updated_at":"2026-12-09T05:34:07.000000Z"}]} |
| GET | http://localhost:8000/api/anggota/1 | Menampilkan satu anggota berdasarkan ID | *200* {"success":true,"message":"Detail anggota","data":{"id":1,"nama":"Budi Santoso","no_anggota":"JP-001","umur":15,"alamat":"Surakarta","created_at":"2026-12-09T05:34:07.000000Z","updated_at":"2026-12-09T05:34:07.000000Z"}} |
| POST | http://localhost:8000/api/anggota | Menambahkan anggota baru<br>Body: {"nama":"Eka Putri","no_anggota":"JP-031","umur":20,"alamat":"Klaten"} | *201* {"success":true,"message":"Anggota berhasil ditambahkan","data":{"nama":"Eka Putri","no_anggota":"JP-031","umur":20,"alamat":"Klaten","updated_at":"2026-12-09T06:00:00.000000Z","created_at":"2026-12-09T06:00:00.000000Z","id":31}} |
| PUT | http://localhost:8000/api/anggota/1 | Mengubah data anggota (boleh sebagian field)<br>Body: {"umur":21,"alamat":"Solo"} | *200* {"success":true,"message":"Anggota berhasil diperbarui","data":{"id":1,"nama":"Budi Santoso","no_anggota":"JP-001","umur":21,"alamat":"Solo","created_at":"2026-12-09T05:34:07.000000Z","updated_at":"2026-12-09T06:05:00.000000Z"}} |
| DELETE | http://localhost:8000/api/anggota/31 | Menghapus anggota berdasarkan ID | *200* {"success":true,"message":"Anggota berhasil dihapus","data":null} |
| GET | http://localhost:8000/api/kelas | Menampilkan semua kelas beserta pengajar (30 data, ditampilkan satu) | *200* {"success":true,"message":"Daftar kelas kursus","data":[{"id":1,"nama_kelas":"Nihongo Dasar A","level":"N5","kapasitas":15,"pengajar_id":1,"created_at":"2026-12-09T05:34:07.000000Z","updated_at":"2026-12-09T05:34:07.000000Z","pengajar":{"id":1,"nama":"Tanaka Hiroshi","email":"sensei01@kursus.test","spesialisasi":"Percakapan","created_at":"2026-12-09T05:34:07.000000Z","updated_at":"2026-12-09T05:34:07.000000Z"}}]} |
| GET | http://localhost:8000/api/kelas/1 | Menampilkan satu kelas berdasarkan ID | *200* {"success":true,"message":"Detail kelas","data":{"id":1,"nama_kelas":"Nihongo Dasar A","level":"N5","kapasitas":15,"pengajar_id":1,"created_at":"2026-12-09T05:34:07.000000Z","updated_at":"2026-12-09T05:34:07.000000Z","pengajar":{"id":1,"nama":"Tanaka Hiroshi","email":"sensei01@kursus.test","spesialisasi":"Percakapan","created_at":"2026-12-09T05:34:07.000000Z","updated_at":"2026-12-09T05:34:07.000000Z"}}} |
| POST | http://localhost:8000/api/kelas | Menambahkan kelas baru. level salah satu dari N5, N4, N3, N2, N1<br>Body: {"nama_kelas":"Nihongo Lanjut C","level":"N4","kapasitas":15,"pengajar_id":1} | *201* {"success":true,"message":"Kelas berhasil ditambahkan","data":{"nama_kelas":"Nihongo Lanjut C","level":"N4","kapasitas":15,"pengajar_id":1,"updated_at":"2026-12-09T06:10:00.000000Z","created_at":"2026-12-09T06:10:00.000000Z","id":31,"pengajar":{"id":1,"nama":"Tanaka Hiroshi","email":"sensei01@kursus.test","spesialisasi":"Percakapan","created_at":"2026-12-09T05:34:07.000000Z","updated_at":"2026-12-09T05:34:07.000000Z"}}} |
| POST | http://localhost:8000/api/pendaftaran | Mendaftarkan anggota ke kelas (catat id hasilnya untuk input nilai)<br>Body: {"anggota_kursus_id":31,"kelas_kursus_id":1} | *201* {"success":true,"message":"Pendaftaran berhasil","data":{"anggota_kursus_id":31,"kelas_kursus_id":1,"tanggal_daftar":"2026-12-09","updated_at":"2026-12-09T06:15:00.000000Z","created_at":"2026-12-09T06:15:00.000000Z","id":31}} |
| POST | http://localhost:8000/api/penilaian | Menginput atau memperbarui nilai satu komponen. jenis: kosakata, tata_bahasa, membaca, mendengar, berbicara. skor: 0 sampai 100<br>Body: {"pendaftaran_id":31,"jenis":"kosakata","skor":85,"catatan":"Bagus"} | *201* {"success":true,"message":"Nilai berhasil disimpan","data":{"pendaftaran_id":31,"jenis":"kosakata","skor":85.0,"catatan":"Bagus","updated_at":"2026-12-09T06:20:00.000000Z","created_at":"2026-12-09T06:20:00.000000Z","id":151}} |
| GET | http://localhost:8000/api/rapor/1 | Menampilkan rapor satu pendaftaran: detail nilai, nilai akhir berbobot, predikat, dan status lulus | *200* {"success":true,"message":"Rapor peserta","data":{"nama_anggota":"Budi Santoso","kelas":"Nihongo Dasar A","level":"JLPT N5 (Pemula)","detail":[{"jenis":"kosakata","label":"Kosakata (Moji-Goi)","skor":80.0,"bobot":0.2,"kontribusi":16.0},{"jenis":"tata_bahasa","label":"Tata Bahasa (Bunpou)","skor":70.0,"bobot":0.25,"kontribusi":17.5},{"jenis":"membaca","label":"Membaca (Dokkai)","skor":90.0,"bobot":0.2,"kontribusi":18.0},{"jenis":"mendengar","label":"Mendengar (Choukai)","skor":60.0,"bobot":0.2,"kontribusi":12.0},{"jenis":"berbicara","label":"Berbicara (Kaiwa)","skor":100.0,"bobot":0.15,"kontribusi":15.0}],"nilai_akhir":78.5,"predikat":"B","keterangan_predikat":"Baik","nilai_minimal_lulus":60,"status":"LULUS"}} |
| POST | http://localhost:8000/api/penilaian | Contoh error: skor di luar rentang 0-100<br>Body: {"pendaftaran_id":31,"jenis":"kosakata","skor":150} | *422* {"success":false,"message":"Skor 150 untuk Kosakata (Moji-Goi) tidak valid. Skor harus 0 sampai 100.","errors":{"skor":150.0,"jenis":"kosakata"}} |
| POST | http://localhost:8000/api/pendaftaran | Contoh error: anggota sudah terdaftar di kelas yang sama<br>Body: {"anggota_kursus_id":1,"kelas_kursus_id":1} | *409* {"success":false,"message":"Anggota 1 sudah terdaftar di kelas 1.","errors":{"anggota_id":1,"kelas_id":1}} |

### Contoh Respons Error

<!-- Tampilkan minimal satu contoh untuk setiap custom exception. -->

| Kondisi                                | Method dan URL                                                   | Hasil                                         |
| -------------------------------------- | ---------------------------------------------------------------- | --------------------------------------------- |
| Anggota tidak ditemukan (AnggotaTidakDitemukanException) | GET http://localhost:8000/api/anggota/999 | *404* {"success":false,"message":"Anggota dengan ID 999 tidak ditemukan.","errors":{"anggota_id":999}} |
| Kelas tidak ditemukan (KelasTidakDitemukanException) | GET http://localhost:8000/api/kelas/999 | *404* {"success":false,"message":"Kelas dengan ID 999 tidak ditemukan.","errors":{"kelas_id":999}} |
| Pendaftaran tidak ditemukan saat melihat rapor (PendaftaranTidakDitemukanException) | GET http://localhost:8000/api/rapor/999 | *404* {"success":false,"message":"Pendaftaran dengan ID 999 tidak ditemukan.","errors":{"pendaftaran_id":999}} |
| Anggota sudah terdaftar di kelas yang sama (PendaftaranGandaException)<br>Body: {"anggota_kursus_id":1,"kelas_kursus_id":1} | POST http://localhost:8000/api/pendaftaran | *409* {"success":false,"message":"Anggota 1 sudah terdaftar di kelas 1.","errors":{"anggota_id":1,"kelas_id":1}} |
| Kelas sudah penuh (KelasPenuhException)<br>Body: {"anggota_kursus_id":3,"kelas_kursus_id":31} (kelas 31 berkapasitas 1 dan sudah terisi) | POST http://localhost:8000/api/pendaftaran | *422* {"success":false,"message":"Kelas 31 sudah penuh (kapasitas 1 peserta).","errors":{"kelas_id":31,"kapasitas":1}} |
| Skor di luar rentang 0-100 (SkorTidakValidException)<br>Body: {"pendaftaran_id":1,"jenis":"kosakata","skor":150} | POST http://localhost:8000/api/penilaian | *422* {"success":false,"message":"Skor 150 untuk Kosakata (Moji-Goi) tidak valid. Skor harus 0 sampai 100.","errors":{"skor":150.0,"jenis":"kosakata"}} |
| Validasi gagal (bawaan Laravel, bukan custom exception)<br>Body: {} | POST http://localhost:8000/api/anggota | *422* {"message":"The nama field is required. (and 3 more errors)","errors":{"nama":["The nama field is required."],"no_anggota":["The no anggota field is required."],"umur":["The umur field is required."],"alamat":["The alamat field is required."]}} |

## ERD

<!-- Nama file gambar harus sama persis dengan file di folder docs/diagram, termasuk huruf besar-kecilnya. -->

![ERD](docs/diagram/erd.png)

## Class Diagram

![Class Diagram](docs/diagram/class-diagram.png)

## Tim Pengembang

| Nama             | NPM   | Kontribusi               |
| ---------------- | ----- | ------------------------ |
| Azzahra Navisha | 4525210118 | Merancang source code dan membuat Class Diagram: menyusun struktur model, controller, dan route untuk modul Anggota, Kelas, Pendaftaran, Penilaian, dan Rapor; membuat Class Diagram yang menggambarkan atribut, method, dan relasi antar kelas (misalnya Kelas dengan Pengajar, Pendaftaran dengan Anggota dan Kelas); serta memastikan kode sesuai rancangan. |
| Delia Veris Maureta | 4525210119 | Turut membantu merancang source code dan ERD: ikut mengimplementasikan fitur API, seperti validasi skor 0-100, pencegahan pendaftaran ganda (409), dan perhitungan nilai akhir berbobot; membuat ERD yang memuat tabel, primary key, foreign key, dan relasinya; serta membantu menguji endpoint.  |
| Arsanti Nur Indriani | 4525210128 | Membuat Laporan,menyusun Readme laporan PDF dan merancang Power Point  |
<?php

namespace Database\Seeders;

use App\Models\Pengaduan;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal:
     * - 1 akun admin  : admin@pdam.test / password
     * - 8 pelanggan   : login dengan no. pelanggan (mis. PA-0012) / password
     * - contoh pengaduan beserta riwayat tanggapannya
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin PDAM',
            'email' => 'admin@gmail.com',
            'no_hp' => '0812-0000-0000',
            'role' => 'admin',
            'password' => 'password',
        ]);

        // $pelanggan = collect([
        //     ['Ahmad Fauzi', 'PA-0012', 'RT 01 Dusun I, Desa Pulau Aro', '0812-7345-1120', 'ahmad.fauzi@mail.com', true],
        //     ['Siti Rahmawati', 'PA-0027', 'RT 03 Dusun I, Desa Pulau Aro', '0813-6621-9087', 'siti.rahma@mail.com', true],
        //     ['Budi Santoso', 'PA-0041', 'RT 02 Dusun II, Desa Pulau Aro', '0852-6610-3321', null, true],
        //     ['Nurhayati', 'PA-0058', 'RT 05 Dusun II, Desa Pulau Aro', '0821-7788-4410', 'nurhayati@mail.com', true],
        //     ['Rizky Pratama', 'PA-0063', 'RT 01 Dusun III, Desa Pulau Aro', '0811-7400-2296', 'rizky.p@mail.com', true],
        //     ['Dewi Lestari', 'PA-0079', 'RT 04 Dusun III, Desa Pulau Aro', '0853-1122-6678', null, false],
        //     ['Hendra Gunawan', 'PA-0085', 'RT 02 Dusun IV, Desa Pulau Aro', '0812-9090-1145', 'hendra.g@mail.com', true],
        //     ['Yulia Safitri', 'PA-0094', 'RT 06 Dusun IV, Desa Pulau Aro', '0822-3345-7781', 'yulia.s@mail.com', true],
        // ])->mapWithKeys(fn ($r) => [$r[1] => User::create([
        //     'name' => $r[0],
        //     'no_pelanggan' => $r[1],
        //     'alamat' => $r[2],
        //     'no_hp' => $r[3],
        //     'email' => $r[4],
        //     'is_active' => $r[5],
        //     'role' => 'pelanggan',
        //     'password' => 'password',
        // ])]);

        // // [no_pelanggan, kategori, judul, deskripsi, lokasi, hari_lalu, alur status]
        // $contoh = [
        //     ['PA-0094', 'meteran', 'Meteran air berembun dan sulit dibaca', 'Kaca meteran berembun sehingga angka tidak terbaca saat pencatatan.', 'RT 06 Dusun IV', 62, ['diverifikasi', 'diproses', 'selesai']],
        //     ['PA-0063', 'aliran', 'Air mati seharian', 'Air tidak mengalir dari pagi sampai malam tanpa pemberitahuan.', 'RT 01 Dusun III', 55, ['diverifikasi', 'diproses', 'selesai']],
        //     ['PA-0027', 'bocor', 'Pipa bocor dekat sekolah', 'Pipa distribusi di depan SD bocor dan membuat jalan becek.', 'Depan SD Negeri, Dusun I', 48, ['diverifikasi', 'diproses', 'selesai']],
        //     ['PA-0058', 'kualitas', 'Air berbau kaporit menyengat', 'Bau kaporit sangat kuat sejak dua hari terakhir.', 'RT 05 Dusun II', 40, ['diverifikasi', 'selesai']],
        //     ['PA-0085', 'tagihan', 'Tagihan ganda bulan Oktober', 'Tagihan bulan Oktober tercatat dua kali.', 'RT 02 Dusun IV', 33, ['diverifikasi', 'diproses', 'selesai']],
        //     ['PA-0041', 'bocor', 'Sambungan pipa ke rumah bocor', 'Sambungan pipa sebelum meteran bocor dan merembes ke halaman.', 'RT 02 Dusun II', 12, ['diverifikasi', 'diproses', 'selesai']],
        //     ['PA-0085', 'lainnya', 'Permintaan pindah posisi meteran', 'Mohon meteran dipindahkan karena rumah sedang direnovasi.', 'RT 02 Dusun IV', 10, ['ditolak']],
        //     ['PA-0058', 'aliran', 'Tekanan air sangat kecil', 'Air mengalir tetapi sangat kecil, terutama sore hari, sehingga bak mandi tidak bisa terisi.', 'RT 05 Dusun II', 8, ['diverifikasi', 'diproses']],
        //     ['PA-0063', 'meteran', 'Meteran air macet', 'Angka di meteran tidak berubah walaupun air digunakan setiap hari.', 'RT 01 Dusun III', 6, ['diverifikasi', 'diproses', 'selesai']],
        //     ['PA-0012', 'kualitas', 'Air keruh dan berbau', 'Air yang keluar berwarna kecokelatan dan sedikit berbau, sudah berlangsung dua hari.', 'RT 01 Dusun I', 4, ['diverifikasi', 'diproses', 'selesai']],
        //     ['PA-0027', 'tagihan', 'Tagihan bulan November tidak wajar', 'Tagihan bulan November naik hampir 3 kali lipat dibanding bulan biasanya, padahal pemakaian normal.', 'RT 03 Dusun I', 2, ['diverifikasi']],
        //     ['PA-0041', 'bocor', 'Pipa bocor di pinggir jalan', 'Ada pipa distribusi yang bocor cukup besar di pinggir jalan desa, air terus keluar dan menggenangi jalan.', 'Simpang tiga Dusun II, dekat warung Pak Udin', 1, ['diverifikasi', 'diproses']],
        //     ['PA-0012', 'aliran', 'Air tidak mengalir sejak pagi', 'Sejak pukul 06.00 air di rumah sama sekali tidak mengalir. Tetangga di RT yang sama juga mengalami hal serupa.', 'Depan Masjid Al-Ikhlas, RT 01 Dusun I', 0, []],
        // ];

        // $catatan = [
        //     'diverifikasi' => 'Pengaduan sudah diverifikasi petugas dan akan segera ditindaklanjuti.',
        //     'diproses' => 'Tim lapangan sedang menangani masalah ini.',
        //     'selesai' => 'Penanganan selesai. Silakan hubungi kami jika masalah muncul kembali.',
        //     'ditolak' => 'Permintaan ini tidak termasuk pengaduan layanan. Silakan ajukan langsung ke kantor PDAM.',
        // ];

        // $sekarang = CarbonImmutable::now();

        // foreach ($contoh as [$noPel, $kategori, $judul, $deskripsi, $lokasi, $hariLalu, $alur]) {
        //     $waktu = $sekarang->subDays($hariLalu)->setTime(rand(7, 10), rand(0, 59));
        //     $waktu = $waktu->greaterThan($sekarang) ? $sekarang->subHours(2) : $waktu;
        //     Carbon::setTestNow($waktu);

        //     $p = Pengaduan::create([
        //         'kode' => Pengaduan::buatKode(),
        //         'user_id' => $pelanggan[$noPel]->id,
        //         'kategori' => $kategori,
        //         'judul' => $judul,
        //         'deskripsi' => $deskripsi,
        //         'lokasi' => $lokasi,
        //         'status' => 'menunggu',
        //     ]);
        //     $p->tanggapan()->create(['status' => 'menunggu', 'catatan' => 'Pengaduan diterima dan menunggu verifikasi petugas.']);

        //     foreach ($alur as $status) {
        //         $berikut = $waktu->addHours(rand(3, 20));
        //         $waktu = $berikut->greaterThan($sekarang) ? $waktu->addMinutes(20) : $berikut;
        //         Carbon::setTestNow($waktu);
        //         $p->tanggapan()->create(['user_id' => $admin->id, 'status' => $status, 'catatan' => $catatan[$status]]);
        //         $p->update(['status' => $status]);
        //     }
        // }

        Carbon::setTestNow();
    }
}

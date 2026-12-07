<?php

namespace Database\Seeders;

use App\Models\Letter;
use Illuminate\Database\Seeder;

class LetterSeeder extends Seeder
{
    /**
     * Seed representative outgoing and incoming letters.
     */
    public function run(): void
    {
        $keluar = [
            ['422/HRD/PSP/SMI/XII/2026', '2026-12-04', 'Surat Keterangan Kerja', 'Andhi S Wibisono', 'Site ITP - Cirebon', 'terkirim'],
            ['421/HRD/PSP/SMI/XII/2026', '2026-12-04', 'Offering Letter', 'Marcomm - Setiaji Ahmad Pawas', 'HO - Manggarai', 'terkirim'],
            ['420/PROC/PSP/SMI/XII/2026', '2026-12-03', 'Surat Kontrak DT', 'PT Buana Ekspres Sejahtera', 'Jakarta Timur', 'draft'],
            ['419/HRD/PSP/SMI/XII/2026', '2026-12-02', 'PKWT', 'Sunarto - Sr. Mekanik', 'Workshop - Citeureup', 'terkirim'],
            ['415/FIN/PSP/SMI/XII/2026', '2026-12-01', 'Pengajuan Pembayaran Termin II', 'PT Karya Beton Nusantara', 'Bekasi', 'draft'],
            ['412/HRD/PSP/SMI/XI/2026', '2026-11-28', 'Perjanjian Trainee Operator SM', 'Mohammat Fathur Rohman', 'Site ITP', 'selesai'],
            ['411/HRD/PSP/SMI/XI/2026', '2026-11-28', 'Offering Trainee Opr. SM', 'Mohammat Fathur Rohman', 'Site ITP - Cirebon', 'selesai'],
            ['408/OPS/PSP/SMI/XI/2026', '2026-11-25', 'Laporan Produksi Bulan Oktober 2026', 'Head Office Finance', 'HO - Manggarai', 'selesai'],
            ['405/GA/PSP/SMI/XI/2026', '2026-11-21', 'Permohonan Izin Operasional Kendaraan', 'Dinas Perhubungan Kab. Bogor', 'Cibinong', 'terkirim'],
            ['401/PROC/PSP/SMI/XI/2026', '2026-11-18', 'Pemesanan Sparepart Excavator PC200', 'PT Prima Parts Indonesia', 'Bandung', 'terkirim'],
            ['398/OPS/PSP/SMI/XI/2026', '2026-11-14', 'Undangan Rapat Koordinasi Bulanan', 'Seluruh Kepala Site', 'HO - Manggarai', 'selesai'],
            ['395/HRD/PSP/SMI/XI/2026', '2026-11-11', 'Surat Peringatan Pertama', 'Rahmat Hidayat', 'Site Rumpin', 'selesai'],
            ['390/FIN/PSP/SMI/XI/2026', '2026-11-06', 'Rekonsiliasi Biaya BBM Oktober', 'PT Energi Prima Mandiri', 'Cilegon', 'selesai'],
            ['387/GA/PSP/SMI/XI/2026', '2026-11-03', 'Pengajuan Perpanjangan Sewa Mess', 'CV Graha Sejahtera', 'Citeureup', 'draft'],
            ['382/OPS/PSP/SMI/X/2026', '2026-10-29', 'Rencana Kerja Penambangan November', 'Kepala Teknik Tambang', 'HO - Manggarai', 'selesai'],
            ['378/PROC/PSP/SMI/X/2026', '2026-10-24', 'Permintaan Penawaran Harga Ban Dump Truck', 'PT Ban Nusantara', 'Tangerang', 'terkirim'],
        ];

        $masuk = [
            ['INT/1287/XII/2026', '2026-12-05', 'Konfirmasi Jadwal Audit Eksternal', 'PT Sucofindo', 'Jakarta Selatan', 'baru'],
            ['INT/1285/XII/2026', '2026-12-04', 'Invoice No. INV-2026-1187', 'PT Prima Parts Indonesia', 'Bandung', 'diproses'],
            ['INT/1281/XII/2026', '2026-12-02', 'Permohonan Site Visit Calon Mitra', 'PT Mitra Tambang Sejahtera', 'Samarinda', 'baru'],
            ['INT/1276/XI/2026', '2026-11-30', 'Pemberitahuan Kenaikan Harga BBM Industri', 'PT Energi Prima Mandiri', 'Cilegon', 'diproses'],
            ['INT/1274/XI/2026', '2026-11-27', 'Surat Izin Masuk Kawasan Tambang', 'Dinas ESDM Provinsi Jawa Barat', 'Bandung', 'selesai'],
            ['INT/1269/XI/2026', '2026-11-24', 'Penawaran Sewa Alat Berat', 'CV Alat Berat Mandiri', 'Cirebon', 'baru'],
            ['INT/1263/XI/2026', '2026-11-20', 'Hasil Uji Laboratorium Material', 'PT Laboratorium Teknik', 'Bekasi', 'selesai'],
            ['INT/1258/XI/2026', '2026-11-17', 'Undangan Sosialisasi K3 Pertambangan', 'Dinas Tenaga Kerja', 'Bogor', 'diproses'],
            ['INT/1252/XI/2026', '2026-11-12', 'Tagihan Jasa Perbaikan Excavator', 'PT Servis Alat Berat', 'Cibinong', 'diproses'],
            ['INT/1247/XI/2026', '2026-11-09', 'Permohonan Data Produksi Triwulan III', 'Kementerian ESDM', 'Jakarta', 'selesai'],
            ['INT/1241/XI/2026', '2026-11-05', 'Pemberitahuan Pemadaman Listrik Terjadwal', 'PLN UP3 Bogor', 'Bogor', 'selesai'],
            ['INT/1236/X/2026', '2026-10-30', 'Konfirmasi Pesanan Sparepart', 'PT Prima Parts Indonesia', 'Bandung', 'selesai'],
            ['INT/1230/X/2026', '2026-10-26', 'Undangan Tender Pengadaan BBM', 'PT Energi Prima Mandiri', 'Cilegon', 'selesai'],
        ];

        foreach ($keluar as [$nomor, $tanggal, $perihal, $tujuan, $alamat, $status]) {
            Letter::create([
                'type' => 'keluar',
                'nomor_surat' => $nomor,
                'tanggal' => $tanggal,
                'perihal' => $perihal,
                'tujuan' => $tujuan,
                'alamat' => $alamat,
                'status' => $status,
            ]);
        }

        foreach ($masuk as [$nomor, $tanggal, $perihal, $pengirim, $alamat, $status]) {
            Letter::create([
                'type' => 'masuk',
                'nomor_surat' => $nomor,
                'tanggal' => $tanggal,
                'perihal' => $perihal,
                'pengirim' => $pengirim,
                'alamat' => $alamat,
                'status' => $status,
            ]);
        }
    }
}

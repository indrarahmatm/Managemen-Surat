<?php

namespace Database\Factories;

use App\Models\Letter;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Letter>
 */
class LetterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = Carbon::instance(fake()->dateTimeBetween('-6 months', 'now'));
        $unit = fake()->randomElement(['HRD', 'PROC', 'FIN', 'GA', 'OPS']);
        $romanMonths = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

        return [
            'type' => 'keluar',
            'nomor_surat' => sprintf(
                '%03d/%s/PSP/SMI/%s/%s',
                fake()->numberBetween(100, 999),
                $unit,
                $romanMonths[$date->month - 1],
                $date->year
            ),
            'tanggal' => $date->toDateString(),
            'perihal' => fake()->randomElement([
                'Surat Keterangan Kerja',
                'Offering Letter',
                'Surat Kontrak Kerja',
                'Pengajuan Pembelian Sparepart',
                'Undangan Rapat Koordinasi',
                'Laporan Bulanan Produksi',
                'Permohonan Izin Kendaraan',
            ]),
            'tujuan' => fake()->name(),
            'pengirim' => null,
            'alamat' => fake()->randomElement([
                'Site ITP - Cirebon',
                'HO - Manggarai',
                'Workshop - Citeureup',
                'Site Rumpin',
                'PT Buana Ekspres Sejahtera',
            ]),
            'status' => fake()->randomElement(['draft', 'terkirim', 'selesai']),
            'keterangan' => null,
        ];
    }

    public function keluar(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'keluar',
            'pengirim' => null,
            'status' => fake()->randomElement(['draft', 'terkirim', 'selesai']),
        ]);
    }

    public function masuk(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'masuk',
            'tujuan' => null,
            'pengirim' => fake()->company(),
            'status' => fake()->randomElement(['baru', 'diproses', 'selesai']),
        ]);
    }
}

<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;
use RuntimeException;

/**
 * Memasukkan mahasiswa dari data kampus. Aman dijalankan berulang: NIM baru dibuatkan akun,
 * NIM yang sudah ada hanya diperbarui nama dan prodinya. Kata sandi, email, dan kontaknya tidak disentuh.
 */
class MahasiswaSeeder extends Seeder
{
    /** Data asli ditaruh di sini, di luar Git. Kalau tidak ada, dipakai 30 data contoh. */
    public string $berkas = WRITEPATH . 'mahasiswa.csv';

    public function run()
    {
        $sandi = (string) env('seed.mahasiswa.password', '');

        if (! service('validation')->reset()->setRules(['sandi' => UserModel::ATURAN_SANDI])->run(['sandi' => $sandi])) {
            throw new RuntimeException('Isi seed.mahasiswa.password di file .env dulu. Minimal 8 karakter, berisi huruf dan angka.');
        }

        $model  = model(UserModel::class);
        $jumlah = ['baru' => 0, 'diperbarui' => 0, 'dilewati' => 0];

        foreach (self::baca(is_file($this->berkas) ? $this->berkas : __DIR__ . '/mahasiswa_contoh.csv') as $nomor => $data) {
            if (! service('validation')->reset()->setRules(UserModel::ATURAN_DATA)->run($data)) {
                $jumlah['dilewati']++;
                $this->tulis("Baris {$nomor} dilewati: " . implode(' ', service('validation')->getErrors()));

                continue;
            }

            $ada = $this->db->table('akun')->where('nim', $data['nim'])->get()->getRow();

            if ($ada === null) {
                $model->buatAkun($data + ['password' => $sandi], 'mahasiswa')->forcePasswordReset();
                $jumlah['baru']++;
            } else {
                $this->db->table('akun')->where('id', $ada->id)->update($data);
                $jumlah['diperbarui']++;
            }
        }

        $this->tulis("Mahasiswa baru: {$jumlah['baru']}. Diperbarui: {$jumlah['diperbarui']}. Dilewati: {$jumlah['dilewati']}.");
    }

    /**
     * Kolomnya nim, nama, prodi, dengan baris pertama sebagai judul. Pemisahnya koma atau titik koma (Excel berbahasa Indonesia).
     *
     * @return array<int, array{nim: string, nama: string, prodi: string}>
     */
    private static function baca(string $berkas): array
    {
        $baris   = file($berkas, FILE_IGNORE_NEW_LINES);
        $pemisah = str_contains($baris[0] ?? '', ';') ? ';' : ',';
        $hasil   = [];

        foreach (array_slice($baris, 1, preserve_keys: true) as $urut => $isi) {
            if (trim($isi) !== '') {
                [$nim, $nama, $prodi] = array_map(trim(...), str_getcsv($isi, $pemisah, '"', '')) + ['', '', ''];
                $hasil[$urut + 1]     = ['nim' => strtoupper($nim), 'nama' => $nama, 'prodi' => strtoupper($prodi)];
            }
        }

        return $hasil;
    }

    private function tulis(string $pesan): void
    {
        if (! $this->silent) {
            CLI::write($pesan);
        }
    }
}

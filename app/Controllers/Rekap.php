<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PembuatCsv;
use App\Libraries\PembuatPdf;
use App\Libraries\PengolahGambar;
use App\Models\DokumentasiModel;
use App\Models\KegiatanModel;
use App\Models\NarasumberModel;
use App\Models\PendaftaranModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Rekap extends BaseController
{
    private const FOTO_LAPORAN = 12;

    /** Berupa teks, karena tanggal asli tampil sebagai ##### di kolom Excel yang sempit. */
    private const WAKTU = 'd MMMM yyyy, HH.mm';

    public function index()
    {
        $model = model(KegiatanModel::class);

        return view('rekap', [
            'total'    => $model->totalRekap(boleh_kelola()),
            'kegiatan' => $model->rekap(boleh_kelola())->paginate(20),
            'pager'    => $model->pager,
        ]);
    }

    public function csv(string $jenis)
    {
        return match ($jenis) {
            'kegiatan' => $this->csvKegiatan(),
            'peserta'  => $this->csvPeserta(),
            default    => throw PageNotFoundException::forPageNotFound('Rekap tidak ditemukan.'),
        };
    }

    public function laporan(int $id)
    {
        $this->kegiatanTerlihat($id);
        $item   = model(KegiatanModel::class)->rekap(boleh_kelola())->find($id);
        $semua  = model(DokumentasiModel::class)->milik($id);
        $gambar = PengolahGambar::dokumentasi();
        $foto   = [];

        // Memakai versi kecil dari setiap foto, supaya PDF tetap ringan.
        foreach (array_slice($semua, 0, self::FOTO_LAPORAN) as $satu) {
            $foto[] = ['gambar' => $gambar->dataJpeg($satu['thumbnail']), 'keterangan' => $satu['keterangan']];
        }

        $pdf = PembuatPdf::buat('pdf/laporan', [
            'item'       => $item,
            'narasumber' => model(NarasumberModel::class)->milik($id),
            'jumlahFoto' => count($semua),
            'foto'       => array_values(array_filter($foto, static fn (array $satu): bool => $satu['gambar'] !== null)),
            'poster'     => PengolahGambar::poster()->dataJpeg((string) $item['poster_kartu']),
        ], nomorHalaman: true);
        AuditLogger::catat('unduh laporan', 'kegiatan ' . $id);

        return $this->kirimPdf('laporan-kegiatan-' . $id . '.pdf', $pdf);
    }

    private function csvKegiatan()
    {
        $semua = model(KegiatanModel::class)->rekap(boleh_kelola())->findAll();
        $baris = [];

        foreach ($semua as $n => $item) {
            $baris[] = [
                $n + 1, $item['judul'], $item['kategori'], tanggal($item['tanggal_mulai'], self::WAKTU), tanggal($item['tanggal_selesai'], self::WAKTU),
                $item['lokasi'], ucfirst($item['status_turunan']), $item['kuota'], $item['terisi'], $item['batal'], $item['hadir'],
                self::persen((int) $item['hadir'], (int) $item['terisi']),
            ];
        }

        $jumlah  = static fn (string $kolom): int => (int) array_sum(array_column($semua, $kolom));
        $baris[] = ['', 'Total', '', '', '', '', '', $jumlah('kuota'), $jumlah('terisi'), $jumlah('batal'), $jumlah('hadir'), self::persen($jumlah('hadir'), $jumlah('terisi'))];

        return $this->kirimCsv(
            'rekap-kegiatan',
            ['No', 'Kegiatan', 'Kategori', 'Mulai', 'Selesai', 'Lokasi', 'Status', 'Kuota', 'Terdaftar', 'Batal', 'Hadir', 'Kehadiran'],
            $baris,
            ['Rekap kegiatan', count($semua) . ' kegiatan'],
            'semua kegiatan',
        );
    }

    /**
     * Tanpa email, supaya data pribadi yang keluar sesedikit mungkin (NFR-P10).
     */
    private function csvPeserta()
    {
        $id    = $this->request->getGet('kegiatan');
        $id    = is_string($id) && ctype_digit($id) ? (int) $id : 0;
        $item  = $this->kegiatanTerlihat($id);
        $baris = [];

        foreach (model(PendaftaranModel::class)->pendaftar($id)->findAll() as $n => $orang) {
            $baris[] = [
                $n + 1, $orang['nama'], $orang['nim'] ?? '-', asal_peserta($orang), tanggal($orang['waktu_daftar'], self::WAKTU),
                ucfirst($orang['status']), match (true) {
                    $orang['status'] === 'batal' => '-',
                    $orang['hadir'] === '1'      => 'Hadir',
                    $orang['hadir'] === '0'      => 'Tidak hadir',
                    default                      => 'Belum ditandai',
                },
            ];
        }

        $nama = trim(substr(preg_replace('/[^a-z0-9]+/', '-', strtolower($item['judul'])), 0, 60), '-');

        return $this->kirimCsv(
            "peserta-{$id}-{$nama}",
            ['No', 'Nama', 'NIM', 'Prodi atau asal', 'Waktu daftar', 'Status', 'Kehadiran'],
            $baris,
            ['Peserta: ' . $item['judul'], 'Acara: ' . tanggal($item['tanggal_mulai'], self::WAKTU) . ($item['lokasi'] ? ', ' . $item['lokasi'] : ''), "{$item['terisi']} terdaftar dari {$item['kuota']} kursi"],
            'peserta kegiatan ' . $id,
        );
    }

    private static function persen(int $bagian, int $semua): string
    {
        return $semua === 0 ? '-' : round($bagian / $semua * 100) . '%';
    }

    private function kirimCsv(string $nama, array $judul, array $baris, array $kop, string $target)
    {
        AuditLogger::catat('ekspor CSV', $target);
        $kop[] = 'Diunduh ' . tanggal(date('Y-m-d H:i:s'), self::WAKTU);

        return $this->response->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $nama . '-' . date('Y-m-d') . '.csv"')
            ->setBody(PembuatCsv::buat($judul, $baris, $kop));
    }
}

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
        $baris = array_map(static fn (array $item): array => [
            $item['judul'], $item['kategori'], $item['tanggal_mulai'], ucfirst($item['status_turunan']),
            $item['kuota'], $item['terisi'], $item['batal'], $item['hadir'],
        ], model(KegiatanModel::class)->rekap(boleh_kelola())->findAll());

        return $this->kirimCsv('rekap-kegiatan', ['Kegiatan', 'Kategori', 'Mulai', 'Status', 'Kuota', 'Terdaftar', 'Batal', 'Hadir'], $baris, 'semua kegiatan');
    }

    /**
     * Tanpa email, supaya data pribadi yang keluar sesedikit mungkin (NFR-P10).
     */
    private function csvPeserta()
    {
        $id = $this->request->getGet('kegiatan');
        $id = is_string($id) && ctype_digit($id) ? (int) $id : 0;
        $this->kegiatanTerlihat($id);

        $baris = array_map(static fn (array $orang): array => [
            $orang['nama'], $orang['nim'], asal_peserta($orang), ucfirst($orang['status']), match ($orang['hadir']) {
                '1'     => 'Ya',
                '0'     => 'Tidak',
                default => '',
            },
        ], model(PendaftaranModel::class)->pendaftar($id)->findAll());

        return $this->kirimCsv('peserta-kegiatan-' . $id, ['Nama', 'NIM', 'Prodi atau asal', 'Status', 'Hadir'], $baris, 'peserta kegiatan ' . $id);
    }

    private function kirimCsv(string $nama, array $judul, array $baris, string $target)
    {
        AuditLogger::catat('ekspor CSV', $target);

        return $this->response->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $nama . '.csv"')
            ->setBody(PembuatCsv::buat($judul, $baris));
    }
}

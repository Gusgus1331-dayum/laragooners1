<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\FavoritModel;
use App\Models\KegiatanModel;
use App\Models\PendaftaranModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pendaftaran extends BaseController
{
    public function daftar(int $id)
    {
        $this->kegiatanTerlihat($id);
        $galat = model(PendaftaranModel::class)->daftar(auth()->id(), $id);

        return $this->kembali($id, $galat, 'daftar kegiatan', 'Kamu sudah terdaftar di kegiatan ini.');
    }

    public function batal(int $id)
    {
        // Draft tidak ditolak di sini, supaya peserta tetap bisa batal saat kegiatan disembunyikan.
        $galat = model(PendaftaranModel::class)->batal(auth()->id(), $id);

        return $this->kembali($id, $galat, 'batal kegiatan', 'Pendaftaranmu sudah dibatalkan.');
    }

    /**
     * Kegiatan milik pengguna yang sedang login (FR-P21).
     */
    public function milikSaya()
    {
        $kini   = date('Y-m-d H:i:s');
        $model  = model(KegiatanModel::class);
        $semua  = $model->diikuti(auth()->id());
        $datang = static fn (array $item): bool => $item['status_daftar'] === 'terdaftar' && $item['tanggal_selesai'] >= $kini;

        $bagian = $this->request->getGet('bagian');
        $bagian = in_array($bagian, ['riwayat', 'favorit'], true) ? $bagian : 'datang';
        $isi    = [
            'datang'  => array_filter($semua, $datang),
            'riwayat' => array_reverse(array_filter($semua, static fn (array $item): bool => ! $datang($item))),
        ];

        return view('kegiatan/saya', [
            'bagian'   => $bagian,
            'jumlah'   => array_map(count(...), $isi) + ['favorit' => model(FavoritModel::class)->jumlah(auth()->id())],
            'kegiatan' => $isi[$bagian] ?? $model->lengkap(false)->denganFavorit(auth()->id(), true)->orderBy('tanggal_mulai')->orderBy('kegiatan.id')->paginate(6),
            'pager'    => $bagian === 'favorit' ? $model->pager : null,
        ]);
    }

    /**
     * Daftar pendaftar satu kegiatan untuk staf (FR-P29).
     */
    public function pendaftar(int $id)
    {
        $model  = model(PendaftaranModel::class);
        $cari   = $this->request->getGet('cari');
        $cari   = is_string($cari) ? trim($cari) : '';
        $jumlah = static fn (?int $hadir): int => $model->where(['kegiatan_id' => $id, 'status' => 'terdaftar', 'hadir' => $hadir])->countAllResults();

        return view('kegiatan/pendaftar', [
            'item'      => $this->kegiatanTerlihat($id),
            'hadir'     => $jumlah(1),
            'belum'     => $jumlah(null),
            'cari'      => $cari,
            'pendaftar' => $model->pendaftar($id, $cari)->paginate(50),
            'pager'     => $model->pager,
        ]);
    }

    /**
     * Menandai satu peserta hadir atau tidak hadir (FR-P26).
     */
    public function hadir(int $id)
    {
        $model = model(PendaftaranModel::class);

        if ($model->find($id) === null) {
            throw PageNotFoundException::forPageNotFound('Pendaftaran tidak ditemukan.');
        }

        $hadir = $this->request->getPost('hadir') === '1';
        $galat = $model->tandaiHadir($id, $hadir);

        if ($galat === null) {
            AuditLogger::catat($hadir ? 'tandai hadir' : 'tandai tidak hadir', 'pendaftaran ' . $id);
        }

        return redirect()->to(strtok(previous_url(), '#') . '#pendaftar-' . $id)
            ->with($galat === null ? 'success' : 'error', $galat ?? 'Kehadiran sudah disimpan.');
    }

    public function hadirSemua(int $id)
    {
        $this->kegiatanTerlihat($id);
        $galat = model(PendaftaranModel::class)->tandaiSemuaHadir($id);

        if ($galat === null) {
            AuditLogger::catat('tandai semua hadir', 'kegiatan ' . $id);
        }

        return redirect()->to(site_url("kegiatan/{$id}/pendaftar"))
            ->with($galat === null ? 'success' : 'error', $galat ?? 'Semua peserta yang belum ditandai sekarang tercatat hadir.');
    }

    private function kembali(int $id, ?string $galat, string $aksi, string $sukses)
    {
        if ($galat === null) {
            AuditLogger::catat($aksi, 'kegiatan ' . $id);
        }

        return redirect()->to(site_url($aksi === 'batal kegiatan' ? 'kegiatan-saya' : 'kegiatan/' . $id))
            ->with($galat === null ? 'success' : 'error', $galat ?? $sukses);
    }
}

<?php

namespace App\Models;

use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

class KegiatanModel extends Model
{
    protected $table         = 'kegiatan';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'judul', 'kategori_id', 'kuota', 'poster_kartu', 'poster_flyer', 'deskripsi', 'lokasi',
        'tanggal_mulai', 'tanggal_selesai', 'buka_daftar', 'batas_daftar', 'status', 'untuk_umum', 'bersertifikat', 'catatan_acara',
    ];
    protected $useTimestamps = true;
    protected $afterFind     = ['isiStatusTurunan'];

    private const TERISI = "(SELECT COUNT(*) FROM pendaftaran p WHERE p.kegiatan_id = kegiatan.id AND p.status = 'terdaftar')";

    /**
     * Kegiatan beserta nama kategori, jumlah kursi terisi, dan `status_turunan`.
     */
    public function lengkap(bool $denganDraft): static
    {
        $this->select('kegiatan.*, kategori.nama AS kategori')
            ->select(self::TERISI . ' AS terisi', false)
            ->join('kategori', 'kategori.id = kegiatan.kategori_id');

        return $denganDraft ? $this : $this->where('kegiatan.status', 'terbit');
    }

    /**
     * Menambah kolom `favorit` (0 atau 1) untuk satu pengguna.
     */
    public function denganFavorit(int $userId, bool $hanyaFavorit = false): static
    {
        $this->select('(favorit.id IS NOT NULL) AS favorit', false)
            ->join('favorit', "favorit.kegiatan_id = kegiatan.id AND favorit.user_id = {$userId}", $hanyaFavorit ? 'inner' : 'left');

        return $this;
    }

    /**
     * Semua kegiatan yang pernah diikuti seorang mahasiswa, termasuk yang batal atau disembunyikan panitia.
     */
    public function diikuti(int $userId): array
    {
        return $this->lengkap(true)
            ->denganFavorit($userId)
            ->select('pendaftaran.id AS pendaftaran_id, pendaftaran.status AS status_daftar, pendaftaran.hadir')
            ->join('pendaftaran', 'pendaftaran.kegiatan_id = kegiatan.id')
            ->where('pendaftaran.user_id', $userId)
            ->orderBy('tanggal_mulai')
            ->findAll();
    }

    /**
     * Status menurut PRD 6.4, ditambah `segera` untuk pendaftaran yang belum dibuka. Urutan pemeriksaannya penting.
     */
    public static function statusTurunan(array $item): string
    {
        $kini = Time::now()->toDateTimeString();

        return match (true) {
            $item['status'] !== 'terbit'              => 'draft',
            $kini > $item['tanggal_selesai']          => 'selesai',
            $kini > $item['batas_daftar']             => 'ditutup',
            $kini < $item['buka_daftar']              => 'segera',
            (int) $item['terisi'] >= (int) $item['kuota'] => 'penuh',
            default                                   => 'dibuka',
        };
    }

    /**
     * Saringan SQL yang hasilnya sama dengan statusTurunan(). `berjalan` berarti belum selesai.
     */
    public function berstatus(string $status): static
    {
        $kini = Time::now()->toDateTimeString();

        if ($status === 'draft') {
            return $this->where('kegiatan.status', 'draft');
        }

        $this->where('kegiatan.status', 'terbit');

        return match ($status) {
            'selesai' => $this->where('tanggal_selesai <', $kini),
            'ditutup' => $this->where('tanggal_selesai >=', $kini)->where('batas_daftar <', $kini),
            'segera'  => $this->where('batas_daftar >=', $kini)->where('buka_daftar >', $kini),
            'penuh'   => $this->sedangDibuka($kini)->where(self::TERISI . ' >= kegiatan.kuota', null, false),
            'dibuka'  => $this->sedangDibuka($kini)->where(self::TERISI . ' < kegiatan.kuota', null, false),
            default   => $this->where('tanggal_selesai >=', $kini),
        };
    }

    private function sedangDibuka(string $kini): static
    {
        return $this->where('batas_daftar >=', $kini)->groupStart()->where('buka_daftar', null)->orWhere('buka_daftar <=', $kini)->groupEnd();
    }

    /**
     * Menerapkan pencarian, saringan, dan urutan dari alamat halaman. Nilai yang tidak dikenal diabaikan.
     *
     * @param array{cari: string, kategori: string, status: string, urut: string, umum: string} $saring
     */
    public function saring(array $saring): static
    {
        if ($saring['cari'] !== '') {
            // like() memakai `!` sebagai penanda, tetapi tidak menandai % dan _ dari pengguna.
            $this->like('judul', strtr($saring['cari'], ['!' => '!!', '%' => '!%', '_' => '!_']));
        }

        if (ctype_digit($saring['kategori'])) {
            $this->where('kategori_id', $saring['kategori']);
        }

        if (in_array($saring['status'], ['berjalan', 'segera', 'dibuka', 'penuh', 'ditutup', 'selesai', 'draft'], true)) {
            $this->berstatus($saring['status']);
        }

        if ($saring['umum'] === '1') {
            $this->where('untuk_umum', 1);
        }

        return match ($saring['urut']) {
            'terbaru' => $this->orderBy('kegiatan.id', 'DESC'),
            'judul'   => $this->orderBy('judul')->orderBy('kegiatan.id'),
            default   => $this->orderBy('tanggal_mulai')->orderBy('kegiatan.id'),
        };
    }

    /**
     * Pesan galat jika urutan tanggal salah, atau null. Format tanggal harus sama supaya bisa dibandingkan.
     */
    public static function galatTanggal(array $data): ?string
    {
        return match (true) {
            $data['tanggal_selesai'] < $data['tanggal_mulai'] => 'Acara selesai tidak boleh sebelum acara mulai.',
            $data['batas_daftar'] > $data['tanggal_mulai']    => 'Pendaftaran harus ditutup sebelum atau tepat saat acara mulai.',
            $data['buka_daftar'] >= $data['batas_daftar']     => 'Pendaftaran harus ditutup setelah tanggal dibuka.',
            default                                           => null,
        };
    }

    /**
     * Mengubah kegiatan. Mengembalikan pesan galat jika kuota kurang dari jumlah pendaftar.
     */
    public function ubah(int $id, array $data): ?string
    {
        $this->db->transException(true)->transStart();
        $this->kunci($id);

        $terisi = $this->db->table('pendaftaran')->where(['kegiatan_id' => $id, 'status' => 'terdaftar'])->countAllResults();

        if ((int) $data['kuota'] < $terisi) {
            $this->db->transRollback();

            return "Kuota tidak boleh kurang dari {$terisi}, yaitu jumlah pendaftar saat ini.";
        }

        $this->update($id, $data);
        $this->db->transComplete();

        return null;
    }

    /**
     * Menghapus kegiatan yang belum pernah punya pendaftar. Riwayat batal juga dihitung.
     */
    public function hapusJikaKosong(int $id): bool
    {
        $this->db->transException(true)->transStart();
        $this->kunci($id);

        if ($this->db->table('pendaftaran')->where('kegiatan_id', $id)->countAllResults() > 0) {
            $this->db->transRollback();

            return false;
        }

        $this->delete($id);
        $this->db->transComplete();

        return true;
    }

    /**
     * Kegiatan beserta jumlah `batal` dan `hadir`, terbaru lebih dulu (FR-P30).
     */
    public function rekap(bool $denganDraft): static
    {
        $hitung = "(SELECT COUNT(*) FROM pendaftaran p WHERE p.kegiatan_id = kegiatan.id AND p.status = '%s'%s)";

        return $this->lengkap($denganDraft)
            ->select(sprintf($hitung, 'batal', '') . ' AS batal', false)
            ->select(sprintf($hitung, 'terdaftar', ' AND p.hadir = 1') . ' AS hadir', false)
            ->orderBy('tanggal_mulai', 'DESC')
            ->orderBy('kegiatan.id', 'DESC');
    }

    /**
     * @return array{kegiatan: int, terdaftar: int, batal: int, hadir: int}
     */
    public function totalRekap(bool $denganDraft): array
    {
        $builder = $this->db->table('kegiatan k')
            ->select("COUNT(DISTINCT k.id) AS kegiatan, SUM(p.status <=> 'terdaftar') AS terdaftar, SUM(p.status <=> 'batal') AS batal,
                SUM(p.status <=> 'terdaftar' AND p.hadir <=> 1) AS hadir", false)
            ->join('pendaftaran p', 'p.kegiatan_id = k.id', 'left');

        if (! $denganDraft) {
            $builder->where('k.status', 'terbit');
        }

        return array_map(intval(...), $builder->get()->getRowArray());
    }

    /**
     * Angka untuk dashboard staf (FR-P22).
     *
     * @return array<string, int>
     */
    public function ringkasan(): array
    {
        return [
            'berjalan'    => $this->berstatus('berjalan')->countAllResults(),
            'draft'       => $this->berstatus('draft')->countAllResults(),
            'selesai'     => $this->berstatus('selesai')->countAllResults(),
            'pendaftar'   => $this->db->table('pendaftaran')->where('status', 'terdaftar')->countAllResults(),
            'perlu_hadir' => $this->belumDitandai()->countAllResults(),
        ];
    }

    /**
     * Kegiatan yang menunggu admin: belum ditandai hadir, belum ada poster, dan masih draft. Tiap jenis paling banyak tiga, yang terlama dulu.
     *
     * @return array<string, array{total: int, kegiatan: list<array>}>
     */
    public function perluDikerjakan(): array
    {
        $ambil = fn (self $model): array => [
            'total'    => $model->countAllResults(false),
            'kegiatan' => $model->orderBy('tanggal_mulai')->orderBy('id')->findAll(3),
        ];

        return [
            'hadir'  => $ambil($this->belumDitandai()),
            'poster' => $ambil($this->berstatus('berjalan')->where("COALESCE(poster_flyer, '') = ''", null, false)),
            'draft'  => $ambil($this->berstatus('draft')),
        ];
    }

    /**
     * Kegiatan yang sudah mulai dan masih punya peserta tanpa tanda hadir.
     */
    private function belumDitandai(): static
    {
        return $this->where('status', 'terbit')->where('tanggal_mulai <=', Time::now()->toDateTimeString())
            ->where("EXISTS (SELECT 1 FROM pendaftaran p WHERE p.kegiatan_id = kegiatan.id AND p.status = 'terdaftar' AND p.hadir IS NULL)", null, false);
    }

    /**
     * Kegiatan terdekat yang masih bisa didaftari, untuk bagian atas beranda.
     */
    public function berikutnya(): ?array
    {
        return $this->lengkap(false)->berstatus('dibuka')->orderBy('tanggal_mulai')->orderBy('kegiatan.id')->first();
    }

    /**
     * Tiga kegiatan terdekat yang masih dibuka, untuk halaman masuk dan buat akun.
     */
    public function mendatang(): array
    {
        return $this->lengkap(false)->berstatus('dibuka')->orderBy('tanggal_mulai')->orderBy('kegiatan.id')->findAll(3);
    }

    /**
     * Jumlah kegiatan terbit dan peserta hadir per bulan, untuk grafik di halaman Statistik. Hanya angka, tanpa data pribadi (AC-P33.1).
     *
     * @return list<array{awal: string, kegiatan: int, hadir: int}> Bulan yang kosong tetap ada dengan angka 0.
     */
    public function perBulan(Time $awal, int $jumlahBulan): array
    {
        $awal  = $awal->setDay(1)->setTime(0, 0, 0);
        $ada   = [];
        $hasil = [];
        $semua = $this->builder()
            ->select("DATE_FORMAT(tanggal_mulai, '%Y-%m-01') AS awal, COUNT(*) AS kegiatan", false)
            ->select("SUM((SELECT COUNT(*) FROM pendaftaran p WHERE p.kegiatan_id = kegiatan.id AND p.status = 'terdaftar' AND p.hadir = 1)) AS hadir", false)
            ->where('status', 'terbit')
            ->where('tanggal_mulai >=', $awal->toDateTimeString())
            ->where('tanggal_mulai <', $awal->addMonths($jumlahBulan)->toDateTimeString())
            ->groupBy('awal')
            ->get()
            ->getResultArray();

        foreach ($semua as $baris) {
            $ada[$baris['awal']] = $baris;
        }

        for ($i = 0; $i < $jumlahBulan; $i++) {
            $kunci   = $awal->addMonths($i)->toDateString();
            $hasil[] = ['awal' => $kunci, 'kegiatan' => (int) ($ada[$kunci]['kegiatan'] ?? 0), 'hadir' => (int) ($ada[$kunci]['hadir'] ?? 0)];
        }

        return $hasil;
    }

    public function ringkasanKategori(): array
    {
        return $this->builder()
            ->select('kategori.nama AS kategori')
            ->selectCount('kegiatan.id', 'total')
            ->join('kategori', 'kategori.id = kegiatan.kategori_id')
            ->where('kegiatan.status', 'terbit')
            ->groupBy('kategori.id')
            ->orderBy('total', 'DESC')
            ->orderBy('kategori.nama')
            ->get()
            ->getResultArray();
    }

    /**
     * Mengunci baris kegiatan sampai transaksi selesai, supaya kuota tidak berubah di tengah proses.
     */
    public function kunci(int $id): ?array
    {
        return $this->db->query('SELECT * FROM kegiatan WHERE id = ? FOR UPDATE', [$id])->getRowArray();
    }

    protected function isiStatusTurunan(array $hasil): array
    {
        if ($hasil['singleton'] && isset($hasil['data']['terisi'])) {
            $hasil['data']['status_turunan'] = self::statusTurunan($hasil['data']);
        } elseif (! $hasil['singleton']) {
            foreach ($hasil['data'] as &$item) {
                if (isset($item['terisi'])) {
                    $item['status_turunan'] = self::statusTurunan($item);
                }
            }
        }

        return $hasil;
    }
}

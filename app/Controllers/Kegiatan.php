<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PengolahGambar;
use App\Models\DokumentasiModel;
use App\Models\KategoriModel;
use App\Models\KegiatanModel;
use App\Models\NarasumberModel;
use App\Models\PendaftaranModel;
use App\Models\SertifikatModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\I18n\Time;

class Kegiatan extends BaseController
{
    private const FORMAT_TANGGAL = 'Y-m-d\TH:i';

    private KegiatanModel $kegiatan;

    public function __construct()
    {
        $this->kegiatan = model(KegiatanModel::class);
    }

    public function index()
    {
        $staf   = adalah_staf();
        $status = ['segera' => 'Segera dibuka', 'dibuka' => 'Dibuka', 'penuh' => 'Penuh', 'ditutup' => 'Ditutup', 'selesai' => 'Selesai'];
        $status = match (true) {
            boleh_kelola() => ['' => 'Semua', 'draft' => 'Draft'] + $status,
            $staf          => ['' => 'Semua'] + $status,
            default        => ['berjalan' => 'Belum selesai'] + $status,
        };
        $saring = [
            'cari'     => $this->ambil('cari'),
            'kategori' => $this->ambil('kategori'),
            'status'   => $this->ambil('status'),
            'urut'     => $this->ambil('urut') ?: ($staf ? 'terbaru' : 'terdekat'),
            'umum'     => $this->ambil('umum') === '1' ? '1' : '',
        ];

        // Kegiatan selesai disembunyikan dari halaman publik kecuali diminta (FR-P16).
        if (! isset($status[$saring['status']])) {
            $saring['status'] = array_key_first($status);
        }

        $this->kegiatan->lengkap(boleh_kelola())->saring($saring);
        $saring['favorit'] = adalah_peserta() && $this->ambil('favorit') === '1';

        if (adalah_peserta()) {
            $this->kegiatan->denganFavorit(auth()->id(), $saring['favorit']);
        }

        // Kegiatan terdekat hanya tampil besar di halaman pertama tanpa saringan.
        $polos = ! $staf && (int) $this->ambil('page') < 2
            && $saring === ['cari' => '', 'kategori' => '', 'status' => 'berjalan', 'urut' => 'terdekat', 'umum' => '', 'favorit' => false];

        return view($staf ? 'kegiatan/kelola' : 'kegiatan/index', [
            'kegiatan'      => $this->kegiatan->paginate($staf ? 20 : 6),
            'utama'         => $polos ? $this->kegiatan->berikutnya() : null,
            'pager'         => $this->kegiatan->pager,
            'saring'        => $saring,
            'pilihanStatus' => $status,
            'kategori'      => model(KategoriModel::class)->orderBy('nama')->findAll(),
        ]);
    }

    public function detail(int $id)
    {
        $siswa = adalah_peserta();

        if ($siswa) {
            $this->kegiatan->denganFavorit(auth()->id());
        }

        $item  = $this->pastikanAda($id);
        $ikut  = $siswa ? model(PendaftaranModel::class)->cari(auth()->id(), $id) : null;
        $ikut  = ($ikut['status'] ?? '') === 'terdaftar' ? $ikut : null;

        return view('kegiatan/detail', [
            'item'       => $item,
            'narasumber' => model(NarasumberModel::class)->milik($id),
            'foto'       => model(DokumentasiModel::class)->milik($id),
            'ikut'       => $ikut,
            'sertifikat' => $ikut !== null && SertifikatModel::tersedia($item + ['status_daftar' => 'terdaftar', 'hadir' => $ikut['hadir']]),
        ]);
    }

    public function statistik()
    {
        return view('kegiatan/statistik', [
            // 5 bulan ke belakang, bulan ini, dan 2 bulan ke depan.
            'bulan'     => $this->kegiatan->perBulan(Time::today()->setDay(1)->subMonths(5), 8),
            'ringkasan' => $this->kegiatan->ringkasanKategori(),
        ]);
    }

    public function tambah()
    {
        return $this->form('Kegiatan baru', 'kegiatan/simpan');
    }

    public function simpan()
    {
        $data = $this->input();

        if ($galat = $this->periksa($data)) {
            return $this->ulangi($galat);
        }

        $id = $this->kegiatan->insert($this->siapSimpan($data));
        AuditLogger::catat('tambah kegiatan', 'kegiatan ' . $id);

        return redirect()->to(site_url('kegiatan'))->with('success', 'Kegiatan sudah ditambahkan.');
    }

    public function edit(int $id)
    {
        return $this->form('Ubah kegiatan', "kegiatan/{$id}/update", $this->pastikanAda($id));
    }

    public function perbarui(int $id)
    {
        $this->pastikanAda($id);
        $data = $this->input();

        if ($galat = $this->periksa($data)) {
            return $this->ulangi($galat);
        }

        if ($galat = $this->kegiatan->ubah($id, $this->siapSimpan($data))) {
            return $this->ulangi([$galat]);
        }

        AuditLogger::catat('ubah kegiatan', 'kegiatan ' . $id);

        return redirect()->to(site_url('kegiatan'))->with('success', 'Perubahan kegiatan sudah disimpan.');
    }

    /**
     * Catatan acara diisi dari halaman detail (FR-P25).
     */
    public function catatan(int $id)
    {
        $this->pastikanAda($id);
        $data = ['catatan_acara' => trim((string) $this->request->getPost('catatan_acara'))];

        if (! $this->validateData($data, ['catatan_acara' => 'max_length[10000]'], ['catatan_acara' => ['max_length' => 'Catatan acara maksimal 10.000 karakter.']])) {
            return redirect()->to(site_url('kegiatan/' . $id))->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kegiatan->update($id, $data);
        AuditLogger::catat('ubah catatan acara', 'kegiatan ' . $id);

        return redirect()->to(site_url('kegiatan/' . $id))->with('success', 'Catatan acara sudah disimpan.');
    }

    public function hapus(int $id)
    {
        $item       = $this->pastikanAda($id);
        $narasumber = model(NarasumberModel::class)->milik($id);
        $foto       = model(DokumentasiModel::class)->milik($id);

        if (! $this->kegiatan->hapusJikaKosong($id)) {
            return redirect()->to(site_url('kegiatan'))
                ->with('error', 'Kegiatan ini sudah punya pendaftar, jadi tidak bisa dihapus. Ubah statusnya menjadi draft untuk menyembunyikannya.');
        }

        PengolahGambar::poster()->hapus([$item['poster_kartu'], $item['poster_flyer']]);
        PengolahGambar::narasumber()->hapus(array_column($narasumber, 'foto'));
        PengolahGambar::dokumentasi()->hapus([...array_column($foto, 'berkas'), ...array_column($foto, 'thumbnail')]);
        AuditLogger::catat('hapus kegiatan', 'kegiatan ' . $id);

        return redirect()->to(site_url('kegiatan'))->with('success', 'Kegiatan sudah dihapus.');
    }

    private function ambil(string $kunci): string
    {
        $nilai = $this->request->getGet($kunci);

        return is_string($nilai) ? trim($nilai) : '';
    }

    private function pastikanAda(int $id): array
    {
        return $this->kegiatan->lengkap(boleh_kelola())->find($id)
            ?? throw PageNotFoundException::forPageNotFound('Kegiatan tidak ditemukan.');
    }

    private function form(string $judul, string $tujuan, array $item = [])
    {
        return view('kegiatan/form', [
            'judulHalaman' => $judul,
            'action'       => site_url($tujuan),
            'item'         => $item,
            'kategori'     => model(KategoriModel::class)->orderBy('nama')->findAll(),
        ]);
    }

    private function input(): array
    {
        $data = [];

        foreach (['judul', 'kategori_id', 'kuota', 'deskripsi', 'lokasi', 'tanggal_mulai', 'tanggal_selesai', 'buka_daftar', 'batas_daftar', 'status', 'untuk_umum', 'bersertifikat'] as $kolom) {
            $nilai        = $this->request->getPost($kolom);
            $data[$kolom] = is_string($nilai) ? trim($nilai) : '';
        }

        return $data;
    }

    /**
     * @return array Daftar pesan galat, kosong jika semua isian sah.
     */
    private function periksa(array $data): array
    {
        $tanggal = 'required|valid_date[' . self::FORMAT_TANGGAL . ']';
        $aturan  = [
            'judul'           => 'required|min_length[5]|max_length[150]',
            'kategori_id'     => 'required|is_natural_no_zero|is_not_unique[kategori.id]',
            'kuota'           => 'required|is_natural|less_than_equal_to[1000]',
            'deskripsi'       => 'max_length[5000]',
            'lokasi'          => 'max_length[150]',
            'tanggal_mulai'   => $tanggal,
            'tanggal_selesai' => $tanggal,
            'buka_daftar'     => str_replace('required', 'permit_empty', $tanggal),
            'batas_daftar'    => $tanggal,
            'status'          => 'in_list[draft,terbit]',
            'untuk_umum'      => 'required|in_list[0,1]',
            'bersertifikat'   => 'permit_empty|in_list[0,1]',
        ];
        $isiTanggal = static fn (string $nama): array => array_fill_keys(['required', 'valid_date'], "Isi {$nama} dengan tanggal dan jam.");
        $pesan      = [
            'judul' => [
                'required'   => 'Isi judul kegiatan.',
                'min_length' => 'Judul minimal 5 karakter.',
                'max_length' => 'Judul maksimal 150 karakter.',
            ],
            'kategori_id' => array_fill_keys(['required', 'is_natural_no_zero', 'is_not_unique'], 'Pilih kategori dari daftar.'),
            'kuota'       => array_fill_keys(['required', 'is_natural', 'less_than_equal_to'], 'Isi kuota dengan angka 0 sampai 1000.'),
            'deskripsi'       => ['max_length' => 'Deskripsi maksimal 5000 karakter.'],
            'lokasi'          => ['max_length' => 'Lokasi maksimal 150 karakter.'],
            'tanggal_mulai'   => $isiTanggal('acara mulai'),
            'tanggal_selesai' => $isiTanggal('acara selesai'),
            'buka_daftar'     => $isiTanggal('pendaftaran dibuka'),
            'batas_daftar'    => $isiTanggal('pendaftaran ditutup'),
            'untuk_umum'      => array_fill_keys(['required', 'in_list'], 'Pilih siapa yang boleh mendaftar.'),
            'bersertifikat'   => ['in_list' => 'Pilih ada atau tidak ada sertifikat.'],
            'status'          => ['in_list' => 'Pilih status draft atau terbit.'],
        ];

        if (! $this->validateData($data, $aturan, $pesan)) {
            return $this->validator->getErrors();
        }

        return array_filter([KegiatanModel::galatTanggal($data)]);
    }

    private function siapSimpan(array $data): array
    {
        foreach (['tanggal_mulai', 'tanggal_selesai', 'buka_daftar', 'batas_daftar'] as $kolom) {
            $data[$kolom] = $data[$kolom] === '' ? null : str_replace('T', ' ', $data[$kolom]) . ':00';
        }

        $data['untuk_umum']    = (int) $data['untuk_umum'];
        $data['bersertifikat'] = (int) $data['bersertifikat'];

        return $data;
    }

    private function ulangi(array $galat)
    {
        return redirect()->back()->withInput()->with('errors', $galat);
    }
}

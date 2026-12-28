<?php // Pengajuan yang menunggu keputusan admin. $user dan $ajuan dari Mahasiswa::riwayat(). ?>
<?php
$prodi = App\Models\UserModel::PRODI;
$baris = ['Nama' => [$user->nama, $ajuan['nama']]];

if ($ajuan['nim'] !== null) {
    $baris += ['NIM' => [$user->nim, $ajuan['nim']], 'Prodi' => [$prodi[$user->prodi] ?? null, $prodi[$ajuan['prodi']]]];
}
?>
<section class="jarak-atas-besar" aria-labelledby="judul-pengajuan">
    <h2 id="judul-pengajuan">Minta ubah data</h2>
    <p>Dikirim <?= tanggal($ajuan['created_at'], 'd MMMM yyyy, HH.mm') ?>. Alasan: <?= esc($ajuan['alasan']) ?></p>
    <div class="tabel-bungkus"><table>
        <caption>Data sekarang dan yang diminta</caption>
        <thead><tr><th scope="col">Data</th><th scope="col">Sekarang</th><th scope="col">Diminta</th></tr></thead>
        <tbody>
            <?php foreach ($baris as $label => [$lama, $baru]): ?>
                <tr>
                    <th scope="row"><?= $label ?></th>
                    <td data-label="Sekarang" class="patah"><?= esc($lama ?? '-') ?></td>
                    <td data-label="Diminta" class="patah"><?= $lama === $baru ? 'Tidak berubah' : '<strong>' . esc($baru) . '</strong>' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
    <form class="jarak-atas" method="post" action="<?= site_url('pengajuan-data/' . (int) $ajuan['id'] . '/setujui') ?>">
        <?= csrf_field() ?>
        <button class="btn" type="submit"><?= ikon('centang') ?>Setujui</button>
    </form>
    <form class="wadah-form jarak-atas" data-validasi method="post" action="<?= site_url('pengajuan-data/' . (int) $ajuan['id'] . '/tolak') ?>">
        <?= csrf_field() ?>
        <div class="field">
            <label for="catatan">Alasan kalau ditolak</label>
            <span class="petunjuk" id="h-catatan">Akan dibaca peserta.</span>
            <input id="catatan" name="catatan" maxlength="200" required data-error="e-catatan" aria-describedby="h-catatan">
            <span id="e-catatan" class="galat">Isi alasan penolakan.</span>
        </div>
        <button class="btn btn-bahaya" type="submit">Tolak</button>
    </form>
</section>

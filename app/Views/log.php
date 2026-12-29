<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Log aktivitas<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<h1>Log aktivitas</h1>
<form class="filter filter-lengkap" role="search" aria-label="Saring log" action="<?= site_url('log') ?>">
    <div class="field">
        <label for="pengguna">Pengguna</label>
        <input id="pengguna" name="pengguna" type="search" placeholder="Nama atau email" value="<?= esc($saring['pengguna'], 'attr') ?>">
    </div>
    <div class="field">
        <label for="aksi">Aksi</label>
        <select id="aksi" name="aksi">
            <option value="">Semua aksi</option>
            <?php foreach ($daftarAksi as $aksi): ?>
                <option value="<?= esc($aksi, 'attr') ?>"<?= $aksi === $saring['aksi'] ? ' selected' : '' ?>><?= esc(ucfirst($aksi)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="tanggal">Tanggal</label>
        <input id="tanggal" name="tanggal" type="date" value="<?= esc($saring['tanggal'], 'attr') ?>">
    </div>
    <button class="btn btn-tenang" type="submit">Terapkan</button>
</form>

<?php if ($log === []): ?>
    <div class="kosong"><h2>Tidak ada catatan</h2><p>Coba saringan lain.</p></div>
<?php else: ?>
    <div class="tabel-bungkus"><table>
        <caption>Catatan terbaru lebih dulu</caption>
        <thead><tr>
            <th scope="col">Waktu</th>
            <th scope="col">Pengguna</th>
            <th scope="col">Aksi</th>
            <th scope="col">Target</th>
            <th scope="col">Alamat IP</th>
        </tr></thead>
        <tbody>
            <?php foreach ($log as $baris): ?>
                <tr>
                    <th scope="row" class="sebaris"><?= tanggal($baris['waktu'], 'd MMM yyyy, HH.mm') ?></th>
                    <td data-label="Pengguna" class="patah"><?= esc($baris['nama'] ?? '-') ?><?php if (email_akun($baris['email'])): ?><br><span class="muted teks-kecil"><?= esc($baris['email']) ?></span><?php endif; ?></td>
                    <td data-label="Aksi"><?= esc(ucfirst($baris['aksi'])) ?></td>
                    <td data-label="Target"><?= esc($baris['target'] ?: '-') ?></td>
                    <td data-label="Alamat IP"><?= esc($baris['ip']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
    <?= $pager->links('default', 'portal') ?>
<?php endif; ?>
<?php $this->endSection() ?>

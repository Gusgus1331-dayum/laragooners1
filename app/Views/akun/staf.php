<?php $this->extend('layouts/staf') ?>
<?php $this->section('judul') ?>Akun staf<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<h1>Akun staf</h1>
<?= view('partials/pesan') ?>
<?= view('akun/_sandi') ?>
<div class="tabel-bungkus"><table>
    <caption>Superadmin, admin, dan pemantau</caption>
    <thead><tr>
        <th scope="col">Nama</th>
        <th scope="col">Email</th>
        <th scope="col">Role</th>
        <th scope="col">Status</th>
        <th scope="col">Aksi</th>
    </tr></thead>
    <tbody>
        <?php foreach ($akun as $orang): ?>
            <tr>
                <th scope="row"><?= esc($orang['nama']) ?></th>
                <td data-label="Email" class="patah"><?= esc($orang['email']) ?></td>
                <td data-label="Role"><?= esc(ucfirst($orang['role'])) ?></td>
                <td data-label="Status"><?= $orang['active'] ? 'Aktif' : 'Nonaktif' ?></td>
                <td data-label="Aksi"><?= view('akun/_aksi', ['url' => 'akun-staf', 'orang' => $orang, 'bolehReset' => $orang['role'] !== 'superadmin']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?= view('akun/_dialog') ?>

<h2 class="jarak-atas-besar">Buat akun staf</h2>
<form class="wadah-form" data-validasi method="post" action="<?= site_url('akun-staf') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="nama">Nama lengkap</label>
        <input id="nama" name="nama" autocomplete="off" maxlength="100" required data-error="e-nama" value="<?= esc(old('nama', '', false), 'attr') ?>">
        <span id="e-nama" class="galat">Isi nama lengkap.</span>
    </div>
    <div class="kolom-2">
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="off" spellcheck="false" maxlength="190" required data-error="e-email" value="<?= esc(old('email', '', false), 'attr') ?>">
            <span id="e-email" class="galat">Isi email dengan format nama@contoh.com.</span>
        </div>
        <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="admin">Admin</option>
                <option value="pemantau"<?= old('role') === 'pemantau' ? ' selected' : '' ?>>Pemantau</option>
            </select>
        </div>
    </div>
    <button class="btn" type="submit"><?= ikon('tambah') ?>Buat akun</button>
</form>
<?php $this->endSection() ?>

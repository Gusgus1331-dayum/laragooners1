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
                <th scope="row"><span class="orang"><?= foto_profil($orang['id'], $orang['nama'], $orang['foto']) ?><?= esc($orang['nama']) ?></span></th>
                <td data-label="Email" class="patah"><?= esc($orang['email']) ?></td>
                <td data-label="Role"><?= esc(ucfirst($orang['role'])) ?></td>
                <td data-label="Status"><?= $orang['active'] ? 'Aktif' : 'Nonaktif' ?></td>
                <td data-label="Aksi"><?= view('akun/_aksi', ['url' => 'akun-staf', 'orang' => $orang, 'bolehReset' => $orang['role'] !== 'superadmin']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?= view('akun/_dialog') ?>

<?php $isian = session('isian') ?? []; ?>
<h2 class="jarak-atas-besar">Buat akun staf</h2>
<form class="wadah-form" data-validasi method="post" action="<?= site_url('akun-staf') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="nama">Nama lengkap</label>
        <input id="nama" name="nama" autocomplete="off" maxlength="100" required data-error="e-nama" value="<?= esc($isian['nama'] ?? '', 'attr') ?>">
        <span id="e-nama" class="galat">Isi nama lengkap.</span>
    </div>
    <div class="kolom-2">
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="off" spellcheck="false" maxlength="190" required data-error="e-email" value="<?= esc($isian['email'] ?? '', 'attr') ?>">
            <span id="e-email" class="galat">Isi email dengan format nama@contoh.com.</span>
        </div>
        <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="admin">Admin</option>
                <option value="pemantau"<?= ($isian['role'] ?? '') === 'pemantau' ? ' selected' : '' ?>>Pemantau</option>
            </select>
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <span class="petunjuk" id="h-password">Minimal 8 karakter, berisi huruf dan angka.</span>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8"
                pattern="(?=.*[A-Za-z])(?=.*[0-9]).*" required data-error="e-password" aria-describedby="h-password">
            <span id="e-password" class="galat">Kata sandi minimal 8 karakter, berisi huruf dan angka.</span>
        </div>
        <div class="field">
            <label for="konfirmasi">Ulangi kata sandi</label>
            <span class="petunjuk" id="h-konfirmasi">Staf wajib menggantinya saat pertama masuk.</span>
            <input id="konfirmasi" name="konfirmasi" type="password" autocomplete="new-password" required data-error="e-konfirmasi" aria-describedby="h-konfirmasi">
            <span id="e-konfirmasi" class="galat">Ulangi kata sandi yang sama.</span>
        </div>
    </div>
    <button class="btn" type="submit"><?= ikon('tambah') ?>Buat akun</button>
</form>
<?php $this->endSection() ?>

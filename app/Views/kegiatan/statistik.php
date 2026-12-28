<?php $this->extend(layout_portal()) ?>
<?php $this->section('judul') ?>Statistik<?php $this->endSection() ?>

<?php $this->section('konten') ?>
<h1>Statistik kegiatan</h1>
<div class="tabel-bungkus"><table>
    <caption>Jumlah kegiatan per kategori</caption>
    <thead><tr><th scope="col">Kategori</th><th scope="col" class="angka">Jumlah kegiatan</th></tr></thead>
    <tbody>
        <?php foreach ($ringkasan as $item): ?>
            <tr>
                <th scope="row"><?= esc($item['kategori']) ?></th>
                <td class="angka" data-label="Jumlah kegiatan"><?= (int) $item['total'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php $this->endSection() ?>

<?= view('partials/header', ['judulHalaman' => 'Statistik Kategori']) ?>

<h2>Statistik Kegiatan per Kategori</h2>
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Kategori</th>
            <th>Jumlah Kegiatan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($ringkasan as $item): ?>
            <tr>
                <td><?= esc($item['kategori']) ?></td>
                <td><?= esc($item['total']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><a href="<?= site_url('kegiatan') ?>">Kembali ke Daftar</a></p>

<?= view('partials/footer') ?>
<div class="tabel-bungkus"><table>
    <caption><?= $keterangan ?></caption>
    <thead><tr>
        <th scope="col">Kegiatan</th>
        <th scope="col">Mulai</th>
        <th scope="col">Pendaftaran</th>
        <th scope="col">Aksi</th>
    </tr></thead>
    <tbody>
        <?php foreach ($daftar as $item): ?>
            <?php $url = site_url('kegiatan/' . (int) $item['id']); $draft = $item['status_turunan'] === 'draft'; ?>
            <tr>
                <th scope="row"><?= esc($item['judul']) ?></th>
                <td data-label="Mulai"><?= tanggal($item['tanggal_mulai'], 'd MMM yyyy, HH.mm') ?></td>
                <td data-label="Pendaftaran"><?= lencana_daftar($item['status_daftar'], $item['hadir']) ?></td>
                <td data-label="Aksi"><div class="aksi-sel">
                    <?php if ($draft): ?>
                        <span class="muted">Sedang disembunyikan panitia</span>
                    <?php else: ?>
                        <a class="btn btn-tenang btn-kecil" href="<?= $url ?>" aria-label="Lihat <?= esc($item['judul'], 'attr') ?>">Lihat</a>
                    <?php endif; ?>
                    <?php if ($item['status_daftar'] === 'terdaftar' && App\Models\PendaftaranModel::bisaBatal($item)): ?>
                        <button type="button" class="btn btn-tenang btn-kecil" data-dialog="batal" data-nama="<?= esc($item['judul'], 'attr') ?>"
                            data-aksi="<?= $url ?>/batal" aria-label="Batalkan <?= esc($item['judul'], 'attr') ?>">Batalkan</button>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table></div>

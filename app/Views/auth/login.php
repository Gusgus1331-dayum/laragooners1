<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card p-4">
            <h4 class="text-center mb-4">Login Portal</h4>

            <?php if (session('error')): ?>
                <div class="alert alert-danger py-2 small"><?= esc(session('error')) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('login') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control form-control-sm" value="<?= esc(old('email')) ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control form-control-sm" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-sm">Masuk</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
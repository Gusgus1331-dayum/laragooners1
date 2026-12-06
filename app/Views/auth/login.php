<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Login Portal Kegiatan</title>
</head>

<body>
    <h1>Login Portal Kegiatan Kampus</h1>

    <?php if (session('error')): ?>
        <p role="alert" style="color:red">
            <?= esc(session('error')) ?>
        </p>
    <?php endif; ?>

    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>
        <label>Email
            <input type="email" name="email" value="<?= esc(old('email')) ?>" required>
        </label><br>
        <label>Password
            <input type="password" name="password" required>
        </label><br>
        <button type="submit">Masuk</button>
    </form>
    <a href="<?= site_url('kegiatan') ?>">Lihat kegiatan publik</a>
</body>

</html>
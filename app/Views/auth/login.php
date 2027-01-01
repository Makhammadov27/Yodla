<section class="narrow">
    <h1>Kirish</h1>
    <form method="post" action="<?= url('/login') ?>" class="form" data-validate>
        <?= csrf_field() ?>
        <?php if ($error): ?><p class="alert alert-error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required maxlength="150">
        </div>
        <div class="field">
            <label for="password">Parol</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required maxlength="72">
        </div>
        <button class="btn btn-primary">Kirish</button>
    </form>
    <p class="muted">Hisobingiz yo‘qmi? <a href="<?= url('/register') ?>">Hisob yarating</a>.</p>
</section>

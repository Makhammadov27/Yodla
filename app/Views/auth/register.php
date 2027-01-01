<section class="narrow">
    <h1>Hisob yaratish</h1>
    <form method="post" action="<?= url('/register') ?>" class="form" data-validate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="name">Ism va familiya</label>
            <input type="text"<?= field_attrs($errors, 'name') ?> value="<?= e($old['name'] ?? '') ?>" autocomplete="name" required minlength="2" maxlength="100">
            <?= field_error($errors, 'name') ?>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email"<?= field_attrs($errors, 'email') ?> value="<?= e($old['email'] ?? '') ?>" autocomplete="email" required maxlength="150">
            <?= field_error($errors, 'email') ?>
        </div>
        <div class="field">
            <label for="password">Parol</label>
            <input type="password"<?= field_attrs($errors, 'password') ?> autocomplete="new-password" required minlength="8" maxlength="72" data-password>
            <p class="hint">Kamida 8 belgi, ichida harf va raqam bo‘lsin.</p>
            <?= field_error($errors, 'password') ?>
        </div>
        <div class="field">
            <label for="password_confirm">Parolni takrorlang</label>
            <input type="password"<?= field_attrs($errors, 'password_confirm') ?> autocomplete="new-password" required maxlength="72" data-match="password">
            <?= field_error($errors, 'password_confirm') ?>
        </div>
        <button class="btn btn-primary">Hisob yaratish</button>
    </form>
    <p class="muted">Hisobingiz bormi? <a href="<?= url('/login') ?>">Kiring</a>.</p>
</section>

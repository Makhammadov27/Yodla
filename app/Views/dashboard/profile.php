<section class="narrow">
    <h1>Profil sozlamalari</h1>
    <form method="post" action="<?= url('/profile') ?>" class="form" data-validate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="name">Ism va familiya</label>
            <input type="text"<?= field_attrs($errors, 'name') ?> value="<?= e($old['name']) ?>" required minlength="2" maxlength="100" autocomplete="name">
            <?= field_error($errors, 'name') ?>
        </div>
        <div class="field">
            <label for="daily_goal">Kunlik maqsad, javoblar soni</label>
            <input type="number"<?= field_attrs($errors, 'daily_goal') ?> value="<?= e($old['daily_goal']) ?>" required min="5" max="100">
            <?= field_error($errors, 'daily_goal') ?>
        </div>
        <fieldset>
            <legend>Parolni almashtirish</legend>
            <p class="hint">Parolni o‘zgartirmasangiz, bu ikki maydonni bo‘sh qoldiring.</p>
            <div class="field">
                <label for="current_password">Joriy parol</label>
                <input type="password"<?= field_attrs($errors, 'current_password') ?> autocomplete="current-password" maxlength="72">
                <?= field_error($errors, 'current_password') ?>
            </div>
            <div class="field">
                <label for="password">Yangi parol</label>
                <input type="password"<?= field_attrs($errors, 'password') ?> autocomplete="new-password" minlength="8" maxlength="72" data-password>
                <?= field_error($errors, 'password') ?>
            </div>
        </fieldset>
        <button class="btn btn-primary">Saqlash</button>
    </form>
</section>

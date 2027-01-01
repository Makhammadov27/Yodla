<section class="narrow">
    <h1>Aloqa</h1>
    <p class="lead">Savol, taklif yoki so‘zdagi xato haqida yozing. Xabaringizni administrator ko‘radi.</p>
    <form method="post" action="<?= url('/contact') ?>" class="form" data-validate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="name">Ism</label>
            <input type="text"<?= field_attrs($errors, 'name') ?> value="<?= e($old['name']) ?>" autocomplete="name" required minlength="2" maxlength="100">
            <?= field_error($errors, 'name') ?>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email"<?= field_attrs($errors, 'email') ?> value="<?= e($old['email']) ?>" autocomplete="email" required maxlength="150">
            <?= field_error($errors, 'email') ?>
        </div>
        <div class="field">
            <label for="body">Xabar</label>
            <textarea<?= field_attrs($errors, 'body') ?> rows="6" required minlength="10" maxlength="3000"><?= e($old['body']) ?></textarea>
            <?= field_error($errors, 'body') ?>
        </div>
        <button class="btn btn-primary">Xabarni yuborish</button>
    </form>
</section>

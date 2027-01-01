<?php $type = $types[$file['kind']]; ?>
<section class="narrow">
    <h1>Faylni almashtirish</h1>
    <p class="muted">Hozirgi fayl: <?= e($file['original_name']) ?>, <?= fmt_size((int) $file['size']) ?></p>
    <form method="post" action="<?= url('/media/' . $file['id'] . '/update') ?>" enctype="multipart/form-data" class="form" data-validate>
        <?= csrf_field() ?>
        <?php if ($error): ?><p class="alert alert-error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <div class="field">
            <label for="title">Nomi yoki tavsifi</label>
            <input type="text" id="title" name="title" value="<?= e($file['title']) ?>" required minlength="3" maxlength="150">
        </div>
        <div class="field">
            <label for="file">Yangi fayl <span class="muted">(ixtiyoriy)</span></label>
            <input type="file" id="file" name="file" accept=".<?= implode(',.', $type['ext']) ?>" data-file>
            <p class="hint"><?= e($type['label']) ?>, <?= fmt_size($type['max']) ?> gacha.</p>
        </div>
        <div class="actions">
            <button class="btn btn-primary">Saqlash</button>
            <a class="btn btn-quiet" href="<?= url('/decks/' . $file['deck_id']) ?>#files">Bekor qilish</a>
        </div>
    </form>
</section>

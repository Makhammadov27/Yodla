<?php use App\Models\Deck; ?>
<section class="narrow">
    <h1><?= $existing ? 'To‘plamni tahrirlash' : 'Yangi to‘plam' ?></h1>
    <form method="post" action="<?= url($existing ? '/decks/' . $existing['id'] . '/update' : '/decks') ?>" class="form" data-validate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="title">Nomi</label>
            <input type="text"<?= field_attrs($errors, 'title') ?> value="<?= e($deck['title'] ?? '') ?>" required minlength="3" maxlength="120">
            <?= field_error($errors, 'title') ?>
        </div>
        <div class="field-row">
            <div class="field">
                <label for="language">Til</label>
                <select<?= field_attrs($errors, 'language') ?> required><?= options(Deck::LANGUAGES, $deck['language'] ?? '') ?></select>
                <?= field_error($errors, 'language') ?>
            </div>
            <div class="field">
                <label for="level">Daraja</label>
                <select<?= field_attrs($errors, 'level') ?> required><?= options(array_combine(Deck::LEVELS, Deck::LEVELS), $deck['level'] ?? '') ?></select>
                <?= field_error($errors, 'level') ?>
            </div>
        </div>
        <div class="field">
            <label for="description">Tavsif <span class="muted">(ixtiyoriy)</span></label>
            <textarea<?= field_attrs($errors, 'description') ?> rows="4" maxlength="1000"><?= e($deck['description'] ?? '') ?></textarea>
            <?= field_error($errors, 'description') ?>
        </div>
        <div class="field">
            <label for="cover">Rasm</label>
            <select<?= field_attrs($errors, 'cover') ?>><?= options(Deck::COVERS, $deck['cover'] ?? '', 'Tilga mos shahar') ?></select>
            <?= field_error($errors, 'cover') ?>
        </div>
        <?php if ($canPublish): ?>
            <div class="field">
                <label for="visibility">Kim ko‘radi</label>
                <select<?= field_attrs($errors, 'visibility') ?> required><?= options(['private' => 'Faqat men', 'public' => 'Hamma'], $deck['visibility'] ?? 'private') ?></select>
                <?= field_error($errors, 'visibility') ?>
            </div>
        <?php else: ?>
            <p class="hint">To‘plam shaxsiy bo‘ladi, uni faqat siz ko‘rasiz.</p>
        <?php endif; ?>
        <div class="actions">
            <button class="btn btn-primary"><?= $existing ? 'Saqlash' : 'To‘plam yaratish' ?></button>
            <a class="btn btn-quiet" href="<?= url($existing ? '/decks/' . $existing['id'] : '/decks') ?>">Bekor qilish</a>
        </div>
    </form>
</section>

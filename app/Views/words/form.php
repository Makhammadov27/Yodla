<?php use App\Models\Word; ?>
<section class="narrow">
    <h1><?= $existing ? 'So‘zni tahrirlash' : 'Yangi so‘z' ?></h1>
    <form method="post" action="<?= url($existing ? '/words/' . $existing['id'] . '/update' : '/words') ?>" class="form" data-validate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="deck_id">To‘plam</label>
            <select<?= field_attrs($errors, 'deck_id') ?> required><?= options(array_column($decks, 'title', 'id'), $word['deck_id'] ?? '', 'Tanlang') ?></select>
            <?= field_error($errors, 'deck_id') ?>
        </div>
        <div class="field">
            <label for="term">So‘z</label>
            <input type="text"<?= field_attrs($errors, 'term') ?> value="<?= e($word['term'] ?? '') ?>" required maxlength="120" autocomplete="off">
            <?= field_error($errors, 'term') ?>
        </div>
        <div class="field">
            <label for="translation">Tarjimasi</label>
            <input type="text"<?= field_attrs($errors, 'translation') ?> value="<?= e($word['translation'] ?? '') ?>" required maxlength="200" autocomplete="off">
            <?= field_error($errors, 'translation') ?>
        </div>
        <div class="field-row">
            <div class="field">
                <label for="transcription">Talaffuzi <span class="muted">(ixtiyoriy)</span></label>
                <input type="text"<?= field_attrs($errors, 'transcription') ?> value="<?= e($word['transcription'] ?? '') ?>" maxlength="120" autocomplete="off">
                <?= field_error($errors, 'transcription') ?>
            </div>
            <div class="field">
                <label for="part_of_speech">So‘z turkumi</label>
                <select<?= field_attrs($errors, 'part_of_speech') ?> required><?= options(Word::PARTS, $word['part_of_speech'] ?? 'noun') ?></select>
                <?= field_error($errors, 'part_of_speech') ?>
            </div>
        </div>
        <div class="field">
            <label for="example">Misol gap <span class="muted">(ixtiyoriy)</span></label>
            <textarea<?= field_attrs($errors, 'example') ?> rows="2" maxlength="500"><?= e($word['example'] ?? '') ?></textarea>
            <?= field_error($errors, 'example') ?>
        </div>
        <div class="field">
            <label for="example_translation">Misol tarjimasi <span class="muted">(ixtiyoriy)</span></label>
            <textarea<?= field_attrs($errors, 'example_translation') ?> rows="2" maxlength="500"><?= e($word['example_translation'] ?? '') ?></textarea>
            <?= field_error($errors, 'example_translation') ?>
        </div>
        <div class="actions">
            <button class="btn btn-primary"><?= $existing ? 'Saqlash' : 'So‘z qo‘shish' ?></button>
            <?php if (!$existing): ?><button class="btn" name="next" value="more">Qo‘shib, keyingisiga o‘tish</button><?php endif; ?>
        </div>
    </form>
</section>

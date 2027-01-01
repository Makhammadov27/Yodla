<?php

use App\Models\Deck;
use App\Models\Exercise;
use App\Models\Review;

$speech = Deck::SPEECH_CODES[$deck['language']] ?? 'en-US';
$activeWords = array_filter($words, fn ($w) => $w['archived_at'] === null);
?>
<div class="deck-banner"><?= cover($deck, '(max-width: 1180px) 95vw, 1120px', false) ?></div>

<header class="page-head">
    <div>
        <h1><?= e($deck['title']) ?></h1>
        <p class="muted">
            <?= e(Deck::LANGUAGES[$deck['language']]) ?>, <?= e($deck['level']) ?> daraja. Tuzuvchi: <?= e($deck['owner_name']) ?>.
            <?= $deck['visibility'] === 'private' ? 'Shaxsiy to‘plam.' : '' ?>
        </p>
        <?php if ($deck['description']): ?><p class="lead"><?= nl2br(e($deck['description'])) ?></p><?php endif; ?>
    </div>
    <?php if ($canEdit): ?>
        <div class="actions">
            <a class="btn" href="<?= url('/decks/' . $deck['id'] . '/edit') ?>"><?= icon('edit') ?>Tahrirlash</a>
            <?= csrf_button('/decks/' . $deck['id'] . '/delete', icon('trash') . 'O‘chirish', 'btn btn-danger', '“' . $deck['title'] . '” to‘plami va unga biriktirilgan fayllar o‘chirilsinmi?') ?>
        </div>
    <?php endif; ?>
</header>

<?php if ($activeWords): ?>
    <section class="panel start-panel" aria-label="Mashqni boshlash">
        <?php if ($progress): ?>
            <dl class="facts">
                <div><dt>O‘rganilayotgan</dt><dd><?= (int) $progress['started'] ?> / <?= (int) $progress['total'] ?></dd></div>
                <div><dt>Bugun takrorlanadi</dt><dd><?= (int) $progress['due'] ?></dd></div>
                <div><dt>Yodlangan</dt><dd><?= (int) $progress['mastered'] ?></dd></div>
            </dl>
            <form method="post" action="<?= url('/exercises') ?>" class="start-form">
                <?= csrf_field() ?>
                <input type="hidden" name="deck" value="<?= (int) $deck['id'] ?>">
                <label><span>Mashq turi</span><select name="mode"><?= options(Exercise::MODES, 'cards') ?></select></label>
                <label><span>So‘zlar</span><select name="size"><?= options(array_combine(Exercise::SIZES, Exercise::SIZES), 10) ?></select></label>
                <button class="btn btn-primary">Mashqni boshlash</button>
            </form>
        <?php else: ?>
            <p>Bu so‘zlarni mashq qilish va takrorlash rejasini tuzish uchun hisob kerak.</p>
            <a class="btn btn-primary" href="<?= url('/register') ?>">Hisob yaratish</a>
        <?php endif; ?>
    </section>
<?php endif; ?>

<section class="block" aria-labelledby="words-title">
    <div class="block-head">
        <h2 id="words-title">So‘zlar</h2>
        <div class="actions">
            <?php if ($activeWords): ?>
                <a class="btn btn-quiet" href="<?= url('/words/export', ['deck' => $deck['id']]) ?>"><?= icon('download') ?>CSV</a>
            <?php endif; ?>
            <?php if ($canEdit): ?>
                <a class="btn" href="<?= url('/words/create', ['deck' => $deck['id']]) ?>"><?= icon('plus') ?>So‘z qo‘shish</a>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($words): ?>
        <ul class="word-list">
            <?php foreach ($words as $word): ?>
                <li<?= $word['archived_at'] ? ' class="is-archived"' : '' ?>>
                    <button type="button" class="speak" data-speak="<?= e($word['term']) ?>" data-lang="<?= e($speech) ?>" aria-label="Tinglash: <?= e($word['term']) ?>" hidden><?= icon('sound') ?></button>
                    <a href="<?= url('/words/' . $word['id']) ?>"><strong lang="<?= e($deck['language']) ?>"><?= e($word['term']) ?></strong>
                        <?php if ($word['transcription']): ?><span class="muted"><?= e($word['transcription']) ?></span><?php endif; ?></a>
                    <span><?= e($word['translation']) ?></span>
                    <span class="word-state">
                        <?php if ($word['archived_at']): ?>Arxivda
                        <?php elseif ($word['stage']): ?><span class="stage stage-<?= e($word['stage']) ?>"><?= e(Review::STAGES[$word['stage']]) ?></span>
                        <?php endif; ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="empty">To‘plamda hali so‘z yo‘q.<?= $canEdit ? ' Birinchisini qo‘shing.' : '' ?></p>
    <?php endif; ?>
</section>

<section class="block" id="files" aria-labelledby="files-title">
    <h2 id="files-title">Qo‘shimcha fayllar</h2>
    <?php if ($media): ?>
        <div class="files">
            <?php foreach ($media as $file): ?>
                <?php App\Core\View::partial('file', ['file' => $file, 'canEdit' => $canEdit]); ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="empty">Bu to‘plamga fayl biriktirilmagan.</p>
    <?php endif; ?>

    <?php if ($canEdit): ?>
        <form method="post" action="<?= url('/decks/' . $deck['id'] . '/media') ?>" enctype="multipart/form-data" class="form upload" data-validate>
            <?= csrf_field() ?>
            <h3>Fayl biriktirish</h3>
            <div class="field">
                <label for="title">Nomi yoki tavsifi</label>
                <input type="text" id="title" name="title" required minlength="3" maxlength="150">
            </div>
            <div class="field">
                <label for="file">Fayl</label>
                <input type="file" id="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf,.mp4" data-file>
                <p class="hint">Rasm (JPG, PNG, WEBP) 2 MB gacha, PDF 5 MB gacha, video (MP4) 20 MB gacha.</p>
            </div>
            <button class="btn">Yuklash</button>
        </form>
    <?php endif; ?>
</section>

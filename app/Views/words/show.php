<?php

use App\Models\Deck;
use App\Models\Review;
use App\Models\Word;
?>
<article class="word-page">
    <p><a href="<?= url('/decks/' . $word['deck_id']) ?>"><?= e($word['deck_title']) ?></a></p>
    <header>
        <h1 lang="<?= e($word['language']) ?>"><?= e($word['term']) ?></h1>
        <button type="button" class="speak speak-large" data-speak="<?= e($word['term']) ?>" data-lang="<?= e(Deck::SPEECH_CODES[$word['language']] ?? 'en-US') ?>" aria-label="Talaffuzini tinglash" hidden><?= icon('sound') ?></button>
    </header>
    <p class="muted"><?= $word['transcription'] ? e($word['transcription']) . ', ' : '' ?><?= e(mb_strtolower(Word::PARTS[$word['part_of_speech']])) ?></p>
    <p class="translation"><?= e($word['translation']) ?></p>
    <?php if ($word['example']): ?>
        <blockquote>
            <p lang="<?= e($word['language']) ?>"><?= e($word['example']) ?></p>
            <?php if ($word['example_translation']): ?><p class="muted"><?= e($word['example_translation']) ?></p><?php endif; ?>
        </blockquote>
    <?php endif; ?>

    <?php if ($word['archived_at']): ?>
        <p class="alert alert-info">Bu so‘z arxivda: ro‘yxat va mashqlarda chiqmaydi, lekin tarixi saqlanadi.</p>
    <?php endif; ?>

    <?php if ($review): ?>
        <section class="panel" aria-labelledby="progress-title">
            <h2 id="progress-title">Sizdagi holati</h2>
            <dl class="facts">
                <div><dt>Bosqich</dt><dd><?= e(Review::STAGES[$review['stage']]) ?></dd></div>
                <div><dt>Keyingi takrorlash</dt><dd><?= e(fmt_day($review['due_date'])) ?></dd></div>
                <div><dt>Oraliq</dt><dd><?= (int) $review['interval_days'] ?> kun</dd></div>
                <div><dt>Koeffitsiyent</dt><dd><?= e(str_replace('.', ',', $review['ease_factor'])) ?></dd></div>
                <div><dt>Unutilgan</dt><dd><?= (int) $review['lapses'] ?> marta</dd></div>
            </dl>
            <?= csrf_button('/words/' . $word['id'] . '/reset', 'Boshidan o‘rganish', 'btn', 'Bu so‘z bo‘yicha natijangiz nolga tushirilsinmi?') ?>
        </section>
    <?php endif; ?>

    <?php if ($canEdit): ?>
        <div class="actions">
            <a class="btn" href="<?= url('/words/' . $word['id'] . '/edit') ?>"><?= icon('edit') ?>Tahrirlash</a>
            <?php if ($word['archived_at']): ?>
                <?= csrf_button('/words/' . $word['id'] . '/restore', 'Arxivdan qaytarish', 'btn') ?>
            <?php else: ?>
                <?= csrf_button('/words/' . $word['id'] . '/delete', icon('trash') . 'O‘chirish', 'btn btn-danger', '“' . $word['term'] . '” so‘zi o‘chirilsinmi? Mashq tarixi bor bo‘lsa, so‘z arxivga olinadi.') ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</article>

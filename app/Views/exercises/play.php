<?php

use App\Models\Deck;
use App\Models\Review;

$speech = Deck::SPEECH_CODES[$item['language']] ?? 'en-US';
$action = url('/exercises/' . $exercise['id'] . '/answer');
$total = (int) $exercise['total_items'];
$typing = $exercise['mode'] === 'typing';
?>
<section class="play" data-play>
    <h1 class="sr-only">Mashq: <?= e($exercise['deck_title'] ?? 'takrorlash') ?></h1>
    <div class="play-top">
        <progress max="<?= $total ?>" value="<?= (int) $exercise['answered_items'] ?>" aria-label="Bajarilgan savollar"></progress>
        <span><?= (int) $item['position'] ?> / <?= $total ?></span>
        <?= csrf_button('/exercises/' . $exercise['id'] . '/abandon', 'To‘xtatish', 'btn btn-quiet', 'Mashq to‘xtatilsinmi? Berilgan javoblar saqlanib qoladi.') ?>
    </div>

    <div class="card">
        <div class="card-photo"><?= cover($item, '(max-width: 640px) 95vw, 608px', false) ?></div>
        <div class="card-question">
            <p class="muted"><?= $typing ? e(Deck::LANGUAGES[$item['language']]) . 'da qanday bo‘ladi?' : e(Deck::LANGUAGES[$item['language']]) ?></p>
            <?php if ($typing): ?>
                <p class="card-word"><?= e($item['translation']) ?></p>
                <?php if ($item['example_translation']): ?><p class="muted"><?= e($item['example_translation']) ?></p><?php endif; ?>
            <?php else: ?>
                <p class="card-word" lang="<?= e($item['language']) ?>"><?= e($item['term']) ?></p>
                <?php if ($item['transcription']): ?><p class="muted"><?= e($item['transcription']) ?></p><?php endif; ?>
                <button type="button" class="speak" data-speak="<?= e($item['term']) ?>" data-lang="<?= e($speech) ?>" aria-label="Talaffuzini tinglash" hidden><?= icon('sound') ?></button>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($exercise['mode'] === 'cards'): ?>
        <details class="reveal">
            <summary class="btn btn-primary btn-large">Javobni ko‘rish</summary>
            <p class="translation"><?= e($item['translation']) ?></p>
            <?php if ($item['example']): ?>
                <p lang="<?= e($item['language']) ?>"><?= e($item['example']) ?></p>
                <p class="muted"><?= e($item['example_translation'] ?? '') ?></p>
            <?php endif; ?>
            <form method="post" action="<?= $action ?>" class="ratings" data-once>
                <?= csrf_field() ?>
                <input type="hidden" name="item_id" value="<?= (int) $item['item_id'] ?>">
                <?php foreach (Review::QUALITY as $quality => $label): ?>
                    <button name="quality" value="<?= $quality ?>" class="rating rating-<?= $quality ?>"><strong><?= e($label) ?></strong><span><?= (int) $intervals[$quality] ?> kun</span></button>
                <?php endforeach; ?>
            </form>
        </details>
    <?php elseif ($exercise['mode'] === 'choice'): ?>
        <form method="post" action="<?= $action ?>" class="choices" data-once>
            <?= csrf_field() ?>
            <input type="hidden" name="item_id" value="<?= (int) $item['item_id'] ?>">
            <?php foreach ($options as $option): ?>
                <button name="answer" value="<?= e($option) ?>"><?= e($option) ?></button>
            <?php endforeach; ?>
        </form>
    <?php else: ?>
        <form method="post" action="<?= $action ?>" class="typing" data-once>
            <?= csrf_field() ?>
            <input type="hidden" name="item_id" value="<?= (int) $item['item_id'] ?>">
            <label class="sr-only" for="answer">Javobingiz</label>
            <input type="text" id="answer" name="answer" maxlength="200" autocomplete="off" autocapitalize="off" spellcheck="false" autofocus lang="<?= e($item['language']) ?>" placeholder="Javobingizni yozing">
            <button class="btn btn-primary btn-large">Tekshirish</button>
            <p class="hint">Bilmasangiz, bo‘sh qoldirib tekshiring. Koreyscha va ruscha so‘zni lotincha talaffuzi bilan yozsa ham bo‘ladi.</p>
        </form>
    <?php endif; ?>
    <p class="hint keys" hidden><?= $typing ? 'Enter — tekshirish' : ($exercise['mode'] === 'cards' ? 'Bo‘sh joy tugmasi — javob, 1–4 — baho' : '1–4 — variant') ?></p>
</section>

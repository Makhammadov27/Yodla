<?php

use App\Models\Deck;
use App\Models\Word;

$deckOptions = array_column($decks, 'title', 'id');
?>
<header class="page-head">
    <h1>So‘zlar</h1>
    <?php if (user()): ?>
        <a class="btn btn-primary" href="<?= url('/words/create') ?>"><?= icon('plus') ?>So‘z qo‘shish</a>
    <?php endif; ?>
</header>

<form method="get" action="<?= url('/words') ?>" class="filters" data-live role="search">
    <label class="search"><?= icon('search') ?><span class="sr-only">So‘z, tarjima yoki misol</span>
        <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="So‘z, tarjima yoki misol" maxlength="100"></label>
    <label><span class="sr-only">Til</span><select name="language"><?= options(Deck::LANGUAGES, $filters['language'], 'Barcha tillar') ?></select></label>
    <label><span class="sr-only">So‘z turkumi</span><select name="pos"><?= options(Word::PARTS, $filters['pos'], 'Barcha turkumlar') ?></select></label>
    <label><span class="sr-only">To‘plam</span><select name="deck"><?= options($deckOptions, $filters['deck'], 'Barcha to‘plamlar') ?></select></label>
    <?php if (user()): ?>
        <label class="check"><input type="checkbox" name="archived" value="1"<?= $filters['archived'] === '1' ? ' checked' : '' ?>> Arxiv</label>
    <?php endif; ?>
    <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>"><input type="hidden" name="dir" value="<?= e($filters['dir']) ?>">
    <button class="btn live-hide">Qidirish</button>
</form>

<div id="results">
    <div class="result-bar">
        <p class="result-count" role="status"><?= (int) $result['total'] ?> ta so‘z</p>
        <?php if ($result['total']): ?>
            <a class="btn btn-quiet" href="<?= url('/words/export') . e(qs(['page' => null])) ?>"><?= icon('download') ?>CSV yuklab olish</a>
        <?php endif; ?>
    </div>
    <?php if ($result['items']): ?>
        <table class="table rows">
            <thead>
                <tr>
                    <th><?= sort_link('term', 'So‘z', $filters['sort'], $filters['dir']) ?></th>
                    <th><?= sort_link('translation', 'Tarjima', $filters['sort'], $filters['dir']) ?></th>
                    <th class="not-sortable">Turkum</th>
                    <th><?= sort_link('deck', 'To‘plam', $filters['sort'], $filters['dir']) ?></th>
                    <?php if (user()): ?><th><?= sort_link('due', 'Takrorlash', $filters['sort'], $filters['dir']) ?></th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result['items'] as $word): ?>
                    <tr>
                        <td><a class="term" href="<?= url('/words/' . $word['id']) ?>" lang="<?= e($word['language']) ?>"><?= e($word['term']) ?></a>
                            <?php if ($word['transcription']): ?><span class="muted"><?= e($word['transcription']) ?></span><?php endif; ?></td>
                        <td><?= e($word['translation']) ?></td>
                        <td class="muted"><?= e(Word::PARTS[$word['part_of_speech']]) ?></td>
                        <td><a class="plain" href="<?= url('/decks/' . $word['deck_id']) ?>"><?= e($word['deck_title']) ?></a></td>
                        <?php if (user()): ?><td class="muted"><?= $word['due_date'] ? e(fmt_day($word['due_date'])) : 'Boshlanmagan' ?></td><?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty">Bu shartlarga mos so‘z topilmadi. <a href="<?= url('/words') ?>">Filtrlarni tozalash</a></p>
    <?php endif; ?>
    <?php App\Core\View::partial('pagination', ['result' => $result]); ?>
</div>

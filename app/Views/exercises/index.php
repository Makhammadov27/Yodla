<?php

use App\Models\Exercise;

$due = (int) $summary['due'];
$deckOptions = ['due' => 'Bugun takrorlanadiganlar (' . $due . ')'] + array_column($decks, 'title', 'id');
?>
<header class="page-head">
    <div>
        <h1>Mashqlar</h1>
        <p class="lead">Avval muddati kelgan so‘zlar, joy qolsa yangilari so‘raladi.</p>
    </div>
</header>

<?php if ($active): ?>
    <section class="panel start-panel">
        <p>Tugallanmagan mashqingiz bor. Yangisini boshlashdan oldin uni yakunlang yoki to‘xtating.</p>
        <div class="actions">
            <a class="btn btn-primary" href="<?= url('/exercises/' . $active['id']) ?>">Davom ettirish</a>
            <?= csrf_button('/exercises/' . $active['id'] . '/abandon', 'To‘xtatish', 'btn') ?>
        </div>
    </section>
<?php else: ?>
    <form method="post" action="<?= url('/exercises') ?>" class="panel exercise-start">
        <?= csrf_field() ?>
        <fieldset class="mode-picker">
            <legend>Mashq turi</legend>
            <?php foreach (['cards' => 'O‘zingiz baholaysiz', 'choice' => '4 ta variant', 'typing' => 'So‘zni yozasiz'] as $mode => $hint): ?>
                <label><input type="radio" name="mode" value="<?= $mode ?>"<?= $mode === 'cards' ? ' checked' : '' ?>><span><strong><?= e(Exercise::MODES[$mode]) ?></strong><?= $hint ?></span></label>
            <?php endforeach; ?>
        </fieldset>
        <div class="start-form">
            <label><span>So‘zlar qayerdan olinadi</span><select name="deck"><?= options($deckOptions, $selectedDeck !== '' ? $selectedDeck : ($due ? 'due' : ($decks[0]['id'] ?? 'due'))) ?></select></label>
            <label><span>Soni</span><select name="size"><?= options(array_combine(Exercise::SIZES, Exercise::SIZES), 10) ?></select></label>
            <button class="btn btn-primary">Boshlash</button>
        </div>
    </form>
<?php endif; ?>

<section class="block" aria-labelledby="history-title">
    <div class="block-head"><h2 id="history-title">Mashqlar tarixi</h2></div>
    <form method="get" action="<?= url('/exercises') ?>" class="filters" data-live>
        <label><span class="sr-only">Holati</span><select name="status"><?= options(Exercise::STATUSES, $filters['status'], 'Barcha holatlar') ?></select></label>
        <label><span class="sr-only">Turi</span><select name="mode"><?= options(Exercise::MODES, $filters['mode'], 'Barcha turlar') ?></select></label>
        <button class="btn live-hide">Ko‘rsatish</button>
    </form>
    <div id="results">
        <?php if ($history['items']): ?>
            <table class="table rows">
                <thead><tr><th class="not-sortable">Sana</th><th class="not-sortable">To‘plam</th><th class="not-sortable">Turi</th><th class="not-sortable">Natija</th><th class="not-sortable">Holati</th></tr></thead>
                <tbody>
                    <?php foreach ($history['items'] as $row): ?>
                        <tr>
                            <td><a href="<?= url('/exercises/' . $row['id']) ?>"><?= e(fmt_day($row['started_at'])) ?>, <?= date('H:i', strtotime($row['started_at'])) ?></a></td>
                            <td><?= e($row['deck_title'] ?? 'Takrorlash') ?></td>
                            <td class="muted"><?= e(Exercise::MODES[$row['mode']]) ?></td>
                            <td><?= (int) $row['correct_items'] ?> / <?= (int) $row['answered_items'] ?> to‘g‘ri</td>
                            <td class="muted"><?= e(Exercise::STATUSES[$row['status']]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty">Bu yerda yakunlangan mashqlaringiz chiqadi.</p>
        <?php endif; ?>
        <?php App\Core\View::partial('pagination', ['result' => $history]); ?>
    </div>
</section>

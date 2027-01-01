<?php

use App\Models\Review;

$when = ['today' => 'Bugun va kechikkan', 'overdue' => 'Kechikkan', 'week' => 'Yaqin 7 kunda', 'later' => 'Keyinroq'];
$total = (int) $summary['total'];
?>
<header class="page-head">
    <div>
        <h1>Takrorlash rejasi</h1>
        <p class="lead">
            <?= (int) $summary['due'] > 0
                ? 'Bugun ' . (int) $summary['due'] . ' ta so‘z navbatda' . ((int) $summary['overdue'] > 0 ? ', shundan ' . (int) $summary['overdue'] . ' tasi kechikkan.' : '.')
                : 'Bugunga takrorlanadigan so‘z yo‘q.' ?>
        </p>
    </div>
    <?php if ((int) $summary['due'] > 0): ?>
        <a class="btn btn-primary" href="<?= url('/exercises', ['deck' => 'due']) ?>">Mashqqa o‘tish</a>
    <?php endif; ?>
</header>

<?php if ($total): ?>
    <section aria-label="So‘zlar bosqichlari" class="stages">
        <div class="stage-bar" aria-hidden="true">
            <?php foreach (array_keys(Review::STAGES) as $stage): ?>
                <span class="stage-<?= $stage ?>" style="flex-grow:<?= (int) $summary[$stage] ?>"></span>
            <?php endforeach; ?>
        </div>
        <ul>
            <?php foreach (Review::STAGES as $stage => $label): ?>
                <li><span class="stage stage-<?= $stage ?>"><?= e($label) ?></span> <?= (int) $summary[$stage] ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<form method="get" action="<?= url('/reviews') ?>" class="filters" data-live role="search">
    <label class="search"><?= icon('search') ?><span class="sr-only">So‘z yoki tarjima</span>
        <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="So‘z yoki tarjima" maxlength="100"></label>
    <label><span class="sr-only">Muddati</span><select name="when"><?= options($when, $filters['when'], 'Barcha sanalar') ?></select></label>
    <label><span class="sr-only">Bosqich</span><select name="stage"><?= options(Review::STAGES, $filters['stage'], 'Barcha bosqichlar') ?></select></label>
    <label><span class="sr-only">To‘plam</span><select name="deck"><?= options(array_column($decks, 'title', 'id'), $filters['deck'], 'Barcha to‘plamlar') ?></select></label>
    <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>"><input type="hidden" name="dir" value="<?= e($filters['dir']) ?>">
    <button class="btn live-hide">Qidirish</button>
</form>

<div id="results">
    <div class="result-bar">
        <p class="result-count" role="status"><?= (int) $result['total'] ?> ta so‘z</p>
        <?php if ($result['total']): ?>
            <a class="btn btn-quiet" href="<?= url('/reviews/export') . e(qs(['page' => null])) ?>"><?= icon('download') ?>CSV yuklab olish</a>
        <?php endif; ?>
    </div>
    <?php if ($result['items']): ?>
        <table class="table rows">
            <thead>
                <tr>
                    <th><?= sort_link('term', 'So‘z', $filters['sort'], $filters['dir']) ?></th>
                    <th><?= sort_link('due', 'Sana', $filters['sort'], $filters['dir']) ?></th>
                    <th><?= sort_link('interval', 'Oraliq', $filters['sort'], $filters['dir']) ?></th>
                    <th><?= sort_link('ease', 'Koeffitsiyent', $filters['sort'], $filters['dir']) ?></th>
                    <th class="not-sortable">Bosqich</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result['items'] as $row): ?>
                    <tr>
                        <td><a class="term" href="<?= url('/words/' . $row['word_id']) ?>"><?= e($row['term']) ?></a> <span class="muted"><?= e($row['translation']) ?></span></td>
                        <td<?= (int) $row['days_left'] < 0 ? ' class="is-late"' : '' ?>><?= e(fmt_day($row['due_date'])) ?>, <?= e(days_label((int) $row['days_left'])) ?></td>
                        <td><?= (int) $row['interval_days'] ?> kun</td>
                        <td class="muted"><?= e(str_replace('.', ',', $row['ease_factor'])) ?></td>
                        <td><span class="stage stage-<?= e($row['stage']) ?>"><?= e(Review::STAGES[$row['stage']]) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($total): ?>
        <p class="empty">Bu shartlarga mos so‘z topilmadi. <a href="<?= url('/reviews') ?>">Filtrlarni tozalash</a></p>
    <?php else: ?>
        <p class="empty">Reja birinchi mashqdan keyin paydo bo‘ladi. <a href="<?= url('/decks') ?>">To‘plam tanlang</a></p>
    <?php endif; ?>
    <?php App\Core\View::partial('pagination', ['result' => $result]); ?>
</div>

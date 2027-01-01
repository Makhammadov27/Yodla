<?php

use App\Models\Exercise;
use App\Models\Review;

$share = percent($exercise['correct_items'], $exercise['answered_items']);
?>
<header class="page-head">
    <div>
        <p class="muted"><?= e($exercise['deck_title'] ?? 'Takrorlash') ?>, <?= e(mb_strtolower(Exercise::MODES[$exercise['mode']])) ?></p>
        <h1><?= $exercise['status'] === 'abandoned' ? 'Mashq to‘xtatildi' : 'Mashq yakunlandi' ?></h1>
        <p class="lead"><?= (int) $exercise['answered_items'] ?> ta javobdan <?= (int) $exercise['correct_items'] ?> tasi to‘g‘ri, bu <?= $share ?>%.</p>
    </div>
    <div class="actions">
        <a class="btn btn-primary" href="<?= url('/exercises') ?>">Yangi mashq</a>
        <a class="btn" href="<?= url('/reviews') ?>">Rejani ko‘rish</a>
    </div>
</header>

<table class="table rows">
    <thead><tr><th class="not-sortable">So‘z</th><th class="not-sortable">Tarjima</th><th class="not-sortable">Javobingiz</th><th class="not-sortable">Baho</th><th class="not-sortable">Keyingi takrorlash</th></tr></thead>
    <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><a class="term" href="<?= url('/words/' . $item['word_id']) ?>"><?= e($item['term']) ?></a></td>
                <td><?= e($item['translation']) ?></td>
                <?php if ($item['answered_at']): ?>
                    <td class="muted"><?= $item['given_answer'] !== null ? e($item['given_answer'] !== '' ? $item['given_answer'] : 'bo‘sh') : 'o‘z bahosi' ?></td>
                    <td><span class="mark <?= $item['is_correct'] ? 'mark-ok' : 'mark-bad' ?>"><?= e(Review::QUALITY[(int) $item['quality']] ?? '') ?></span></td>
                    <td><?= e(fmt_day($item['next_due'])) ?></td>
                <?php else: ?>
                    <td class="muted" colspan="3">Javob berilmagan</td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

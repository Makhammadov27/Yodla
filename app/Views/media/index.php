<?php

use App\Models\Deck;

$kinds = array_map(fn ($type) => $type['label'], $types);
?>
<header class="page-head">
    <div>
        <h1>Fayllar</h1>
        <p class="lead">To‘plamlarga biriktirilgan rasm, PDF va videolar. Yangi fayl to‘plam sahifasidan qo‘shiladi.</p>
    </div>
</header>

<form method="get" action="<?= url('/media') ?>" class="filters" data-live role="search">
    <label class="search"><?= icon('search') ?><span class="sr-only">Fayl nomi</span>
        <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Fayl nomi yoki tavsifi" maxlength="100"></label>
    <label><span class="sr-only">Turi</span><select name="kind"><?= options($kinds, $filters['kind'], 'Barcha turlar') ?></select></label>
    <button class="btn live-hide">Qidirish</button>
</form>

<div id="results">
    <p class="result-count" role="status"><?= (int) $result['total'] ?> ta fayl</p>
    <?php if ($result['items']): ?>
        <div class="files">
            <?php foreach ($result['items'] as $file): ?>
                <?php App\Core\View::partial('file', ['file' => $file, 'canEdit' => Deck::canEdit(['owner_id' => $file['deck_owner_id']], user())]); ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="empty">Bu shartlarga mos fayl topilmadi.</p>
    <?php endif; ?>
    <?php App\Core\View::partial('pagination', ['result' => $result]); ?>
</div>

<?php use App\Models\Deck; ?>
<header class="page-head">
    <h1>To‘plamlar</h1>
    <?php if (user()): ?>
        <a class="btn btn-primary" href="<?= url('/decks/create') ?>"><?= icon('plus') ?>Yangi to‘plam</a>
    <?php endif; ?>
</header>

<form method="get" action="<?= url('/decks') ?>" class="filters" data-live role="search">
    <label class="search"><?= icon('search') ?><span class="sr-only">To‘plam nomi yoki tavsifi</span>
        <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="To‘plam nomi yoki tavsifi" maxlength="100"></label>
    <label><span class="sr-only">Til</span><select name="language"><?= options(Deck::LANGUAGES, $filters['language'], 'Barcha tillar') ?></select></label>
    <label><span class="sr-only">Daraja</span><select name="level"><?= options(array_combine(Deck::LEVELS, Deck::LEVELS), $filters['level'], 'Barcha darajalar') ?></select></label>
    <label><span class="sr-only">Saralash</span><select name="sort"><?= options(['created' => 'Qo‘shilgan sana', 'title' => 'Nomi', 'level' => 'Darajasi', 'words' => 'So‘zlar soni'], $filters['sort']) ?></select></label>
    <label><span class="sr-only">Tartib</span><select name="dir"><?= options(['desc' => 'Kamayish', 'asc' => 'O‘sish'], $filters['dir']) ?></select></label>
    <?php if (user()): ?>
        <label class="check"><input type="checkbox" name="mine" value="1"<?= $filters['mine'] === '1' ? ' checked' : '' ?>> Faqat meniki</label>
    <?php endif; ?>
    <button class="btn live-hide">Qidirish</button>
</form>

<div id="results">
    <p class="result-count" role="status"><?= (int) $result['total'] ?> ta to‘plam</p>
    <?php if ($result['items']): ?>
        <div class="decks">
            <?php foreach ($result['items'] as $deck): ?>
                <?php App\Core\View::partial('deck_tile', ['deck' => $deck]); ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="empty">Bu shartlarga mos to‘plam topilmadi. <a href="<?= url('/decks') ?>">Filtrlarni tozalash</a></p>
    <?php endif; ?>
    <?php App\Core\View::partial('pagination', ['result' => $result]); ?>
</div>

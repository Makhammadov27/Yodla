<?php
$goal = (int) $user['daily_goal'];
$today = (int) $stats['today_answers'];
$peak = max(1, ...$forecast);
$weekdays = ['Yak', 'Du', 'Se', 'Chor', 'Pay', 'Ju', 'Sha'];
?>
<header class="page-head">
    <div>
        <h1>Salom, <?= e(explode(' ', $user['name'])[0]) ?></h1>
        <p class="lead">
            <?php if ((int) $summary['due'] > 0): ?>
                Bugun takrorlash kerak bo‘lgan <?= (int) $summary['due'] ?> ta so‘z bor.
            <?php elseif ((int) $summary['total'] > 0): ?>
                Bugungi reja bajarilgan. Yangi so‘z o‘rganishingiz mumkin.
            <?php else: ?>
                Hali mashq qilmagansiz. To‘plam tanlab boshlang.
            <?php endif; ?>
        </p>
    </div>
    <?php if ((int) $summary['due'] > 0): ?>
        <form method="post" action="<?= url('/exercises') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="deck" value="due"><input type="hidden" name="mode" value="cards"><input type="hidden" name="size" value="10">
            <button class="btn btn-primary btn-large">Takrorlashni boshlash</button>
        </form>
    <?php else: ?>
        <a class="btn btn-primary btn-large" href="<?= url('/decks') ?>">To‘plam tanlash</a>
    <?php endif; ?>
</header>

<?php if (isset($admin)): ?>
    <section class="admin-line" aria-label="Sayt holati">
        <a href="<?= url('/admin/users') ?>"><strong><?= (int) $admin['users'] ?></strong> foydalanuvchi</a>
        <a href="<?= url('/decks') ?>"><strong><?= (int) $admin['decks'] ?></strong> to‘plam</a>
        <a href="<?= url('/words') ?>"><strong><?= (int) $admin['words'] ?></strong> so‘z</a>
        <span><strong><?= (int) $admin['today'] ?></strong> mashq bugun</span>
        <a href="<?= url('/admin/messages', ['status' => 'unread']) ?>"><strong><?= (int) $admin['unread'] ?></strong> yangi xabar</a>
    </section>
<?php endif; ?>

<div class="two-columns">
    <section class="panel" aria-labelledby="goal-title">
        <h2 id="goal-title">Bugungi maqsad</h2>
        <p class="big-number"><?= $today ?><span> / <?= $goal ?> javob</span></p>
        <progress max="<?= $goal ?>" value="<?= min($today, $goal) ?>"><?= percent($today, $goal) ?>%</progress>
        <dl class="facts">
            <div><dt>Ketma-ket kunlar</dt><dd><?= (int) $stats['streak'] ?></dd></div>
            <div><dt>To‘g‘ri javoblar</dt><dd><?= percent($stats['correct'], $stats['answers']) ?>%</dd></div>
            <div><dt>Yodlangan so‘zlar</dt><dd><?= (int) $summary['mastered'] ?></dd></div>
        </dl>
    </section>

    <section class="panel" aria-labelledby="week-title">
        <h2 id="week-title">Yaqin yetti kun</h2>
        <ol class="week">
            <?php foreach ($forecast as $offset => $count): ?>
                <li<?= $offset === 0 ? ' class="is-today"' : '' ?>>
                    <span class="week-count"><?= $count ?: '' ?></span>
                    <span class="week-bar" style="height:<?= round($count / $peak * 100) ?>%"></span>
                    <span class="week-day"><?= $offset === 0 ? 'Bugun' : $weekdays[(int) date('w', strtotime("+$offset day"))] ?></span>
                    <span class="sr-only"><?= $count ?> ta so‘z</span>
                </li>
            <?php endforeach; ?>
        </ol>
        <a href="<?= url('/reviews') ?>">To‘liq rejani ko‘rish</a>
    </section>
</div>

<section class="block" aria-labelledby="mine-title">
    <div class="block-head">
        <h2 id="mine-title">Mening to‘plamlarim</h2>
        <a class="btn" href="<?= url('/decks/create') ?>"><?= icon('plus') ?>Yangi to‘plam</a>
    </div>
    <?php if ($myDecks): ?>
        <div class="decks">
            <?php foreach ($myDecks as $deck): ?>
                <?php App\Core\View::partial('deck_tile', ['deck' => $deck]); ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="empty">Hozircha to‘plamingiz yo‘q. Kitob yoki filmdan yozib olgan so‘zlaringiz uchun birinchisini yarating.</p>
    <?php endif; ?>
</section>

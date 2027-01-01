<?php use App\Models\Deck; ?>
<section class="hero">
    <div class="hero-text">
        <h1>So‘zni unutishingizdan sal oldin eslatamiz</h1>
        <p class="lead">
            Yodla har bir javobingizga qarab so‘zni qachon qayta so‘rashni hisoblaydi.
            Oson so‘zlar kamroq, qiyinlari tez-tez chiqadi.
        </p>
        <div class="actions">
            <?php if (user()): ?>
                <a class="btn btn-primary btn-large" href="<?= url('/exercises') ?>">Mashqni boshlash</a>
                <a class="btn btn-large" href="<?= url('/reviews') ?>">Bugungi reja</a>
            <?php else: ?>
                <a class="btn btn-primary btn-large" href="<?= url('/register') ?>">Hisob yaratish</a>
                <a class="btn btn-large" href="<?= url('/decks') ?>">To‘plamlarni ko‘rish</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="memory" data-memory>
        <div class="memory-card">
            <p class="memory-word" lang="en">to remember</p>
            <p class="memory-answer">eslab qolmoq</p>
        </div>
        <svg class="memory-curve" viewBox="0 0 480 170" role="img" aria-label="Xotira chizig‘i: har takrorlashdan keyin so‘z sekinroq unutiladi"></svg>
        <p class="memory-note" data-memory-note aria-live="polite">Takrorlash oraliqlari: 1 kun, 6 kun, 15 kun, 38 kun.</p>
        <div class="memory-buttons" hidden>
            <button type="button" data-quality="1">Bilmadim</button>
            <button type="button" data-quality="3">Qiynaldim</button>
            <button type="button" data-quality="4">Bildim</button>
            <button type="button" data-quality="5">Juda oson</button>
        </div>
    </div>
</section>

<section aria-labelledby="languages-title">
    <h2 id="languages-title" class="sr-only">Tillar</h2>
    <div class="flags">
        <?php foreach ($languages as $row): ?>
            <a class="flag" href="<?= url('/words', ['language' => $row['language']]) ?>">
                <span class="flag-cloth"><img src="<?= asset('img/bayroq/' . $row['language'] . '.svg') ?>" width="300" height="200" alt=""></span>
                <span><strong><?= e(Deck::LANGUAGES[$row['language']] ?? $row['language']) ?></strong><?= (int) $row['words_count'] ?> ta so‘z</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php if ($decks): ?>
    <section class="block" aria-labelledby="decks-title">
        <div class="block-head">
            <h2 id="decks-title">Tayyor to‘plamlardan boshlang</h2>
            <a href="<?= url('/decks') ?>">Barcha <?= (int) $counts['decks'] ?> ta to‘plam</a>
        </div>
        <div class="decks">
            <?php foreach ($decks as $deck): ?>
                <?php App\Core\View::partial('deck_tile', ['deck' => $deck]); ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<section class="block" aria-labelledby="modes-title">
    <h2 id="modes-title">Bir so‘zni uch xil mashq qilasiz</h2>
    <dl class="modes">
        <div>
            <dt>Kartochkalar</dt>
            <dd>So‘zga qarab tarjimasini eslaysiz, so‘ng qanchalik oson bo‘lganini o‘zingiz belgilaysiz.</dd>
        </div>
        <div>
            <dt>Variantdan tanlash</dt>
            <dd>To‘rtta tarjimadan to‘g‘risini topasiz. Yangi to‘plam bilan tanishishga qulay.</dd>
        </div>
        <div>
            <dt>Yozib javob berish</dt>
            <dd>Tarjimani ko‘rib, so‘zning o‘zini yozasiz. Bitta harfdagi xato kechiriladi.</dd>
        </div>
    </dl>
</section>

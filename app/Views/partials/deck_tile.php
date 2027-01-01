<?php use App\Models\Deck; ?>
<a class="deck" href="<?= url('/decks/' . $deck['id']) ?>">
    <span class="deck-photo"><?= cover($deck, '(max-width: 640px) 92vw, 360px') ?></span>
    <span class="deck-body">
        <strong><?= e($deck['title']) ?></strong>
        <span class="muted"><?= e(Deck::LANGUAGES[$deck['language']] ?? '') ?>, <?= e($deck['level']) ?></span>
        <span class="deck-foot">
            <span><?= (int) $deck['words_count'] ?> ta so‘z</span>
            <?php if (($deck['visibility'] ?? 'public') === 'private'): ?>
                <span class="with-icon"><?= icon('lock') ?>Shaxsiy</span>
            <?php endif; ?>
        </span>
    </span>
</a>

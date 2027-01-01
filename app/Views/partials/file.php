<?php $link = url('/media/' . $file['id']); ?>
<figure class="file">
    <?php if ($file['kind'] === 'image'): ?>
        <a href="<?= $link ?>"><img src="<?= $link ?>" alt="<?= e($file['title']) ?>" loading="lazy"></a>
    <?php elseif ($file['kind'] === 'video'): ?>
        <video src="<?= $link ?>" controls preload="metadata" aria-label="<?= e($file['title']) ?>"></video>
    <?php else: ?>
        <a class="file-doc" href="<?= $link ?>"><?= icon('file') ?>PDF ochish</a>
    <?php endif; ?>
    <figcaption>
        <strong><?= e($file['title']) ?></strong>
        <span class="muted">
            <?= fmt_size((int) $file['size']) ?><?php if (isset($file['deck_title'])): ?>,
                <a href="<?= url('/decks/' . $file['deck_id']) ?>"><?= e($file['deck_title']) ?></a><?php endif; ?>
        </span>
        <span class="file-actions">
            <a href="<?= url('/media/' . $file['id'], ['download' => 1]) ?>">Yuklab olish</a>
            <?php if ($canEdit): ?>
                <a href="<?= url('/media/' . $file['id'] . '/edit') ?>">Almashtirish</a>
                <?= csrf_button('/media/' . $file['id'] . '/delete', 'Olib tashlash', 'link-danger', '“' . $file['title'] . '” fayli o‘chirilsinmi?') ?>
            <?php endif; ?>
        </span>
    </figcaption>
</figure>

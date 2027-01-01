<?php if ($result['pages'] > 1): ?>
    <nav class="pagination" aria-label="Sahifalar">
        <?php if ($result['page'] > 1): ?>
            <a href="<?= e(qs(['page' => $result['page'] - 1])) ?>" rel="prev">Oldingi</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
            <?php if ($i === 1 || $i === $result['pages'] || abs($i - $result['page']) <= 1): ?>
                <a href="<?= e(qs(['page' => $i])) ?>"<?= $i === $result['page'] ? ' aria-current="page"' : '' ?>><?= $i ?></a>
            <?php elseif (abs($i - $result['page']) === 2): ?>
                <span>…</span>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($result['page'] < $result['pages']): ?>
            <a href="<?= e(qs(['page' => $result['page'] + 1])) ?>" rel="next">Keyingi</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>

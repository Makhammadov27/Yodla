<div class="loader" id="loader" aria-hidden="true">
    <?php foreach (['hello', 'bonjour', '안녕', 'Yodla'] as $word): ?>
        <p class="loader-word"><?php foreach (mb_str_split($word) as $letter): ?><span><?= $letter ?></span><?php endforeach; ?><i></i></p>
    <?php endforeach; ?>
    <b class="loader-dot"></b>
</div>
<script src="<?= asset('js/loader.js') ?>"></script>

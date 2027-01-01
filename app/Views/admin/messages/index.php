<?php $states = ['unread' => 'O‘qilmagan', 'sent' => 'Pochtaga yuborilgan', 'failed' => 'Pochtaga yetmagan', 'pending' => 'Yuborilmoqda']; ?>
<header class="page-head"><h1>Aloqa xabarlari</h1></header>

<form method="get" action="<?= url('/admin/messages') ?>" class="filters" data-live role="search">
    <label class="search"><?= icon('search') ?><span class="sr-only">Ism, email yoki matn</span>
        <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Ism, email yoki matn" maxlength="100"></label>
    <label><span class="sr-only">Holati</span><select name="status"><?= options($states, $filters['status'], 'Barcha xabarlar') ?></select></label>
    <button class="btn live-hide">Qidirish</button>
</form>

<div id="results">
    <p class="result-count" role="status"><?= (int) $result['total'] ?> ta xabar</p>
    <?php if (!$result['items']): ?><p class="empty">Bu shartlarga mos xabar yo‘q.</p><?php endif; ?>
    <?php foreach ($result['items'] as $message): ?>
        <article class="message<?= $message['is_read'] ? '' : ' is-unread' ?>">
            <header>
                <strong><?= e($message['name']) ?></strong>
                <a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a>
                <time class="muted"><?= e(fmt_date($message['created_at'], true)) ?></time>
            </header>
            <p><?= nl2br(e($message['body'])) ?></p>
            <footer>
                <span class="muted"><?= e($states[$message['mail_status']]) ?><?= $message['mail_error'] ? ': ' . e($message['mail_error']) : '' ?></span>
                <?php if (!$message['is_read']): ?><?= csrf_button('/admin/messages/' . $message['id'] . '/read', 'O‘qildi deb belgilash', 'btn btn-quiet') ?><?php endif; ?>
            </footer>
        </article>
    <?php endforeach; ?>
    <?php App\Core\View::partial('pagination', ['result' => $result]); ?>
</div>

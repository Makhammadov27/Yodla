<?php use App\Models\User; ?>
<header class="page-head">
    <h1>Foydalanuvchilar</h1>
    <a class="btn btn-primary" href="<?= url('/admin/users/create') ?>"><?= icon('plus') ?>Hisob yaratish</a>
</header>

<form method="get" action="<?= url('/admin/users') ?>" class="filters" data-live role="search">
    <label class="search"><?= icon('search') ?><span class="sr-only">Ism yoki email</span>
        <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Ism yoki email" maxlength="100"></label>
    <label><span class="sr-only">Rol</span><select name="role"><?= options(User::ROLES, $filters['role'], 'Barcha rollar') ?></select></label>
    <button class="btn live-hide">Qidirish</button>
</form>

<div id="results">
    <p class="result-count" role="status"><?= (int) $result['total'] ?> ta hisob</p>
    <?php if ($result['items']): ?>
        <table class="table rows">
            <thead><tr><th class="not-sortable">Ism</th><th class="not-sortable">Email</th><th class="not-sortable">Rol</th><th class="not-sortable">Oxirgi kirish</th><th class="not-sortable">Holati</th></tr></thead>
            <tbody>
                <?php foreach ($result['items'] as $row): ?>
                    <tr>
                        <td><a href="<?= url('/admin/users/' . $row['id'] . '/edit') ?>"><?= e($row['name']) ?></a></td>
                        <td><?= e($row['email']) ?></td>
                        <td><?= e($row['role_name']) ?></td>
                        <td class="muted"><?= e(fmt_date($row['last_login_at'], true)) ?></td>
                        <td><?= $row['is_active'] ? 'Faol' : '<span class="mark mark-bad">Bloklangan</span>' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty">Bunday foydalanuvchi topilmadi.</p>
    <?php endif; ?>
    <?php App\Core\View::partial('pagination', ['result' => $result]); ?>
</div>

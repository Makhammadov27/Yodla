<?php use App\Models\User; ?>
<section class="narrow">
    <h1><?= $existing ? 'Foydalanuvchini tahrirlash' : 'Yangi foydalanuvchi' ?></h1>
    <form method="post" action="<?= url($existing ? '/admin/users/' . $existing['id'] . '/update' : '/admin/users') ?>" class="form" data-validate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="name">Ism va familiya</label>
            <input type="text"<?= field_attrs($errors, 'name') ?> value="<?= e($user['name'] ?? '') ?>" required minlength="2" maxlength="100" autocomplete="off">
            <?= field_error($errors, 'name') ?>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email"<?= field_attrs($errors, 'email') ?> value="<?= e($user['email'] ?? '') ?>" required maxlength="150" autocomplete="off">
            <?= field_error($errors, 'email') ?>
        </div>
        <div class="field-row">
            <div class="field">
                <label for="role">Rol</label>
                <select<?= field_attrs($errors, 'role') ?> required><?= options(User::ROLES, $user['role'] ?? 'user') ?></select>
                <?= field_error($errors, 'role') ?>
            </div>
            <div class="field">
                <label for="daily_goal">Kunlik maqsad</label>
                <input type="number"<?= field_attrs($errors, 'daily_goal') ?> value="<?= e($user['daily_goal'] ?? 10) ?>" required min="5" max="100">
                <?= field_error($errors, 'daily_goal') ?>
            </div>
        </div>
        <div class="field">
            <label for="password"><?= $existing ? 'Yangi parol' : 'Boshlang‘ich parol' ?></label>
            <input type="password"<?= field_attrs($errors, 'password') ?><?= $existing ? '' : ' required' ?> minlength="8" maxlength="72" autocomplete="new-password">
            <?php if ($existing): ?><p class="hint">Bo‘sh qoldirilsa, parol o‘zgarmaydi.</p><?php endif; ?>
            <?= field_error($errors, 'password') ?>
        </div>
        <label class="check"><input type="checkbox" name="is_active" value="1"<?= !empty($user['is_active']) ? ' checked' : '' ?>> Hisob faol, tizimga kira oladi</label>
        <?= field_error($errors, 'is_active') ?>
        <div class="actions">
            <button class="btn btn-primary"><?= $existing ? 'Saqlash' : 'Hisob yaratish' ?></button>
            <a class="btn btn-quiet" href="<?= url('/admin/users') ?>">Bekor qilish</a>
        </div>
    </form>
</section>

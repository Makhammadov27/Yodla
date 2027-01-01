<?php

// Hostingga birinchi o‘rnatish: php database/ornat.php
// Bazani to‘ldiradi, config.local.php yozadi va sinov hisoblariga yangi parol beradi.

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$local = $root . '/config/config.local.php';

function stop(string $text): never
{
    fwrite(STDERR, "\nXATO: $text\n");
    exit(1);
}

function ask(string $label, string $default = ''): string
{
    echo $label . ($default !== '' ? " [$default]" : '') . ': ';
    $value = trim((string) fgets(STDIN));
    return $value !== '' ? $value : $default;
}

function askHidden(string $label): string
{
    $tty = DIRECTORY_SEPARATOR === '/' && stream_isatty(STDIN);
    if ($tty) {
        shell_exec('stty -echo');
    }
    $value = ask($label);
    if ($tty) {
        shell_exec('stty echo');
    }
    echo "\n";
    return $value;
}

function import(PDO $pdo, string $file): void
{
    $result = $pdo->query(file_get_contents($file));
    while ($result->nextRowset()) {
    }
    $result->closeCursor();
}

if (is_file($local)) {
    stop('sayt allaqachon o‘rnatilgan (config/config.local.php bor). Baza o‘zgartirilmadi.');
}

$name = ask('Baza nomi', $argv[1] ?? 'yodla');
$user = ask('Baza foydalanuvchisi', $name);
$pass = askHidden('Baza paroli (yozganda ko‘rinmaydi)');
$host = getenv('DB_HOST') ?: '127.0.0.1';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
    ]);
} catch (PDOException $e) {
    stop('bazaga ulanib bo‘lmadi. Nom va parolni tekshiring. (' . $e->getCode() . ')');
}

try {
    import($pdo, $root . '/database/schema.sql');
    import($pdo, $root . '/database/seed.sql');

    $accounts = [];
    $update = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
    foreach ($pdo->query('SELECT id, email FROM users ORDER BY id')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $new = 'Y' . bin2hex(random_bytes(5)) . random_int(10, 99);
        $update->execute([password_hash($new, PASSWORD_DEFAULT), $row['id']]);
        $accounts[$row['email']] = $new;
    }
} catch (PDOException $e) {
    stop('bazani to‘ldirib bo‘lmadi: ' . $e->getMessage());
}

$config = ['app' => ['debug' => false], 'db' => ['host' => $host, 'name' => $name, 'user' => $user, 'pass' => $pass]];
umask(0077);
if (file_put_contents($local, "<?php\n\nreturn " . var_export($config, true) . ";\n") === false) {
    stop('config/config.local.php yozilmadi.');
}

echo "\nTayyor. Yangi parollar (faqat shu yerda ko‘rinadi, yozib oling):\n\n";
foreach ($accounts as $email => $new) {
    echo '  ' . str_pad($email, 24) . $new . "\n";
}
echo "\n";

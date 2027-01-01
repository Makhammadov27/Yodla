<?php

/**
 * Sinov uchun SMTP server. Xabarlarni hech qayerga yubormaydi, storage/logs/pochta/ papkasiga yozadi.
 * Ishga tushirish: php docs/test-pochta.php
 */
if (PHP_SAPI !== 'cli') {
    exit;
}
date_default_timezone_set('Asia/Tashkent');
$box = dirname(__DIR__) . '/storage/logs/pochta';
is_dir($box) || mkdir($box, 0775, true);
$server = stream_socket_server('tcp://127.0.0.1:1025', $code, $error) ?: exit("Ochilmadi: $error\n");
echo "Test pochta 127.0.0.1:1025 da ishlayapti. To‘xtatish: Ctrl+C\n";

while (true) {
    $client = @stream_socket_accept($server, -1);
    if (!$client) {
        continue;
    }
    fwrite($client, "220 yodla.test\r\n");
    while (($line = fgets($client)) !== false) {
        $command = strtoupper(substr(trim($line), 0, 4));
        if ($command === 'DATA') {
            fwrite($client, "354 Yozing\r\n");
            $mail = '';
            while (($line = fgets($client)) !== false && rtrim($line) !== '.') {
                $mail .= $line;
            }
            [$head, $body] = explode("\r\n\r\n", $mail, 2) + ['', ''];
            $file = $box . '/' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.txt';
            file_put_contents($file, mb_decode_mimeheader($head) . "\n\n" . base64_decode($body));
            echo 'Xabar keldi: ' . basename($file) . "\n";
            fwrite($client, "250 Qabul qilindi\r\n");
        } elseif ($command === 'QUIT') {
            fwrite($client, "221 Xayr\r\n");
            break;
        } else {
            fwrite($client, "250 OK\r\n");
        }
    }
    fclose($client);
}

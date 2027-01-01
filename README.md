# Yodla

Xorijiy tillardagi so‘zlarni o‘rganish va takrorlash sayti. O‘quvchining javobiga qarab har bir so‘zning keyingi takrorlash sanasini hisoblaydi.

**Sayt:** https://yodla-f0456.55fh.xyz/

![Yodla bosh sahifasi](docs/dalillar/01-bosh-1280.png)

Mavzu: uslubiy ko‘rsatmadagi 32-mavzu, “Xorijiy til lug‘ati va takrorlash tizimi”.

Texnologiya: PHP (MVC, freymvorksiz), MySQL yoki MariaDB (PDO), HTML, CSS, JavaScript. Tashqi kutubxona va shrift yo‘q.

## Nima kerak

- PHP 8.1 yoki yangiroq, `pdo_mysql`, `mbstring`, `fileinfo` kengaytmalari bilan
- MySQL 8 yoki MariaDB 10.4 va yangiroq
- Apache, `mod_rewrite` yoqilgan

Hammasi XAMPP tarkibida bor. Sayt XAMPP’dagi PHP 8.5.12, Apache va MariaDB 10.11.16 da sinalgan.

## XAMPP’da ishga tushirish

1. Loyihani `C:\xampp\htdocs\yodla` papkasiga yuklab oling:

   ```powershell
   git clone https://github.com/Makhammadov27/Yodla.git C:\xampp\htdocs\yodla
   ```

2. XAMPP Control Panel’da Apache va MySQL’ni yoqing.
3. Baza yarating va to‘ldiring. Buyruqlar PowerShell uchun:

   ```powershell
   C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE yodla CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   ```

   ```powershell
   C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 yodla -e "source C:/xampp/htdocs/yodla/database/schema.sql"
   ```

   ```powershell
   C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 yodla -e "source C:/xampp/htdocs/yodla/database/seed.sql"
   ```

   phpMyAdmin orqali ham bo‘ladi: `yodla` bazasini yarating, “Import” bo‘limida avval `schema.sql`, keyin `seed.sql` ni yuklang.

4. Brauzerda http://localhost/yodla/ ni oching.

`schema.sql` eski jadvallarni o‘chirib, qaytadan yaratadi. Uni faqat yangi bazada yoki hammasini boshidan boshlash uchun ishlating.

MySQL’da parol bo‘lsa, `config/config.local.example.php` dan `config/config.local.php` nomli nusxa oling va qiymatlarni yozing.

## Sinov hisoblari

| Rol | Email | Parol |
|---|---|---|
| Administrator | admin@yodla.test | `Admin2027!` |
| Muharrir | muharrir@yodla.test | `Muharrir2027!` |
| O‘quvchi, tarixi bor | shahzoda@yodla.test | `Talaba2027!` |
| O‘quvchi, yangi | bekzod@yodla.test | `Talaba2027!` |

Bu parollar faqat kompyuterdagi sinov uchun. Saytni internetga qo‘yishdan oldin ularni almashtiring.

## Kim nima qila oladi

| Amal | Mehmon | O‘quvchi | Muharrir | Administrator |
|---|---|---|---|---|
| Ochiq to‘plam, so‘z va fayllarni ko‘rish | ha | ha | ha | ha |
| Mashq qilish, reja va kabinet | | ha | ha | ha |
| Shaxsiy to‘plam yaratish | | ha | ha | ha |
| Ochiq to‘plam yaratish | | | ha | ha |
| O‘z to‘plami, so‘zlari va fayllarini o‘zgartirish | | ha | ha | ha |
| Birovnikini o‘zgartirish | | | | ha |
| Foydalanuvchilar va aloqa xabarlari | | | | ha |

## Papkalar

| Yo‘l | Vazifasi |
|---|---|
| `public/index.php` | Barcha so‘rovlar uchun yagona kirish nuqtasi |
| `public/assets/` | CSS, JavaScript, fotosuratlar, bayroqlar |
| `app/routes.php` | Manzillar va ularga kim kira olishi |
| `app/Controllers/` | So‘rovni qabul qilish va javob berish |
| `app/Models/` | Baza so‘rovlari va predmet qoidalari |
| `app/Views/` | HTML ko‘rinishlar |
| `app/Core/` | Router, PDO, sessiya, CSRF, fayl yuklash, pochta |
| `config/` | Sozlamalar |
| `database/` | `schema.sql` va `seed.sql` |
| `storage/` | Yuklangan fayllar va xatolar qaydi |
| `docs/` | Baza tavsifi, sinov bayonnomasi, rasmlar manbasi, fayl namunalari |

Takrorlash sanasini hisoblash: `app/Models/Review.php`, `next()` funksiyasi.

## Aloqa pochtasini sinash

Yangi PowerShell oynasida loyiha papkasidan turib:

```powershell
C:\xampp\php\php.exe docs/test-pochta.php
```

Oyna ochiq turganda “Aloqa” formasidan xabar yuboring. Xat `storage/logs/pochta/` papkasida fayl bo‘lib paydo bo‘ladi. Oynani yopib yana yuborsangiz, xabar bazada saqlanadi va administrator sahifasida “Pochtaga yetmagan” deb turadi.

## Zaxira va tiklash

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root --single-transaction --default-character-set=utf8mb4 --result-file=zaxira.sql yodla
```

Tiklash uchun yangi bo‘sh baza yarating va unga `zaxira.sql` ni yuqoridagi `source` usulida yuklang. Yuklangan fayllar bazada emas, `storage/uploads/` papkasida turadi, uni alohida nusxalang.

## Boshqa qurilmadan ochish

1. Kompyuter va telefon bitta Wi-Fi’da bo‘lsin.
2. `ipconfig` buyrug‘i bilan kompyuterning IPv4 manzilini toping.
3. Telefonda `http://IPv4-MANZIL/yodla/` ni oching.

Ochilmasa, Windows brandmaueri Apache’ga shaxsiy tarmoqda ruxsat berganini tekshiring.

## Hostingga joylashtirish

Sayt manzili: https://yodla-f0456.55fh.xyz/

1. `app`, `config`, `database`, `public`, `storage` papkalarini yuklang. Sayt papkasi sifatida `public/` ni ko‘rsating. Bu imkoni bo‘lmasa, `.htaccess` so‘rovlarni `public/` ga o‘tkazadi.
2. Panelda HTTPS’ni yoqing va bo‘sh MySQL bazasini yarating.
3. Terminalda `php database/ornat.php` ni ishga tushiring. U bazani to‘ldiradi, `config/config.local.php` ni yozadi va sinov hisoblariga yangi parollar beradi. Parollar bir marta ko‘rinadi.
4. `storage/` papkasiga PHP yoza olsin.
5. Aloqa formasidagi xabarlar pochtaga ham borishi uchun `config/config.local.php` ga `mail` bo‘limini qo‘shing (namuna: `config.local.example.php`).

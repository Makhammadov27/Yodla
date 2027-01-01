# Ma’lumotlar bazasi

Baza `database/schema.sql` bilan yaratiladi, `database/seed.sql` bilan to‘ldiriladi. Jadvallar InnoDB, kodlash utf8mb4.

Predmet jadvallari: `decks`, `words`, `exercises`, `exercise_items`, `reviews`. Ularga rollar, foydalanuvchilar, fayllar va xabarlar kirmaydi.

## ER-diagramma

```mermaid
erDiagram
    users ||--o{ decks : "owner_id"
    decks ||--o{ exercises : "deck_id"
    users ||--o{ exercises : "user_id"
    exercises ||--o{ exercise_items : "exercise_id"
    words ||--o{ exercise_items : "word_id"
    decks ||--o{ media : "deck_id"
    users ||--o{ media : "owner_id"
    users ||--o{ messages : "user_id"
    users ||--o{ reviews : "user_id"
    words ||--o{ reviews : "word_id"
    roles ||--o{ users : "role_id"
    users ||--o{ words : "created_by"
    decks ||--o{ words : "deck_id"
```

GitHub va VS Code (Mermaid kengaytmasi bilan) bu kodni chizma qilib ko‘rsatadi. Hisobotga qo‘yish uchun kodni https://mermaid.live sahifasiga joylab, rasm qilib oling.

Bog‘lanishlarning hammasi “birga ko‘p”. `reviews` jadvali `users` va `words` orasidagi “ko‘pga ko‘p” bog‘lanishni ochadi: bitta so‘zni ko‘p o‘quvchi, bitta o‘quvchi ko‘p so‘zni o‘rganadi. `throttle` jadvali boshqa jadvalga bog‘lanmagan.

## Sinov yozuvlari soni

| Jadval | Yozuvlar |
|---|---|
| roles | 3 |
| users | 4 |
| decks | 8 |
| words | 82 |
| exercises | 12 |
| exercise_items | 102 |
| reviews | 49 |
| media | 3 |
| messages | 2 |
| throttle | 0 |

## Ma’lumotlar lug‘ati

“PK” — birlamchi kalit, “FK” — tashqi kalit, “UNIQUE” — takrorlanmas, “indeks” — izlashni tezlashtiradi.

### roles

Rollar: o‘quvchi, muharrir, administrator.

| Ustun | Turi | Majburiy | Kalit | Vazifasi |
|---|---|---|---|---|
| id | tinyint(3) unsigned | ha | PK | Tartib raqami |
| slug | varchar(20) | ha | UNIQUE | Koddagi nomi: user, editor, admin |
| name | varchar(50) | ha |  | Ism yoki nom |

### users

Foydalanuvchi hisoblari.

| Ustun | Turi | Majburiy | Kalit | Vazifasi |
|---|---|---|---|---|
| id | int(10) unsigned | ha | PK | Tartib raqami |
| role_id | tinyint(3) unsigned | ha | FK → roles.id | Roli |
| name | varchar(100) | ha |  | Ism yoki nom |
| email | varchar(150) | ha | UNIQUE | Email manzil |
| password_hash | varchar(255) | ha |  | Parolning password_hash() natijasi |
| daily_goal | smallint(5) unsigned | ha |  | Kunlik maqsad, javoblar soni |
| is_active | tinyint(1) | ha |  | 1 — faol, 0 — bloklangan |
| last_login_at | datetime | yo‘q |  | Oxirgi kirish vaqti |
| created_at | datetime | ha |  | Yaratilgan vaqti |

Shart: `daily_goal BETWEEN 5 AND 100`.

### decks

So‘z to‘plamlari (predmet jadvali).

| Ustun | Turi | Majburiy | Kalit | Vazifasi |
|---|---|---|---|---|
| id | int(10) unsigned | ha | PK | Tartib raqami |
| owner_id | int(10) unsigned | ha | FK → users.id | Egasi |
| title | varchar(120) | ha |  | Nomi |
| language | char(2) | ha | indeks | Til kodi (en, de, ko …) |
| level | enum('A1','A2','B1','B2','C1','C2') | ha |  | CEFR darajasi |
| description | text | yo‘q |  | Tavsifi |
| cover | varchar(20) | yo‘q |  | Tanlangan rasm kaliti, NULL — tilga mos shahar rasmi |
| visibility | enum('public','private') | ha | indeks | Ochiq yoki shaxsiy |
| created_at | datetime | ha |  | Yaratilgan vaqti |
| updated_at | datetime | ha |  | O‘zgartirilgan vaqti |

Birgalikda takrorlanmas: `owner_id, title`.

### words

So‘zlar (asosiy predmet jadvali).

| Ustun | Turi | Majburiy | Kalit | Vazifasi |
|---|---|---|---|---|
| id | int(10) unsigned | ha | PK | Tartib raqami |
| deck_id | int(10) unsigned | ha | FK → decks.id | To‘plami |
| term | varchar(120) | ha | indeks | Xorijiy so‘z |
| translation | varchar(200) | ha | indeks | O‘zbekcha tarjimasi |
| transcription | varchar(120) | yo‘q |  | Talaffuzi |
| part_of_speech | enum('noun','verb','adjective','adverb','phrase','other') | ha |  | So‘z turkumi |
| example | varchar(500) | yo‘q |  | Misol gap |
| example_translation | varchar(500) | yo‘q |  | Misol tarjimasi |
| created_by | int(10) unsigned | ha | FK → users.id | Kim qo‘shgan |
| archived_at | datetime | yo‘q | indeks | Arxivga olingan vaqti, NULL — faol |
| created_at | datetime | ha |  | Yaratilgan vaqti |
| updated_at | datetime | ha |  | O‘zgartirilgan vaqti |

Birgalikda takrorlanmas: `deck_id, term`.

### exercises

Mashqlar (predmet jadvali).

| Ustun | Turi | Majburiy | Kalit | Vazifasi |
|---|---|---|---|---|
| id | int(10) unsigned | ha | PK | Tartib raqami |
| user_id | int(10) unsigned | ha | FK → users.id | Foydalanuvchi |
| deck_id | int(10) unsigned | yo‘q | FK → decks.id | To‘plami |
| mode | enum('cards','choice','typing') | ha |  | Kartochka, variant yoki yozma javob |
| status | enum('active','finished','abandoned') | ha |  | Holati |
| total_items | tinyint(3) unsigned | ha |  | Savollar soni |
| answered_items | tinyint(3) unsigned | ha |  | Javob berilganlar soni |
| correct_items | tinyint(3) unsigned | ha |  | To‘g‘ri javoblar soni |
| started_at | datetime | ha |  | Boshlangan vaqti |
| finished_at | datetime | yo‘q |  | Tugagan vaqti |

Shart: `answered_items <= total_items AND correct_items <= answered_items`.

### exercise_items

Mashqdagi savollar va javoblar (predmet jadvali).

| Ustun | Turi | Majburiy | Kalit | Vazifasi |
|---|---|---|---|---|
| id | int(10) unsigned | ha | PK | Tartib raqami |
| exercise_id | int(10) unsigned | ha | FK → exercises.id | Mashq |
| word_id | int(10) unsigned | ha | FK → words.id | So‘z |
| position | tinyint(3) unsigned | ha |  | Savol tartibi |
| given_answer | varchar(200) | yo‘q |  | Berilgan javob |
| quality | tinyint(3) unsigned | yo‘q |  | Baho: 1, 3, 4, 5 |
| is_correct | tinyint(1) | yo‘q |  | To‘g‘riligi |
| next_due | date | yo‘q |  | Shu javobdan keyin belgilangan sana |
| answered_at | datetime | yo‘q |  | Javob vaqti |

Birgalikda takrorlanmas: `exercise_id, position`; `exercise_id, word_id`.

Shart: `quality IS NULL OR quality BETWEEN 0 AND 5`.

### reviews

Takrorlash rejasi: har bir o‘quvchining har bir so‘zi bo‘yicha holati (predmet jadvali).

| Ustun | Turi | Majburiy | Kalit | Vazifasi |
|---|---|---|---|---|
| id | int(10) unsigned | ha | PK | Tartib raqami |
| user_id | int(10) unsigned | ha | FK → users.id | Foydalanuvchi |
| word_id | int(10) unsigned | ha | FK → words.id | So‘z |
| repetitions | smallint(5) unsigned | ha |  | Ketma-ket to‘g‘ri javoblar soni |
| interval_days | smallint(5) unsigned | ha |  | Keyingi takrorlashgacha kunlar |
| ease_factor | decimal(3,2) | ha |  | Osonlik koeffitsiyenti (SM-2) |
| lapses | smallint(5) unsigned | ha |  | Necha marta unutilgan |
| total_reviews | smallint(5) unsigned | ha |  | Jami javoblar soni |
| last_quality | tinyint(3) unsigned | yo‘q |  | Oxirgi baho |
| stage | enum('learning','reviewing','mastered') | ha |  | Bosqich: o‘rganilmoqda, takrorlanmoqda, yodlangan |
| due_date | date | ha |  | Keyingi takrorlash sanasi |
| last_reviewed_at | datetime | yo‘q |  | Oxirgi takrorlash vaqti |

Birgalikda takrorlanmas: `user_id, word_id`.

Shart: `ease_factor BETWEEN 1.30 AND 5.00`.

### media

Yuklangan fayllar haqidagi ma’lumot. Faylning o‘zi storage/uploads/ ichida.

| Ustun | Turi | Majburiy | Kalit | Vazifasi |
|---|---|---|---|---|
| id | int(10) unsigned | ha | PK | Tartib raqami |
| deck_id | int(10) unsigned | ha | FK → decks.id | To‘plami |
| owner_id | int(10) unsigned | ha | FK → users.id | Egasi |
| kind | enum('image','pdf','video') | ha |  | Rasm, PDF yoki video |
| title | varchar(150) | ha | indeks | Nomi |
| original_name | varchar(255) | ha |  | Foydalanuvchi bergan fayl nomi |
| stored_name | varchar(40) | ha | UNIQUE | Diskdagi tasodifiy nom |
| mime | varchar(100) | ha |  | Aniqlangan MIME turi |
| size | int(10) unsigned | ha |  | Hajmi, bayt |
| created_at | datetime | ha |  | Yaratilgan vaqti |
| updated_at | datetime | ha |  | O‘zgartirilgan vaqti |

### messages

Aloqa formasidan kelgan xabarlar.

| Ustun | Turi | Majburiy | Kalit | Vazifasi |
|---|---|---|---|---|
| id | int(10) unsigned | ha | PK | Tartib raqami |
| user_id | int(10) unsigned | yo‘q | FK → users.id | Foydalanuvchi |
| name | varchar(100) | ha |  | Ism yoki nom |
| email | varchar(150) | ha |  | Email manzil |
| body | text | ha |  | Xabar matni |
| ip | varchar(45) | ha |  | Yuboruvchi IP manzili |
| mail_status | enum('pending','sent','failed') | ha |  | Pochta holati |
| mail_error | varchar(255) | yo‘q |  | SMTP xatosi matni |
| is_read | tinyint(1) | ha |  | Administrator o‘qigan |
| created_at | datetime | ha | indeks | Yaratilgan vaqti |

### throttle

Kirish va aloqa urinishlarini cheklash hisobi.

| Ustun | Turi | Majburiy | Kalit | Vazifasi |
|---|---|---|---|---|
| id | bigint(20) unsigned | ha | PK | Tartib raqami |
| throttle_key | varchar(190) | ha | indeks | Amal va manzil kaliti |
| created_at | datetime | ha |  | Yaratilgan vaqti |

## O‘chirish qoidalari

| Nima o‘chirilsa | Nima bo‘ladi |
|---|---|
| So‘z, mashq yoki takrorlash tarixi bor | O‘chirilmaydi, arxivga olinadi (`archived_at`). Mashq natijalari saqlanadi, so‘zni qaytarish mumkin |
| So‘z, tarixi yo‘q | Butunlay o‘chiriladi |
| To‘plam, ichida so‘z bor (arxivdagisi ham) | Rad etiladi. Bazada ham `ON DELETE RESTRICT` turadi |
| So‘zi yo‘q to‘plam | Biriktirilgan fayllari bilan birga o‘chiriladi |
| Fayl | Bazadagi yozuv ham, diskdagi fayl ham o‘chadi |
| Foydalanuvchi | Saytda o‘chirilmaydi, bloklanadi (`is_active = 0`) |

Tashqi kalitlarning baza darajasidagi qoidasi:

| Ustun | Bog‘langan jadval | ON DELETE |
|---|---|---|
| decks.owner_id | users | RESTRICT |
| exercises.deck_id | decks | SET NULL |
| exercises.user_id | users | CASCADE |
| exercise_items.exercise_id | exercises | CASCADE |
| exercise_items.word_id | words | RESTRICT |
| media.deck_id | decks | RESTRICT |
| media.owner_id | users | RESTRICT |
| messages.user_id | users | SET NULL |
| reviews.user_id | users | CASCADE |
| reviews.word_id | words | RESTRICT |
| users.role_id | roles | RESTRICT |
| words.created_by | users | RESTRICT |
| words.deck_id | decks | RESTRICT |

## Asosiy jarayon

O‘quvchi javob berganda `Exercise::answer()` (app/Models/Exercise.php) bitta tranzaksiya ichida quyidagilarni bajaradi:

1. Mashq qatorini `SELECT … FOR UPDATE` bilan qulflaydi. Mashq faol va shu o‘quvchiniki ekanini tekshiradi.
2. Savolga hali javob berilmaganini tekshiradi. Shu sababli tugma ikki marta bosilsa ham javob bir marta hisoblanadi.
3. `Review::next()` bilan yangi oraliq va sanani hisoblaydi.
4. `exercise_items`, `reviews` va `exercises` jadvallarini yangilaydi.
5. Oxirgi savol bo‘lsa, mashqni yakunlaydi.

Biror qadamda xato chiqsa, barcha o‘zgarishlar bekor qilinadi.

Hisoblash qoidasi (SM-2 usuli):

| Javob | Oraliq | Koeffitsiyent |
|---|---|---|
| Bilmadim (1) | 1 kun, takrorlar soni noldan boshlanadi | 0,54 ga kamayadi |
| Qiynaldim (3) | 1-marta 1 kun, 2-marta 6 kun, keyin oldingi oraliq × koeffitsiyent | 0,14 ga kamayadi |
| Bildim (4) | xuddi shunday | o‘zgarmaydi |
| Juda oson (5) | xuddi shunday | 0,10 ga oshadi |

Koeffitsiyent 1,30 dan pastga tushmaydi, oraliq 365 kundan oshmaydi. Oraliq 21 kunga yetsa, so‘z “yodlangan” hisoblanadi.

# Sinov bayonnomasi

Sana: 2027-yil 1-yanvar. Muhit: Windows 10, PHP 8.5.12, MariaDB 10.11.16, Google Chrome.

Har bir sinov `schema.sql` va `seed.sql` dan yangi tiklangan bazada boshlangan. 1–39-sinovlar (28 va 34 dan tashqari) avtomatik skript bilan, haqiqiy HTTP so‘rovlar orqali bajarilgan: 77 ta tekshiruv, 77 tasi o‘tdi. Chiqishi: [avtomatik-sinov.txt](dalillar/avtomatik-sinov.txt). Qolganlari brauzerda, Apache’da va baza buyruqlari bilan tekshirilgan.

Dalil ustunidagi “A” — shu chiqish faylidagi satr, rasm nomi — `docs/dalillar/` ichidagi fayl.

## CRUD

| № | Boshlang‘ich shart | Qadamlar | Kutilgan natija | Haqiqiy natija | Dalil |
|---|---|---|---|---|---|
| 1 | O‘quvchi kirgan | To‘plam yaratish | To‘plam sahifasi ochiladi | Yaratildi | A “To‘plam yaratildi” |
| 2 | 1-sinovdagi to‘plam | Nomini o‘zgartirish | Yangi nom ko‘rinadi | O‘zgardi | A “To‘plam tahrirlandi” |
| 3 | 1-sinovdagi to‘plam | So‘z qo‘shish, ochish, tahrirlash | So‘z saqlanadi va o‘zgaradi | `/words/83` yaratildi va o‘zgardi | A “So‘z yaratildi”, “So‘z tahrirlandi” |
| 4 | To‘plamda so‘z bor | To‘plamni o‘chirish | Rad etiladi | O‘chirilmadi, sababi yozildi | A “So‘zi bor to‘plam o‘chirilmaydi” |
| 5 | So‘zning tarixi yo‘q | So‘zni o‘chirish | Bazadan o‘chadi | O‘chdi | A “Tarixi yo‘q so‘z o‘chirildi” |
| 6 | So‘zning mashq tarixi bor | O‘chirish, keyin qaytarish | Arxivga olinadi va qaytadi | Arxivlandi, qaytarildi | A “Tarixi bor so‘z arxivlanadi” |
| 7 | To‘plam bo‘shagan | To‘plamni o‘chirish | O‘chadi | O‘chdi | A “Bo‘sh to‘plam o‘chirildi” |
| 50 | O‘quvchi kirgan | To‘plamni rasmsiz yaratish, keyin rasm tanlash, keyin ro‘yxatda yo‘q qiymat yuborish | Til rasmi, tanlangan rasm, xato | Yapon tili rasmi chiqdi, “Kafe” ga almashdi, noto‘g‘ri qiymatga 422 | Server javoblari |
| 51 | Sayt yangi oynada ochiladi | Ochish, bo‘limga o‘tish, F5, ekranga bosish, “kam harakat” sozlamasi | Loader 1–2 soniya, faqat ochilishda va F5 da | Taxminan 1,7 soniya, bo‘limlar orasida chiqmadi, bosilganda yopildi, “kam harakat”da chiqmadi | Brauzerda o‘lchandi |
| 52 | Sayt hostingda | 13 sahifani 360, 768 va 1280 pikselda ochish, yopiq fayllarni so‘rash, tokensiz POST | Siljish va xato yo‘q, fayllar yopiq, POST rad etiladi | Siljish va konsol xatosi yo‘q, 403 yoki 404, 419 | https://yodla-f0456.55fh.xyz/ |

## Validatsiya

| № | Boshlang‘ich shart | Qadamlar | Kutilgan natija | Haqiqiy natija | Dalil |
|---|---|---|---|---|---|
| 8 | O‘quvchi kirgan | So‘zni bo‘sh maydon bilan yuborish | Xato, saqlanmaydi | 422, maydon yonida xato | A “Bo‘sh maydon rad etiladi” |
| 9 | To‘plamda shu so‘z bor | O‘sha so‘zni yana qo‘shish | Xato | 422 | A “Takroriy so‘z rad etiladi” |
| 10 | Baza ochiq | SQL orqali yo‘q to‘plamga so‘z va takroriy so‘z yozish | Baza rad etadi | 1452 va 1062 xatolari | A, “ERROR 1452”, “ERROR 1062” |

## Qidiruv

| № | Boshlang‘ich shart | Qadamlar | Kutilgan natija | Haqiqiy natija | Dalil |
|---|---|---|---|---|---|
| 11 | 82 ta so‘z | “suv” deb qidirish | Faqat mos so‘zlar | 2 ta so‘z | A “Qidiruv”, 15-qidiruv-tungi.png |
| 12 | 82 ta so‘z | Ikki filtrni birga tanlash | Ikkalasiga mos so‘zlar | 6 ta so‘z | A “Ikki filtr birga” |
| 13 | 82 ta so‘z | Saralash va 2-sahifaga o‘tish | Tartib va sahifa to‘g‘ri | To‘g‘ri | A “Saralash”, “Sahifalash” |
| 14 | 82 ta so‘z | Yo‘q so‘zni qidirish | Tushunarli bo‘sh natija | Xabar chiqdi | A “Bo‘sh natija xabari” |

## Kirish, rollar, egalik

| № | Boshlang‘ich shart | Qadamlar | Kutilgan natija | Haqiqiy natija | Dalil |
|---|---|---|---|---|---|
| 15 | Hisob bor | Noto‘g‘ri, keyin to‘g‘ri parol | Avval rad, keyin kirish | Kirildi, sessiya ID almashdi | A, 1–2-satrlar |
| 16 | Foydalanuvchi kirgan | Chiqish va eski cookie bilan kabinetni ochish | Ochilmaydi | Kirishga yo‘naltirildi | A “Chiqqandan keyin” |
| 17 | Kirilmagan | Ketma-ket xato parollar | Vaqtincha to‘xtatiladi | 429 | A “Ketma-ket xato parollar” |
| 18 | Hisob bloklangan | To‘g‘ri parol bilan kirish | Rad etiladi | Kirmadi | A “Bloklangan hisob” |
| 19 | O‘quvchi kirgan | Administrator amaliga bevosita POST | Serverda rad | 403 | A “O‘quvchi admin amalini” |
| 20 | O‘quvchi kirgan | Ochiq to‘plam so‘zini o‘zgartirish | Rad | 403 | A “O‘quvchi umumiy so‘zni” |
| 21 | Mehmon | Ro‘yxatdan o‘tishda `role=admin` qo‘shib yuborish | Oddiy rol beriladi | O‘quvchi bo‘ldi | A “Ro‘yxatdan o‘tishda” |
| 22 | Ikkinchi o‘quvchi kirgan | Begona shaxsiy to‘plam, so‘z, fayl, mashqni ochish | Ochilmaydi | 404 | A “Begona …” satrlari |
| 23 | Ikkinchi o‘quvchi kirgan | Begona to‘plamni o‘zgartirish | O‘zgarmaydi | 403 | A “Begona to‘plam o‘zgarmaydi” |

## Web xavfsizligi

| № | Boshlang‘ich shart | Qadamlar | Kutilgan natija | Haqiqiy natija | Dalil |
|---|---|---|---|---|---|
| 24 | O‘quvchi kirgan | CSRF tokensiz POST | Rad | 419 | A “Tokensiz so‘rov” |
| 25 | So‘zlar sahifasi | Qidiruvga SQLga o‘xshash matn | Oddiy matn deb qaraladi | Xato va ortiqcha natija yo‘q | A “SQLga o‘xshash” |
| 26 | O‘quvchi kirgan | So‘z tarjimasiga `<script>` yozish | Kod bajarilmaydi | Matn bo‘lib chiqdi | A “Skript oddiy matn” |
| 27 | O‘quvchi kirgan | O‘chirish manzilini GET bilan ochish | O‘chirilmaydi | 405 | A “GET orqali” |
| 28 | — | Yo‘q manzilni ochish | 404 sahifa | 404 | 08-404.png |

## Fayllar

| № | Boshlang‘ich shart | Qadamlar | Kutilgan natija | Haqiqiy natija | Dalil |
|---|---|---|---|---|---|
| 29 | To‘plam egasi kirgan | PNG, PDF, MP4 yuklash | Uchalasi saqlanadi | Saqlandi | A “Yuklanadi”, 06-fayllar-1280.png |
| 30 | To‘plam egasi kirgan | 2 MB dan katta rasm, `.php`, mazmuni soxta rasm | Rad etiladi | Har biriga sababi yozildi | A “Rad etiladi” |
| 31 | Rasm biriktirilgan | Rasmni almashtirish | Eskisi diskdan o‘chadi | Bitta yangi fayl qoldi | A “Almashtirish” |
| 32 | Rasm biriktirilgan | Faylni olib tashlash | Bazada ham, diskda ham yo‘q | Ikkalasida yo‘q | A “Olib tashlash” |

## Pochta va eksport

| № | Boshlang‘ich shart | Qadamlar | Kutilgan natija | Haqiqiy natija | Dalil |
|---|---|---|---|---|---|
| 33 | Test pochta yoqilgan | Aloqa formasini yuborish | Xat test qutisiga tushadi | `mail_status = sent`, xat fayli bor | A “Xabar saqlandi” |
| 34 | Test pochta o‘chiq | Aloqa formasini yuborish | Xabar bazada qoladi | `mail_status = failed`, xato: “SMTP serverga ulanib bo‘lmadi (10061)”, xabar saqlangan | Baza natijasi |
| 35 | Filtr tanlangan | CSV yuklash | Faqat filtrga mos satrlar, UTF-8 | 10 satr, o‘zbekcha harflar to‘g‘ri | A “CSV filtrga mos” |
| 36 | So‘z `=` bilan boshlanadi | CSV yuklash | Formula bajarilmaydi | Oddiy matn bo‘lib yozildi | A “CSV: formula” |

## Asosiy jarayon

| № | Boshlang‘ich shart | Qadamlar | Kutilgan natija | Haqiqiy natija | Dalil |
|---|---|---|---|---|---|
| 37 | Yangi so‘z | To‘g‘ri, keyin noto‘g‘ri javob | Sana hisoblanadi, xatoda unutish soni oshadi | Keyingi sana ertaga, unutish soni oshdi | A “To‘g‘ri javob”, “Noto‘g‘ri javob” |
| 38 | Mashq yakunlangan | Yana javob yuborish | Rad | Hisoblanmadi | A “Yakunlangan mashqqa” |
| 39 | Faol mashq | Bitta javobni 3 marta bir vaqtda yuborish | Bir marta hisoblanadi | 1 ta hisoblandi | A “Uch marta” |
| 40 | Apache, 8 ta sessiya | 8 ta parallel “boshlash” va 8 ta parallel javob | 1 ta mashq, 1 ta javob | 1 ta mashq ochildi, 1 ta javob hisoblandi | Baza natijasi |

## Interfeys

| № | Boshlang‘ich shart | Qadamlar | Kutilgan natija | Haqiqiy natija | Dalil |
|---|---|---|---|---|---|
| 41 | O‘quvchi kirgan | 18 ta sahifani, administrator bilan yana 6 tasini 360 px da ochish | Yon tomonga siljimaydi | Siljish yo‘q | 11–14-rasmlar |
| 42 | O‘quvchi kirgan | O‘sha 24 ta sahifani 768 px da ochish | Yon tomonga siljimaydi | Siljish yo‘q | 09–10-rasmlar |
| 43 | — | O‘sha 24 ta sahifani 1280 px da ochish | Yon tomonga siljimaydi | Siljish yo‘q | 01–07, 16-rasmlar |
| 44 | Faol kartochka mashqi | Faqat klaviatura: bo‘sh joy, keyin 3 | Javob ochiladi, baho yuboriladi | Javob qabul qilindi, 2-savol chiqdi | 14-mashq-360.png (savol ko‘rinishi) |
| 45 | JavaScript o‘chirilgan | Kirish, qidirish, mashqda javob berish | Ishlaydi | Uchalasi bajarildi | Brauzer natijasi |
| 46 | Chrome | 4 ta bo‘limni ketma-ket ochish | Konsolda xato yo‘q | Xato yo‘q | Brauzer natijasi |

## Joylashtirish

| № | Boshlang‘ich shart | Qadamlar | Kutilgan natija | Haqiqiy natija | Dalil |
|---|---|---|---|---|---|
| 47 | Apache, sayt `/yodla` papkasida | Sahifalar, keyin `config/`, `database/`, `app/`, `storage/` fayllarini ochish | Sayt ochiladi, yopiq fayllar ochilmaydi | 200 va 403 | Server javoblari |
| 48 | To‘ldirilgan baza | `mysqldump`, yangi bazaga tiklash, `CHECKSUM TABLE` bilan solishtirish | Jadvallar bir xil | 9 ta jadvalning yig‘indisi mos keldi | Baza natijasi |
| 49 | Sayt tarmoqda ochiq | Telefondan ochish va mashq bajarish | Ishlaydi | **Hali bajarilmagan** | Bajarilgach rasm qo‘shiladi |

## Sinovda topilib tuzatilgan kamchiliklar

| Kamchilik | Tuzatish |
|---|---|
| Qidiruv belgisi maydon matni ustiga chiqib qolgan | Maydonning chap bo‘sh joyi kengaytirildi |
| Telefonda baholash tugmalari pastki menyu ostida qolgan | Mashq vaqtida menyu yashiriladi, tugmalar bir qatorga joylandi |
| 768 px da jadvaldagi so‘z o‘rtasidan bo‘lingan | So‘zni bo‘lish qoidasi o‘zgartirildi |
| Sahifa almashganda Chrome konsolida xato chiqqan | Skript sahifa ko‘rsatilishidan oldin yuklanadi |

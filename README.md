# DETIMART.UZ

O'zbekiston bo'ylab bolalar kiyim-kechaklari va parfimeriya mahsulotlarini sotishga mo'ljallangan zamonaviy e-commerce platformasi.

## Loyiha maqsadi

- Zamonaviy, yuqori unumdor va SEO-optimallashgan onlayn do'kon.
- Modulli arxitektura — har bir biznes domeni (Mahsulot, Buyurtma, Ombor va h.k.) alohida rivojlanadi.
- Mijozlar uchun: qidiruv, filtrlash, savat, wishlist, compare, buyurtmalar tarixi, shaxsiy kabinet.
- Admin uchun: RBAC, mahsulot/ombor/buyurtma boshqaruvi, banner, blog, promo kodlar, hisobotlar.
- Kelajakda API va mobil ilovalarni qo'llab-quvvatlash.

To'liq biznes va texnik talablar `.claude/skill/detimart-skill.md` faylida keltirilgan — loyihaning asosiy texnik yo'riqnomasi shu hujjat hisoblanadi.

## Texnologiyalar

| Qatlam | Texnologiya |
|---|---|
| Backend | PHP 8.3 + Yii2 Advanced |
| Frontend | Yii2 View + Bootstrap 5 + Alpine.js |
| Ma'lumotlar bazasi | MySQL (InnoDB, UTF8MB4) |
| Cache / Session / Queue | Redis |
| Navbat (Queue) | Yii2 Queue (redis driver) |
| Server | Ubuntu + Nginx + PHP-FPM |

## Arxitektura

```
Controller
    ↓
Service        — biznes mantiq
    ↓
Repository     — ma'lumotlar bazasi bilan ishlash
    ↓
ActiveRecord
```

Controller'larda biznes logika yozilmaydi — barcha mantiq `Service` qatlamida, ma'lumotlar bazasi bilan ishlash faqat `Repository` orqali amalga oshiriladi (SOLID / DRY / KISS).

## Papka strukturasi

```
backend/                  admin panel (Yii2 web application)
frontend/                 mijozlarga mo'ljallangan sayt (Yii2 web application)
console/                  konsol buyruqlari va migratsiyalar
common/                   backend va frontend uchun umumiy qatlam
    config/                umumiy konfiguratsiyalar
    models/                umumiy ActiveRecord modellari
    modules/               biznes-domen modullari (Product, Order, Warehouse ...)
    services/              biznes mantiq (Service qatlami)
    repositories/          ma'lumotlar bazasi bilan ishlash (Repository qatlami)
    contracts/             interfeyslar (masalan, RepositoryInterface)
    dto/                   Data Transfer Object'lar (Checkout, Payment, Import/Export)
    events/                domen hodisalari (OrderCreated, PaymentSuccess ...)
    listeners/              event listener'lar (SMS, Telegram, Email, Audit Log)
    jobs/                   Redis Queue vazifalari (SMS, Excel, rasm optimizatsiyasi ...)
    helpers/                yordamchi funksiyalar
    mail/                   e-mail view fayllari
vendor/                   Composer paketlari
environments/             muhitga (Development/Production) bog'liq konfiguratsiya shablonlari
```

## O'rnatish

Talablar: PHP `>=8.2` (loyiha PHP 8.3'da ishlaydi), Composer, MySQL, Redis.

```bash
composer install
```

Muhitni ishga tayyorlash (Development):

```bash
php init --env=Development --overwrite=All
```

### Ma'lumotlar bazasi

`common/config/main-local.php` faylida haqiqiy ulanish ma'lumotlarini kiriting:

```php
'db' => [
    'class' => \yii\db\Connection::class,
    'dsn' => 'mysql:host=localhost;dbname=detimart_db',
    'username' => 'root',
    'password' => '...',
    'charset' => 'utf8mb4',
],
```

Migratsiyalarni bajarish:

```bash
php yii migrate
```

### Redis va Queue

Redis komponenti (`cache`, `queue`) ulanish parametrlari `common/config/params.php` dagi `redis.*` kalitlaridan olinadi, muhitga xos qiymatlar (parol va h.k.) `common/config/params-local.php` orqali override qilinadi (bu fayl gitignore qilingan).

Navbat vazifalarini fon rejimida ishga tushirish:

```bash
php yii queue/listen
```

Navbat holatini tekshirish:

```bash
php yii queue/info
```

Sayt quyidagi manzillar orqali ochiladi (loyiha ildizi web root ostida bo'lsa):

```
http://localhost/detimart/frontend/web/
http://localhost/detimart/backend/web/
```

## Testlash

Testlar `frontend/tests`, `backend/tests` va `common/tests` papkalarida joylashgan, [Codeception](https://codeception.com/) asosida yozilgan.

```bash
composer tests
```

## Kodlash standartlari

- PSR-12, PSR-4, Composer Autoload.
- Yangi klasslarda `declare(strict_types=1);`, Type Hint va Return Type majburiy.
- Har bir yangi funksiya uchun validatsiya va loglash hisobga olinadi.
- Zarur joylarda Queue va Redis ishlatiladi.
- RBAC va xavfsizlik talablari (CSRF, XSS, SQL Injection himoyasi, 2FA) buzilmaydi.

Batafsil qoidalar, roadmap (MVP → V1 → V2 → V3) va checklistlar uchun `.claude/skill/detimart-skill.md` fayliga qarang.

## Git strategiyasi

Branch'lar: `main`, `develop`, `feature/*`, `hotfix/*`, `release/*`.

Commit turlari: `feat:`, `fix:`, `refactor:`, `docs:`, `style:`, `perf:`, `test:`, `chore:`, `build:`, `ci:`.

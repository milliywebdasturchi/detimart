---
name: DETIMART
description: DETIMART.UZ — O'zbekiston bo'ylab bolalar kiyim-kechaklari va parfimeriya mahsulotlarini sotishga mo'ljallangan zamonaviy e-commerce platformasi.
version: 1.0.0
---

# 1-qism — Project Foundation

## 1. Project Vision
DETIMART.UZ — O'zbekiston bo'ylab bolalar kiyim-kechaklari va parfimeriya mahsulotlarini sotishga mo'ljallangan zamonaviy e-commerce platformasi.

### Asosiy maqsad
- Zamonaviy onlayn do'kon yaratish.
- Yuqori unumdorlik va SEO.
- Modulli arxitektura.
- Kelajakda API va mobil ilovalarni qo'llab-quvvatlash.

## 2. Business Goals

- Mahsulotlarni onlayn sotish.
- Buyurtmalarni boshqarish.
- Ombor hisobi.
- To'lov integratsiyalari.
- O'zbekiston bo'ylab yetkazib berish.

## 3. Functional Requirements

### Mijoz
- Telefon + SMS yoki Telegram orqali ro'yxatdan o'tish.
- Mahsulotlarni qidirish.
- Filtrlash.
- Savat.
- Buyurtma berish.
- Shaxsiy kabinet.
- Wishlist.
- Compare.
- Buyurtmalar tarixi.

### Admin
- RBAC.
- Mahsulot boshqaruvi.
- Buyurtmalar.
- Ombor.
- Banner.
- Blog.
- Promo kodlar.
- Hisobotlar.

## 4. Non Functional Requirements

- PHP 8.3
- Yii2 Advanced
- Bootstrap 5
- Alpine.js
- Redis
- MySQL
- Nginx + PHP-FPM
- Ubuntu Server
- Modulli arxitektura
- SEO First
- Mobile First

## 5. Technology Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3 + Yii2 Advanced |
| Frontend | Yii2 View + Bootstrap 5 + Alpine.js |
| Database | MySQL |
| Cache | Redis |
| Queue | Yii2 Queue |
| Server | Ubuntu + Nginx + PHP-FPM |

## 6. High Level Architecture

Browser
↓
Nginx
↓
Yii2 Application
↓
Service Layer
↓
Repository Layer
↓
MySQL

Kelajakda API moduli qo'shilishi rejalashtiriladi.


# 2-qism — Business Modules

## Authentication
- Telefon + SMS OTP
- Telegram Login
- Admin: Login + Parol + Telegram + TOTP
- RBAC

## Customer
- Profil
- Buyurtmalar tarixi
- Wishlist
- Compare
- Bir nechta manzil
- Bildirishnomalar

## Product
- Ko'p kategoriya
- Variantlar: Rang, O'lcham, Yosh, Fasl, Material
- Variant narxi
- Variant ombori
- Variant rasmlari
- SEO maydonlari
- HTML tavsif

## Category
- Cheksiz daraxt
- SEO
- Banner

## Brand
- Logo
- Tavsif
- SEO

## Warehouse
- Kirim
- Chiqim
- Ombor qoldig'i
- Narx tarixi
- Excel import/export

## Order
Jarayon:
Mahsulot → Savat → Manzil → To'lov → Tasdiqlash → Buyurtma

Statuslar:
- Yangi
- To'lov kutilmoqda
- Tasdiqlandi
- Tayyorlanmoqda
- Jo'natildi
- Yetkazildi
- Bekor qilindi
- Qaytarildi

## Payment
- Click
- Payme
- Paynet
- Naqd

Payment Provider interfeysi orqali modulli integratsiya.

## Delivery
- Ichki kuryer
- Kelajakda BTS/Fargo integratsiyasi
- Pickup va Courier rejimlari

# 3-qism — Technical Specification

## Database Design Principles

### Asosiy tamoyillar
- MySQL asosiy MBBT
- UTF8MB4 kodlash
- InnoDB storage engine
- Foreign Key cheklovlari
- Index va Composite Indexlardan foydalanish
- Soft Delete (zarur jadvallar uchun)
- created_at, updated_at, created_by, updated_by maydonlari

## Folder Structure

```
backend/
frontend/
common/
console/
modules/
services/
repositories/
contracts/
dto/
jobs/
events/
listeners/
helpers/
```

## Queue

Texnologiya:
- Yii2 Queue
- Redis

Queue vazifalari:
- SMS yuborish
- Telegram yuborish
- Email yuborish
- Excel Import/Export
- Rasm optimizatsiyasi
- Backup
- Sitemap yaratish

## Redis

Redis quyidagilar uchun ishlatiladi:

- Session
- Cache
- OTP
- Queue
- Rate Limit
- Search Cache

## Cron Jobs

- Backup
- Flash Sale boshqaruvi
- Promo kod muddatini tekshirish
- Sitemap yangilash
- Ombor nazorati
- Cache tozalash

## Logging

Majburiy loglar:

- Login History
- Admin Audit Log
- Error Log
- Payment Log

Qo'shimcha:

- Order History
- Price History
- Queue Log

## Security

- HTTPS
- CSRF Protection
- XSS Protection
- SQL Injection himoyasi
- 2FA (Telegram + TOTP)
- Login Rate Limiting
- .env orqali maxfiy ma'lumotlar
- Cloud Database Backup

## SEO

Har bir mahsulot uchun:

- SEO Title
- SEO Description
- Keywords
- Canonical URL
- OpenGraph
- JSON-LD Product Schema

URL:

/{gender}/{category}/{product-slug}

## Performance

- Redis Cache
- Lazy Loading Images
- Image Compression
- Pagination
- Query Optimization
- CDN tayyor Storage Driver

## Monitoring

- Queue Monitoring
- Error Monitoring
- Health Check
- Audit Monitoring

# 4-qism — Development Standards

## Yii2 Coding Standards

- Yii2 Advanced Template + Modules
- Har bir biznes domeni alohida modul
- Thin Controller, Fat Service emas — biznes mantiq `Service` qatlamida
- Database bilan ishlash `Repository` orqali
- FormModel validatsiya uchun
- RBAC barcha admin modullarda

## PHP Coding Standards

- PHP 8.3
- PSR-12
- PSR-4
- Composer Autoload
- `declare(strict_types=1);` yangi klasslarda
- Type Hint va Return Type majburiy

## Architecture Principles

### SOLID
- Single Responsibility
- Open/Closed
- Liskov Substitution
- Interface Segregation
- Dependency Inversion

### DRY
Kod takrorlanmasin.

### KISS
Yechim sodda va tushunarli bo'lsin.

## Layered Architecture

```
Controller
    ↓
Service
    ↓
Repository
    ↓
ActiveRecord
```

## DTO

DTO quyidagi holatlarda ishlatiladi:

- Checkout
- Payment
- API (kelajakda)
- Import / Export

## Events & Listeners

Misollar:

- OrderCreated
- PaymentSuccess
- OrderDelivered
- ProductOutOfStock

Listenerlar:

- SMS
- Telegram
- Email
- Audit Log
- Queue

## Exception Handling

- DomainException
- ValidationException
- PaymentException
- NotFoundException

Barcha xatolar markazlashgan Error Handler orqali qayta ishlanadi.

## Validation Strategy

- Frontend Validation
- Backend Validation
- Database Constraint
- Business Rule Validation

## Git Strategy

Branches:

- main
- develop
- feature/*
- hotfix/*
- release/*

## Commit Convention

- feat:
- fix:
- refactor:
- docs:
- style:
- perf:
- test:
- chore:
- build:
- ci:

## Versioning

Semantic Versioning:

- v1.0.0
- v1.1.0
- v1.1.1

## Deployment Strategy

Boshlanishida:
- Git
- Manual Deploy

Kelajakda:
- GitHub Actions
- GitLab CI/CD
- Docker

## Development Workflow

1. Issue
2. Feature Branch
3. Development
4. Code Review
5. Merge develop
6. Release
7. Production

## Documentation

Majburiy hujjatlar:

- README.md
- CHANGELOG.md
- INSTALL.md
- API.md
- web_loyiha.md

## Developer Checklist

- Kod PSR-12 ga mos
- Migration yozilgan
- Validation mavjud
- Log yoziladi
- Queue kerak bo'lsa ishlatiladi
- SEO maydonlari tekshirilgan
- Xavfsizlik tekshirilgan
- Performance ko'rib chiqilgan


# 5-qism — AI Development Rules, Roadmap va Checklists

## AI Development Rules

AI yordamchilari (Claude Code, ChatGPT, Gemini, Cursor, GitHub Copilot) quyidagi qoidalarga amal qilishi kerak:

- Yii2 Advanced + Modules arxitekturasini buzmaslik.
- Controller'larda biznes logika yozmaslik.
- Service + Repository qatlamidan foydalanish.
- PSR-12 va PSR-4 standartlariga amal qilish.
- Mavjud kod uslubini saqlash.
- Har bir yangi funksiya uchun validatsiya va loglashni hisobga olish.
- Zarur joylarda Queue va Redis ishlatish.
- RBAC va xavfsizlik talablarini buzmaslik.

## Prompt Guide

Kod yaratishda AI quyidagilarni hisobga oladi:

- Modul nomi
- Maqsad
- Database jadvali
- Service
- Repository
- Migration
- Validation
- Logging
- Queue
- SEO

## Roadmap

### MVP
- Authentication
- Product
- Category
- Brand
- Cart
- Order
- Payment
- Customer Cabinet
- Admin Panel

### V1
- Blog
- Reviews
- Discounts
- Banner
- Notifications

### V2
- Delivery Integrations
- Advanced Reports
- Analytics
- API
- Mobile App Support

### V3
- AI Recommendation
- Multi Currency
- Multi Warehouse
- Marketplace Integrations

## Performance Checklist

- Redis Cache
- Optimized SQL
- Pagination
- Image Compression
- Lazy Loading
- Queue for heavy jobs

## Security Checklist

- HTTPS
- CSRF
- XSS Protection
- 2FA
- Rate Limiting
- Audit Log
- Backup
- .env Secrets

## Production Checklist

- APP_DEBUG=false
- HTTPS enabled
- Redis enabled
- Queue workers running
- Cron configured
- Backups enabled
- Error logging enabled
- SEO sitemap generated

## Release Checklist

- Version updated
- CHANGELOG updated
- Database migrations checked
- Manual smoke testing
- Backup before release

## Future Expansion

- Mobile applications
- Elasticsearch/OpenSearch
- Cloud Storage
- BI Dashboard
- Loyalty Program
- AI Search

## Final Principles

DETIMART.UZ quyidagi tamoyillar asosida rivojlantiriladi:

- Modularity
- Scalability
- Security
- Performance
- Maintainability
- Clean Code
- SEO First
- Mobile First
- API Ready

Ushbu hujjat DETIMART.UZ loyihasi uchun asosiy texnik yo'riqnoma hisoblanadi.
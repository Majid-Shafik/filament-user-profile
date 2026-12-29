# Filament User Profile (ملف المستخدم)

[![Latest Version on Packagist](https://img.shields.io/packagist/v/majid-shafik/filament-user-profile.svg?style=flat-square)](https://packagist.org/packages/majid-shafik/filament-user-profile)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)

حزمة مرنة وقابلة للتوسعة لصفحة **الملف الشخصي** في **Filament 4 و 5** (Laravel 12 و 13) بتخطيط **9 / 3** احترافي، من تطوير **ماجد شفيق (MajidSoft)** — تدعم العربية والإنجليزية (RTL/LTR)، رفع الصورة الشخصية، بطاقة حالة الحساب، التكامل التلقائي مع **سياسة كلمات المرور** وقسم **المصادقة الثنائية (2FA)** القابل للطي.

![Filament User Profile](https://raw.githubusercontent.com/Majid-Shafik/filament-user-profile/main/art/banner.png)

---

## المزايا الرئيسية

- **تخطيط 9 / 3 متجاوب:** عمود رئيسي واسع (`9`) للبيانات الأساسية والأمان والتبويبات، وعمود جانبي أنيق (`3`) للصورة الشخصية وحالة الحساب.
- **مرونة كاملة (Zero-Assumption):**
  - إذا لم تكن **المصادقة الثنائية (2FA)** مفعلة في اللوحة، يختفي قسمها تلقائياً بدون أي أخطاء.
  - إذا كانت حزمة `majid-shafik/filament-password-policy` مثبتة، يستخدم الباكج `PasswordInput` و`PasswordPolicy::changePassword()` تلقائياً، وإلا يستخدم حقول Filament الافتراضية.
  - يفحص وجود الأعمدة الاختيارية (`phone`, `profile_photo_path`, `is_active`, `created_at`) قبل عرضها.
- **نقاط توسعة لكل نظام:**
  - `->extraProfileFields(fn ($user) => [...])` لإضافة حقول مثل الرقم الوظيفي أو رقم MIS.
  - `->infoTabs(fn ($user) => [...])` لإضافة تبويبات (مثل الأدوار، الفروع، الوحدات، أو الكليات والأقسام).
  - `->extraSections(fn ($user) => [...])` لإضافة أقسام أو جداول Livewire (مثل آخر 10 عمليات تسجيل دخول).
  - `->extraSidebarSections(fn ($user) => [...])` لإضافة بطاقات في العمود الجانبي.

---

## التثبيت

```bash
composer require majid-shafik/filament-user-profile
```

سجّل البلجن في `AdminPanelProvider.php`:

```php
use MajidShafik\FilamentUserProfile\UserProfilePlugin;

->plugin(
    UserProfilePlugin::make()
)
```

---

## الترخيص

MIT — تصميم وتطوير **MajidSoft** ([ماجد شفيق](https://github.com/Majid-Shafik)).

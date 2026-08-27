# پروپوزال جامع طراحی و توسعه

## پلتفرم SaaS مدیریت خیریه‌ها، خیرین، طرح‌ها، خدمات و مشارکت‌های مردمی

**نسخه:** 1.0
**نوع محصول:** Multi-Tenant SaaS Platform
**Backend:** Laravel + PHP
**Database:** MySQL
**Frontend:** Bootstrap + jQuery + Blade + SCSS
**معماری:** Modular SaaS / Micro-System Ready
**مدل امنیتی:** Zero-Trust + OWASP ASVS Level 2
**زبان اصلی:** فارسی / RTL
**Tenant اولیه:** خیریه دارالکرم
**قابلیت توسعه:** Subdomain، Custom Domain، CRM، VoIP، Accounting، Automation و سایر Micro-Systemها

---

# 1. چشم‌انداز محصول

هدف، ساخت یک «سایت خیریه» نیست؛ بلکه ایجاد یک **زیرساخت جامع SaaS برای راه‌اندازی و مدیریت تعداد نامحدودی خیریه** است.

هر خیریه پس از ایجاد در سامانه باید بتواند مانند یک مجموعه کاملاً مستقل فعالیت کند و دارای موارد زیر باشد:

* وب‌سایت اختصاصی
* لوگو و هویت بصری اختصاصی
* صفحات اختصاصی
* دامنه یا زیردامنه اختصاصی
* طرح‌ها و پویش‌های مستقل
* خیرین مستقل
* کاربران و کارکنان مستقل
* پرداخت‌های مستقل
* درگاه پرداخت مستقل
* تنظیمات پیامکی مستقل
* محتوای مستقل
* فایل‌ها و رسانه‌های مستقل
* گزارش‌های مالی مستقل
* نقش‌ها و دسترسی‌های مستقل
* ماژول‌های فعال متفاوت
* تنظیمات امنیتی مستقل
* گزارش فعالیت مستقل
* داشبورد مستقل

به‌عنوان نمونه:

```text
platform.ir
darolkaram.platform.ir
mehr.platform.ir
omid.platform.ir
```

و در مرحله بعد:

```text
www.darolkaram.ir
www.charity-mehr.ir
```

بدون آنکه کاربر نهایی متوجه شود سایت از یک پلتفرم مشترک استفاده می‌کند.

---

# 2. اصل اساسی معماری

معماری پیشنهادی:

## Modular Multi-Tenant SaaS + Micro-System Ready Architecture

در نسخه اولیه از ایجاد ده‌ها Microservice شبکه‌ای مستقل پرهیز می‌شود؛ زیرا چنین معماری‌ای در شروع باعث افزایش قابل‌توجه:

* پیچیدگی DevOps
* مصرف منابع سرور
* سطح حمله
* خطاهای شبکه
* نگهداری
* مانیتورینگ
* هزینه توسعه

خواهد شد.

در عوض، سیستم از ابتدا به شکل **Modular Monolith با مرزهای Domain کاملاً مستقل** ساخته می‌شود.

برای مثال:

```text
Modules/
├── Core/
├── Tenancy/
├── Identity/
├── Charity/
├── CMS/
├── PageBuilder/
├── Campaigns/
├── Donations/
├── Payments/
├── Donors/
├── Beneficiaries/
├── Services/
├── DignityWall/
├── Volunteers/
├── Notifications/
├── Reports/
├── Transparency/
├── CRM/
├── CallCenter/
├── VoIP/
├── Accounting/
└── Automation/
```

هر قسمت یک **Micro-System** محسوب می‌شود.

هر Micro-System دارای اجزای مستقل خود خواهد بود:

```text
Routes
Controllers
Services
Models
Repositories
Policies
Permissions
Events
Listeners
Jobs
Migrations
Views
API
Configuration
Health Check
Feature Flags
```

بنابراین در آینده CRM یا VoIP می‌تواند بدون بازنویسی سامانه به سرویس مستقل تبدیل شود.

---

# 3. سیستم فعال‌سازی Micro-System برای هر خیریه

برای هر Tenant جدولی مشابه زیر وجود خواهد داشت:

```text
tenant_modules
```

برای مثال:

| Micro-System         | دارالکرم | خیریه مهر | خیریه امید |
| -------------------- | -------- | --------- | ---------- |
| CMS                  | فعال     | فعال      | فعال       |
| Donations            | فعال     | فعال      | فعال       |
| Campaigns            | فعال     | فعال      | غیرفعال    |
| Dignity Wall         | فعال     | غیرفعال   | فعال       |
| Services Marketplace | فعال     | فعال      | فعال       |
| CRM Advanced         | غیرفعال  | فعال      | غیرفعال    |
| Call Center          | فعال     | غیرفعال   | غیرفعال    |
| VoIP                 | غیرفعال  | غیرفعال   | فعال       |
| Accounting           | غیرفعال  | فعال      | فعال       |

مدیر کل SaaS می‌تواند Micro-Systemها را برای هر خیریه روشن یا خاموش کند.

خاموش شدن یک ماژول باید:

* منوی آن را حذف کند.
* Routeهای آن را برای Tenant مسدود کند.
* APIهای آن را مسدود کند.
* Jobهای مربوطه را اجرا نکند.
* Permissionهای آن را نادیده بگیرد.
* اطلاعات قبلی را حذف نکند.

---

# 4. معماری Multi-Tenant

برای اطلاعات حساس خیریه‌ها پیشنهاد اصلی معماری **Hybrid Database-per-Tenant** است.

## Landlord Database

یک دیتابیس مرکزی فقط اطلاعات پلتفرم را نگهداری می‌کند:

```text
tenants
tenant_domains
plans
tenant_modules
subscriptions
platform_users
platform_settings
tenant_health
tenant_usage
system_logs
```

## Tenant Database

هر خیریه دیتابیس عملیاتی خود را خواهد داشت.

نمونه:

```text
charity_darolkaram
charity_mehr
charity_omid
```

این طراحی نسبت به قراردادن تمام خیریه‌ها در یک دیتابیس و افزودن `tenant_id` به همه رکوردها، جداسازی امنیتی قوی‌تری ایجاد می‌کند.

مزایای مهم:

* کاهش احتمال نشت اطلاعات بین خیریه‌ها
* Backup مستقل
* Restore مستقل
* Export کامل یک خیریه
* انتقال ساده یک خیریه به سرور مستقل
* امکان میزبانی اختصاصی Tenantهای بزرگ
* امکان حذف کامل Tenant
* مقیاس‌پذیری بهتر
* تسهیل استقلال آینده خیریه

---

# 5. Tenant Provisioning

ایجاد خیریه جدید از Super Admin به‌صورت Wizard انجام می‌شود.

مدیر کل موارد زیر را تعیین می‌کند:

1. نام خیریه
2. Slug
3. لوگو
4. مدیر خیریه
5. شماره تلفن مدیر
6. زیردامنه
7. قالب
8. ماژول‌های فعال
9. محدودیت فضای ذخیره‌سازی
10. تعداد کاربران مجاز
11. تنظیمات درگاه
12. تنظیمات پیامک
13. وضعیت Tenant

پس از تأیید، سیستم به‌صورت خودکار:

```text
Create Tenant
↓
Create Database
↓
Run Migrations
↓
Seed Default Settings
↓
Create Admin
↓
Create Storage
↓
Configure Domain
↓
Install Default Pages
↓
Install Theme
↓
Enable Modules
↓
Tenant Ready
```

را انجام می‌دهد.

---

# 6. دامنه و زیردامنه اختصاصی

سیستم سه حالت خواهد داشت.

## حالت اول: زیردامنه SaaS

```text
darolkaram.platform.ir
```

## حالت دوم: دامنه مستقل

```text
darolkaram.ir
```

## حالت سوم: چند دامنه

برای مثال:

```text
darolkaram.ir
darolkaram.com
```

می‌توانند به یک Tenant متصل شوند.

هر دامنه دارای:

* SSL مستقل
* وضعیت تأیید DNS
* دامنه اصلی
* Redirect دامنه‌های جانبی
* Canonical URL
* تنظیمات SEO

خواهد بود.

---

# 7. استقلال ظاهری کامل خیریه‌ها

کاربران عمومی نباید الزاماً متوجه شوند که خیریه عضو یک SaaS است.

برای هر خیریه قابل تنظیم است:

* Logo
* Favicon
* رنگ اصلی
* رنگ مکمل
* Background
* فونت
* Header
* Footer
* منو
* اطلاعات تماس
* شبکه اجتماعی
* صفحات
* SEO
* تصاویر
* Template
* CSS Variables
* Homepage Layout

حتی عبارت Powered by نیز باید توسط Super Admin قابل فعال یا غیرفعال‌کردن باشد.

---

# 8. Landing Page Builder اختصاصی

یکی از مهم‌ترین Micro-Systemهای محصول:

# Charity Page Builder

مدیر خیریه بدون کدنویسی می‌تواند صفحات مختلف بسازد.

ساختار هر صفحه:

```text
Page
 └── Sections
      └── Rows
           └── Widgets
```

هر Widget دارای تنظیمات مستقل است.

---

# 9. ویجت‌های Page Builder

نسخه اولیه حداقل شامل ویجت‌های زیر خواهد بود.

### Hero

* تصویر
* ویدئو
* عنوان
* توضیح
* CTA
* چند اسلاید

### Campaign Grid

نمایش طرح‌ها بر اساس:

* جدیدترین
* محبوب‌ترین
* نزدیک به تکمیل
* دسته‌بندی
* انتخاب دستی

### Campaign Slider

### Donation Box

### Quick Donation

### Service Marketplace

### Service Categories

### Dignity Wall

### Statistics

مثلاً:

```text
1,250 خیر
42 طرح اجراشده
320 خانواده
18 میلیارد ریال کمک
```

### Transparency Reports

### News

### Gallery

### Video

### FAQ

### Testimonials

بدون افشای اطلاعات مددجویان.

### Countdown

### Progress Bar

### Volunteers

### Professional Donation

### Contact Form

### Maps

### Custom Content

### HTML Widget

HTML سفارشی باید Sanitized باشد و امکان اجرای JavaScript دلخواه توسط مدیر Tenant به‌صورت پیش‌فرض وجود نداشته باشد.

این محدودیت یک کنترل امنیتی مهم است.

---

# 10. CMS داخلی

سیستم دارای CMS سبک و مستقل از WordPress خواهد بود.

قابل مدیریت:

* صفحات
* نوشته‌ها
* اخبار
* دسته‌بندی
* FAQ
* گزارش‌ها
* تصاویر
* فایل‌ها
* ویدئوها
* مجوزها
* بنرها
* منو
* لینک‌ها
* Redirectها
* Meta Title
* Meta Description
* OpenGraph
* Sitemap
* Robots
* Schema.org

وضعیت محتوا:

```text
Draft
Review
Scheduled
Published
Archived
```

---

# 11. سامانه طرح‌ها و پویش‌ها

هر خیریه می‌تواند تعداد نامحدودی Campaign ایجاد کند.

اطلاعات:

* عنوان
* Slug
* دسته‌بندی
* تصویر
* گالری
* ویدئو
* توضیح کوتاه
* توضیح کامل
* مبلغ هدف
* مبلغ جمع‌آوری‌شده
* تعداد مشارکت‌کننده
* تاریخ شروع
* تاریخ پایان
* حداقل کمک
* مبالغ پیشنهادی
* مبلغ دلخواه
* گزارش پیشرفت
* FAQ
* فایل گزارش
* وضعیت
* SEO

وضعیت‌ها:

```text
Draft
Pending
Active
Paused
Completed
Expired
Archived
```

---

# 12. مدل مشارکت خیر

یک خیر صرفاً پرداخت‌کننده پول نیست.

سه نوع مشارکت اصلی تعریف می‌شود:

## کمک مالی

مثلاً:

```text
500,000 تومان
```

## کمک کالایی

مثلاً:

```text
یخچال
لپ‌تاپ
لباس
جهیزیه
ویلچر
```

## کمک خدماتی

مثلاً:

```text
پزشکی
دندانپزشکی
روانشناسی
وکالت
تدریس
حمل‌ونقل
تعمیرات
طراحی سایت
حسابداری
ساختمان
عکاسی
تولید محتوا
```

این مدل باعث می‌شود پلتفرم از یک «درگاه پرداخت خیریه» به **شبکه مشارکت اجتماعی** تبدیل شود.

---

# 13. بازار خدمات خیریه

این قسمت مشابه منطق «دیوار» طراحی می‌شود، اما نه برای تجارت عمومی؛ بلکه برای اتصال:

```text
نیاز
↔
خدمت
↔
خیر
↔
خیریه
```

نام پیشنهادی:

# دیوار خدمت

یا:

# بازار نیکوکاری

---

# 14. آگهی ارائه خدمت

کاربر می‌تواند اعلام کند:

> من ماهانه 5 ساعت مشاوره حقوقی رایگان ارائه می‌کنم.

اطلاعات آگهی:

* عنوان
* دسته
* توضیح
* شهر
* استان
* حضوری/آنلاین
* تعداد دفعات
* ظرفیت
* مدت اعتبار
* تصویر اختیاری
* نوع ارائه
* شرایط
* خیریه موردنظر
* قابلیت درخواست توسط خیریه
* قابلیت درخواست توسط کاربران مجاز

---

# 15. پرداخت هزینه یک خدمت

خیر ممکن است خودش متخصص نباشد اما بخواهد هزینه خدمت را تقبل کند.

مثلاً:

> هزینه 10 جلسه گفتاردرمانی یک کودک را پرداخت می‌کنم.

یا:

> هزینه سرویس مدرسه یک دانش‌آموز را برای سه ماه پرداخت می‌کنم.

بنابراین Service Request می‌تواند دارای:

```text
Required Service
Required Amount
Sponsor
Service Provider
Beneficiary
Charity
Status
```

باشد.

---

# 16. حفاظت شماره تلفن در بازار خدمات

شماره تلفن هیچ فردی به‌صورت عمومی نمایش داده نمی‌شود.

حتی اگر داخل دیتابیس موجود باشد.

سه حالت حریم خصوصی تعریف می‌شود:

### Private

شماره فقط برای کارکنان مجاز خیریه قابل مشاهده است.

### Consent-based Contact

کاربر دیگر گزینه:

> درخواست ارتباط

را ارسال می‌کند.

مالک آگهی می‌تواند:

```text
تأیید
رد
```

کند.

### Public by Owner

فقط در صورتی که صاحب شماره صراحتاً اجازه دهد، شماره قابل نمایش خواهد بود.

مقدار پیش‌فرض:

```text
Public Phone = OFF
```

خواهد بود.

---

# 17. ارتباط امن بدون نمایش شماره

پلتفرم قابلیت ایجاد:

# Contact Request

خواهد داشت.

مثال:

```text
محمد می‌خواهد درباره خدمت شما ارتباط برقرار کند.

[قبول درخواست]
[رد درخواست]
```

در آینده این بخش می‌تواند به:

* Chat داخلی
* تماس VoIP
* شماره واسط
* Masked Calling

توسعه پیدا کند.

---

# 18. حساب خیر

هر خیر یک داشبورد شخصی خواهد داشت.

نمایش:

* مجموع مشارکت
* تعداد پرداخت
* طرح‌های حمایت‌شده
* کمک‌های کالایی
* خدمات ارائه‌شده
* تعهدات
* حمایت ماهانه
* رسیدها
* علاقه‌مندی‌ها
* درخواست‌های ارتباط
* پیام‌ها
* تنظیمات حریم خصوصی
* رضایت پیامکی
* اطلاعات حساب

---

# 19. Donor 360°

برای هر خیر یک پرونده 360 درجه تشکیل می‌شود.

Timeline:

```text
ثبت‌نام
↓
پرداخت
↓
کمک کالایی
↓
ثبت خدمت
↓
تماس
↓
تعهد
↓
پیامک
↓
عضویت در پویش
↓
پرداخت مجدد
```

تمام تعاملات در یک Timeline قابل مشاهده خواهند بود.

---

# 20. حمایت ماهانه

مطابق مدل دارالکرم، حمایت ماهانه الزاماً Direct Debit نیست.

فرآیند:

```text
انتخاب مبلغ
↓
انتخاب روز
↓
ثبت شماره
↓
یادآوری
↓
لینک پرداخت
↓
پرداخت
↓
ثبت سابقه
```

مدیر می‌تواند:

* یادآوری اول
* یادآوری دوم
* فاصله یادآوری
* متن پیامک
* طرح مقصد

را تنظیم کند.

---

# 21. موتور پرداخت

Payment Micro-System باید مستقل طراحی شود.

Interface نمونه:

```php
PaymentGatewayInterface
```

Adapterهای قابل نصب:

```text
ZarinpalGateway
ShaparakGateway
BankGateway
ManualTransferGateway
```

درگاه پرداخت هر Tenant مستقل خواهد بود.

---

# 22. جلوگیری از Double Payment

قبل از انتقال کاربر به بانک:

```text
Payment Intent
```

ایجاد می‌شود.

پرداخت‌ها دارای:

```text
UUID
Idempotency Key
Gateway Token
Reference ID
Amount
Tenant
Campaign
Donor
Status
```

خواهند بود.

Callback بانکی هیچ‌گاه صرفاً براساس Query String موفق تلقی نمی‌شود و Server-to-Server Verification الزامی است.

---

# 23. کارت‌به‌کارت

برای هر Tenant قابل فعال/غیرفعال است.

کاربر می‌تواند:

* مبلغ
* تاریخ
* شماره پیگیری
* چهار رقم آخر کارت
* تصویر رسید
* طرح

را ثبت کند.

وضعیت:

```text
Submitted
Pending
Approved
Rejected
NeedsCorrection
```

تأیید مبلغ فقط توسط نقش مالی مجاز انجام می‌شود.

---

# 24. رسید مالی

برای تراکنش موفق رسید دارای:

* لوگوی خیریه
* شماره رسید
* تاریخ
* مبلغ
* طرح
* شماره مرجع
* نام خیر در صورت رضایت
* QR Verification

تولید خواهد شد.

رسید از طریق URL امضاشده قابل بررسی خواهد بود.

---

# 25. ورود کاربران

ورود عمومی سیستم **OTP First** خواهد بود.

فرآیند:

```text
شماره موبایل
↓
ارسال OTP
↓
تأیید
↓
ورود
```

ثبت‌نام جداگانه الزامی نیست.

اگر شماره برای اولین‌بار وارد شود، حساب ایجاد می‌شود.

---

# 26. Test OTP Mode

برای نسخه توسعه و Staging:

```text
OTP = 12345
```

برای همه شماره‌ها معتبر خواهد بود.

اگر SMS خاموش باشد:

```text
SMS Provider = Disabled
Test OTP = 12345
```

در صفحه ورود نسخه تست نیز باید مشخص باشد:

> سامانه در حالت آزمایشی قرار دارد.

## الزام امنیتی بسیار مهم

کد عمومی `12345` فقط در:

```text
local
testing
staging
```

مجاز است.

در Production فعال‌شدن آن حتی توسط مدیر سیستم مجاز نخواهد بود.

بنابراین خطای انسانی در پنل مدیریت نمی‌تواند سامانه واقعی را به OTP ثابت تبدیل کند.

---

# 27. SMS Gateway Micro-System

یک لایه مستقل:

```text
SmsProviderInterface
```

طراحی خواهد شد.

Adapterهای اولیه:

* Kavenegar
* SMS.ir
* IPPanel / FarazSMS
* Melipayamak
* Ghasedak
* Generic HTTP Provider

اما در نسخه اولیه:

```text
Provider = Disabled
```

خواهد بود.

مدیر می‌تواند Provider را انتخاب کند اما فعال‌سازی واقعی وابسته به تنظیم API Key خواهد بود.

---

# 28. تنظیمات پیامک Tenant

هر خیریه تنظیم مستقل دارد:

* Provider
* API Key
* Sender
* Pattern
* OTP Template
* Donation Template
* Reminder Template
* Service Template
* Enable/Disable

کلید API در رابط کاربری بعد از ذخیره مجدداً به‌صورت کامل نمایش داده نمی‌شود.

---

# 29. SMS Template Manager

مدیر خیریه می‌تواند متن پیام‌ها را مدیریت کند.

مثال:

```text
{{donor_name}}
{{charity_name}}
{{amount}}
{{campaign}}
{{tracking_code}}
{{payment_url}}
```

پیام‌های مالی حساس Template کنترل‌شده خواهند داشت.

---

# 30. Super Admin Dashboard

یک داشبورد مرکزی برای مالک SaaS طراحی می‌شود.

Dashboard باید تصویر لحظه‌ای کل پلتفرم را نمایش دهد.

## شاخص‌های کلان

* تعداد خیریه‌ها
* Tenant فعال
* Tenant غیرفعال
* کاربران
* خیرین
* تراکنش‌ها
* حجم تراکنش
* تعداد طرح‌ها
* خدمات
* فایل‌ها
* Storage
* SMS
* Jobها
* Queueها

---

# 31. Health Monitoring خیریه‌ها

برای هر Tenant وضعیت:

```text
Application
Database
Storage
Queue
Cron
Payment Gateway
SMS
Domain
SSL
Backup
```

نمایش داده می‌شود.

مثال:

```text
Darolkaram
Application       ✅
Database          ✅
Queue             ✅
Payment           ✅
SMS               ⚪ Disabled
Backup            ✅
SSL               ✅
```

---

# 32. سامانه هشدار مرکزی

Super Admin هشدارهای مهم را مشاهده می‌کند:

* افزایش Payment Failure
* Queue متوقف
* Cron اجرا نشده
* Database Connection Error
* Storage نزدیک تکمیل
* SSL نزدیک انقضا
* Backup Failed
* SMS Provider Failed
* افزایش خطای Login
* فعالیت امنیتی مشکوک
* افزایش 5xx
* افزایش Rate Limit
* خطای Webhook

---

# 33. داشبورد مدیر خیریه

صفحه اصلی مدیر خیریه شامل:

* کمک امروز
* کمک این ماه
* خیر جدید
* طرح فعال
* درصد تحقق طرح
* درخواست جدید
* خدمت پیشنهادی جدید
* کالای جدید
* فیش در انتظار تأیید
* حمایت ماهانه
* یادآوری‌های امروز
* فعالیت کارکنان
* اعلان امنیتی
* گزارش سریع

خواهد بود.

---

# 34. داشبورد کارکنان

Dashboard کارکنان وابسته به Permission آنان تولید می‌شود.

کارشناس خدمات فقط اطلاعات خدمات را می‌بیند.

کاربر مالی:

* پرداخت
* فیش
* گزارش مالی

را می‌بیند.

مددکار:

* پرونده مددجو
* خدمت
* نیاز

را مشاهده می‌کند.

---

# 35. RBAC حرفه‌ای

سامانه فقط Role ثابت نخواهد داشت.

ساختار:

```text
User
↓
Role
↓
Permission
```

مدیر خیریه می‌تواند Role جدید تعریف کند.

مثال:

```text
مدیر اجرایی
مسئول مالی
مددکار
روابط عمومی
مسئول پویش
کارشناس تماس
کارشناس خدمات
اپراتور
```

---

# 36. Permissionهای granular

مثلاً:

```text
campaign.view
campaign.create
campaign.edit
campaign.publish

donation.view
donation.export

beneficiary.view
beneficiary.sensitive.view

receipt.approve

service.approve

user.manage

report.financial.view
```

Permissionها Tenant Scoped خواهند بود.

---

# 37. پرونده محرمانه مددجو

Beneficiary Micro-System از Donor Micro-System تفکیک کامل دارد.

اطلاعات حساس شامل:

* کد ملی
* تلفن
* نشانی
* اطلاعات پزشکی
* وضعیت خانوادگی
* مستندات
* ارزیابی مددکار

هرگز از API عمومی قابل دریافت نیست.

---

# 38. Field-Level Permission

تنها View Permission کافی نیست.

برای مثال یک کارمند ممکن است پرونده مددجو را ببیند ولی:

```text
National ID      *****
Phone            0912***1234
Address           Hidden
Medical Files     Hidden
```

باشد.

این قابلیت به‌صورت Field-Level Access Control طراحی می‌شود.

---

# 39. دیوار کرامت

ماژول دارالکرم به Micro-System عمومی SaaS تبدیل می‌شود.

چرخه:

```text
ثبت کالا
↓
Moderation
↓
انتشار
↓
شناسایی نیاز
↓
Matching
↓
هماهنگی
↓
تحویل
↓
ثبت سند
↓
بایگانی
```

اطلاعات خیر و مددجو در Frontend نمایش داده نمی‌شود.

---

# 40. Matching Engine

سیستم تطبیق در نسخه اولیه Rule-Based خواهد بود.

معیارها:

* نوع کالا
* شهر
* استان
* فوریت
* تعداد
* اولویت
* تاریخ نیاز
* شرایط تحویل

بعداً می‌توان Recommendation Engine هوشمند به آن متصل کرد.

---

# 41. CRM

CRM به دو سطح تقسیم می‌شود.

## CRM Core

از ابتدا در هسته وجود دارد:

* پرونده خیر
* Timeline
* Tag
* Note
* Follow-up
* Transaction
* Commitment
* Contact
* Interest
* Activity

## CRM Advanced

Micro-System قابل فعال‌سازی:

* Pipeline
* Lead
* Segment
* Campaign
* Task
* Assignment
* Automation
* Custom Fields
* Lead Scoring
* Bulk Actions
* Import
* Advanced Report

---

# 42. VoIP Micro-System

در معماری اولیه Interface آن تعریف می‌شود اما می‌تواند غیرفعال باشد.

در آینده اتصال به:

* Asterisk
* FreePBX
* Issabel
* SIP Provider

امکان‌پذیر خواهد بود.

امکانات:

```text
Click to Call
Incoming Call Popup
Call History
Call Recording
Agent Status
Queue
Call Campaign
Missed Calls
Call Notes
```

---

# 43. ارتباط CRM و VoIP

هنگام تماس:

```text
Incoming Number
↓
Find Donor
↓
Open Donor 360
↓
Show Previous Activity
↓
Call
↓
Save Result
```

اگر شماره شناخته‌شده نباشد:

```text
Create Lead
```

امکان‌پذیر خواهد بود.

---

# 44. Event-Driven Architecture

Micro-Systemها مستقیماً به یکدیگر وابسته نمی‌شوند.

مثلاً Payment Module پس از پرداخت رویداد:

```text
DonationSucceeded
```

ایجاد می‌کند.

CRM آن را دریافت می‌کند.

Notifications پیام تشکر می‌فرستد.

Campaign مبلغ جمع‌شده را به‌روزرسانی می‌کند.

Reporting آمار را تغییر می‌دهد.

Transparency داده لازم را ثبت می‌کند.

این معماری مانع Coupling شدید بین ماژول‌ها خواهد شد.

---

# 45. نمونه Domain Events

```text
TenantCreated
UserRegistered
PhoneVerified
DonorCreated
DonationStarted
DonationSucceeded
DonationFailed
CampaignCompleted
ServiceOffered
ServiceRequested
ContactRequested
ContactApproved
GoodsDonated
BeneficiaryMatched
MonthlyReminderDue
ReceiptApproved
```

---

# 46. Queue Architecture

وظایف سنگین در درخواست HTTP اجرا نمی‌شوند.

Queue برای:

* SMS
* Email
* PDF
* Report
* Image Processing
* Import
* Export
* Webhook
* Notifications
* Domain Events

استفاده خواهد شد.

Redis برای Queue و Cache پیشنهاد می‌شود.

---

# 47. API-First Design

تمام Micro-Systemهای اصلی Contract API خواهند داشت.

مثلاً:

```text
/api/v1/campaigns
/api/v1/donations
/api/v1/services
/api/v1/donors
/api/v1/beneficiaries
/api/v1/reports
```

در آینده Mobile App یا سامانه ثالث بدون بازنویسی Backend قابل اتصال خواهد بود.

---

# 48. Webhook

برای Integrationهای آینده:

```text
donation.success
donation.failed
donor.created
campaign.completed
service.created
```

Webhook قابل تعریف است.

هر Webhook دارای:

* Secret
* HMAC Signature
* Retry
* Timeout
* Delivery Log

خواهد بود.

---

# 49. امنیت

Security جزو Featureهای انتهای پروژه نیست.

Security از معماری اولیه وارد چرخه توسعه خواهد شد.

Baseline:

# OWASP ASVS Level 2

به‌علاوه:

# OWASP Top 10

---

# 50. Tenant Isolation Security

یکی از مهم‌ترین تست‌های امنیتی SaaS:

> کاربر Charity A نباید تحت هیچ شرایطی بتواند اطلاعات Charity B را مشاهده کند.

این قانون باید در:

* HTTP
* API
* Queue
* Cache
* File
* Export
* Report
* Search
* Background Jobs

اعمال شود.

---

# 51. جلوگیری از IDOR

هیچ داده‌ای صرفاً با داشتن ID قابل دریافت نیست.

مثلاً این آدرس:

```text
/donors/1543
```

فقط زمانی جواب می‌دهد که:

```text
User Authorized
AND
Donor belongs to Current Tenant
```

هر دو شرط برقرار باشند.

---

# 52. Authentication Security

برای کارکنان حساس:

* OTP
* Password در صورت نیاز
* 2FA
* Session Management
* Login History
* Device History
* Session Revocation
* Rate Limiting
* Lockout
* Suspicious Login Alert

پشتیبانی می‌شود.

---

# 53. محافظت Session

Cookieها:

```text
Secure
HttpOnly
SameSite
```

خواهند بود.

Session بعد از مدت عدم فعالیت منقضی می‌شود.

---

# 54. Security Headers

از جمله:

```text
Content-Security-Policy
Strict-Transport-Security
X-Content-Type-Options
Referrer-Policy
Permissions-Policy
```

تنظیم خواهند شد.

---

# 55. محافظت Upload

آپلود فایل یکی از نقاط حساس سامانه است.

کنترل‌ها:

* MIME Validation
* Extension Validation
* File Signature
* Size Limit
* Random Filename
* Private Storage
* Malware Scan
* Signed Download
* Authorization

فایل مددجویان مستقیماً داخل Public Directory قرار نمی‌گیرد.

---

# 56. Encryption

اطلاعات حساس در سطح Application رمزنگاری می‌شوند.

مانند:

* کد ملی
* برخی اطلاعات پزشکی
* Secretها
* API Key
* Tokenها

و کلیدها خارج از Database نگهداری می‌شوند.

---

# 57. Audit Log

فعالیت حساس باید Audit شود.

مثال:

```text
Admin X
Viewed Beneficiary #123
1405/06/05 10:32
IP ...
```

و:

```text
Financial User
Changed Receipt
Pending → Approved
```

Audit Log عادی توسط مدیر Tenant قابل حذف نخواهد بود.

---

# 58. اطلاعات Audit

حداقل:

* Tenant
* User
* Event
* Object
* Previous Value
* New Value
* IP
* User Agent
* Timestamp
* Request ID

ثبت خواهد شد.

---

# 59. OWASP Secure SDLC

امنیت فقط Penetration Test نهایی نیست.

چرخه:

```text
Threat Modeling
↓
Secure Coding
↓
Code Review
↓
Dependency Scan
↓
SAST
↓
DAST
↓
Integration Tests
↓
Penetration Test
```

استفاده خواهد شد.

---

# 60. جلوگیری از Supply Chain Risk

Dependencyهای PHP و JavaScript باید:

* Version Lock
* Vulnerability Scan
* Controlled Update
* Inventory
* SBOM

داشته باشند.

Plugin ناشناخته یا Package بدون نگهداری مناسب وارد Core نمی‌شود.

---

# 61. مدیریت Secrets

مواردی مانند:

```text
Payment Secret
SMS API Key
Database Password
S3 Key
VoIP Password
```

داخل Git ذخیره نمی‌شوند.

Secretها از Environment یا Secret Manager دریافت خواهند شد.

---

# 62. Rate Limiting

محدودیت جداگانه برای:

* Login
* OTP
* Contact Request
* Donation Callback
* Forms
* Search
* API
* File Upload

اعمال می‌شود.

---

# 63. Anti-Spam

فرم‌های عمومی از:

* Rate Limiting
* Honeypot
* Invisible CAPTCHA در صورت نیاز
* Duplicate Detection

استفاده خواهند کرد.

---

# 64. Monitoring

سه سطح Monitoring خواهیم داشت.

## Infrastructure Monitoring

* CPU
* RAM
* Disk
* Load
* Database
* Redis
* PHP workers

## Application Monitoring

* Request
* Error
* Queue
* Job
* Cron
* Payment
* SMS

## Business Monitoring

* Donation
* Campaign
* Service
* Volunteer
* Donor
* Beneficiary

---

# 65. Job Monitoring

برای Scheduler و Queueها صفحه اختصاصی وجود خواهد داشت.

نمایش:

```text
Running
Success
Failed
Retrying
Delayed
```

برای هر Job:

* نام
* Tenant
* زمان شروع
* مدت اجرا
* Attempt
* خطا
* Stack Trace
* Retry

نمایش داده می‌شود.

---

# 66. بکاپ

Backup به‌صورت مستقل برای هر Tenant انجام می‌شود.

حداقل:

```text
Database Backup
Private Files Backup
Configuration Backup
```

Backup باید رمزنگاری‌شده باشد.

همچنین Restore واقعی به‌صورت دوره‌ای آزمایش شود؛ صرف داشتن فایل Backup معیار کافی محسوب نمی‌شود.

---

# 67. حذف خیریه

حذف Tenant دو مرحله‌ای خواهد بود:

```text
Deactivate
↓
Retention
↓
Permanent Delete
```

قبل از حذف کامل، امکان Export کامل اطلاعات وجود دارد.

---

# 68. Export Tenant

مالک SaaS می‌تواند بسته کامل یک خیریه را استخراج کند:

```text
Database
Media
Documents
Configuration
Theme
Pages
Users
Audit Metadata
```

این موضوع از Vendor Lock-in جلوگیری می‌کند.

---

# 69. جستجوی سراسری

در پنل مدیر:

```text
Search...
```

می‌تواند در:

* خیر
* طرح
* پرداخت
* خدمت
* کالا
* مددجو
* درخواست
* شماره پیگیری

جستجو کند.

نتایج همیشه Tenant Scoped هستند.

---

# 70. Notifications Center

اعلان‌های داخل سیستم:

* پرداخت جدید
* درخواست جدید
* Service Offer
* رسید جدید
* درخواست تماس
* طرح نزدیک پایان
* Reminder
* Security Alert

دارای:

```text
Read
Unread
Priority
Link
```

خواهند بود.

---

# 71. سیستم گزارش

Report Builder اولیه امکان انتخاب:

* بازه زمانی
* طرح
* شهر
* خیر
* نوع پرداخت
* وضعیت
* کارمند
* Service
* Campaign

خواهد داشت.

خروجی:

```text
Screen
Excel
CSV
PDF
Print
```

---

# 72. Transparency Module

خیریه می‌تواند بخشی از آمار داخلی را به‌صورت کنترل‌شده منتشر کند.

مثلاً:

```text
کمک دریافتی
هزینه‌شده
تعداد خانواده
تعداد خدمات
تعداد طرح
```

اعداد عمومی از منبع داخلی استخراج می‌شوند تا با سیستم مالی ناسازگار نباشند.

---

# 73. حریم خصوصی

برای هر داده Personal Data مشخص می‌شود:

```text
Why collected?
Who can see?
How long retained?
Can user revoke consent?
```

رضایت‌ها نیز Version خواهند داشت.

مثلاً:

```text
SMS Consent
Contact Consent
Service Contact Consent
Public Name Consent
```

---

# 74. حذف و Mask اطلاعات

در صورت لزوم می‌توان اطلاعات فرد را:

```text
Anonymize
Mask
Delete
```

کرد بدون آنکه سوابق مالی الزامی تخریب شوند.

---

# 75. طراحی رابط کاربری

رابط با:

```text
Bootstrap
jQuery
Blade
SCSS
```

پیاده‌سازی خواهد شد.

SPA Framework سنگین در هسته الزامی نیست.

مزایا:

* سرعت توسعه
* SEO مناسب
* مصرف RAM پایین‌تر
* JavaScript کمتر
* نگهداری ساده‌تر
* عملکرد مناسب روی موبایل‌های متوسط

---

# 76. Design System

یک Design System داخلی ایجاد می‌شود.

Components:

* Button
* Badge
* Card
* Modal
* Form
* Table
* Alert
* Dropdown
* Tabs
* Statistics
* Chart
* Empty State
* Pagination
* Drawer

تمام Micro-Systemها از همان Components استفاده می‌کنند.

---

# 77. RTL واقعی

صرفاً تغییر `direction: rtl` کافی نیست.

موارد زیر RTL Native طراحی می‌شوند:

* Sidebar
* Breadcrumb
* Form
* Table
* Modal
* Calendar
* Dropdown
* Chart
* Pagination

---

# 78. تاریخ شمسی و میلادی

در رابط فارسی:

```text
1405/06/05
```

نمایش داده می‌شود.

در Database Timestamp استاندارد ذخیره خواهد شد.

در صورت نیاز کاربر امکان مشاهده Gregorian نیز وجود دارد.

---

# 79. Mobile First

مخصوصاً مسیر:

```text
Campaign
↓
Amount
↓
Phone
↓
Payment
```

باید روی موبایل بسیار سریع باشد.

هدف UX:

> کمک مالی در کمترین تعداد کلیک ممکن.

---

# 80. Performance

راهکارها:

* Redis Cache
* Query Index
* Eager Loading
* Pagination
* Image Optimization
* Lazy Loading
* Queue
* CDN Ready
* HTTP Cache
* OPcache

استفاده خواهد شد.

---

# 81. فایل‌ها

Storage Abstraction:

```text
Local
S3
MinIO
Object Storage
```

بدون تغییر Business Logic قابل استفاده خواهد بود.

فایل‌های عمومی و خصوصی از یکدیگر تفکیک می‌شوند.

---

# 82. ساختار کاربران

پنج گروه کلی خواهیم داشت:

```text
Platform Admin
Tenant Admin
Tenant Staff
Donor/User
Volunteer/Service Provider
```

هر شخص می‌تواند چند نقش داشته باشد.

---

# 83. Super Admin

سطح Platform به Tenant Data دسترسی غیرضروری نخواهد داشت.

برای ورود پشتیبانی به Tenant قابلیت:

# Support Impersonation

وجود خواهد داشت که:

* نیاز به Permission ویژه دارد.
* دلیل ورود ثبت می‌شود.
* شروع و پایان ثبت می‌شود.
* Audit کامل دارد.
* Banner هشدار نمایش داده می‌شود.

---

# 84. مدیریت SaaS

Super Admin می‌تواند:

* ایجاد Tenant
* Suspend
* Archive
* تغییر Domain
* فعال‌کردن Module
* تعیین Quota
* مشاهده Usage
* مشاهده Health
* مشاهده Billing در آینده
* مشاهده Error Summary

را انجام دهد.

---

# 85. Plan/Package Engine

حتی اگر در شروع خدمات SaaS رایگان باشند، ساختار Plan از ابتدا وجود خواهد داشت.

مثلاً:

```text
Basic
Professional
Enterprise
```

Plan تعیین می‌کند:

* کاربران
* Storage
* Modules
* Custom Domain
* CRM
* VoIP
* API
* Reports

کدام قابلیت‌ها فعال باشند.

---

# 86. Feature Flags

علاوه بر Module، Feature Flag خواهیم داشت.

مثلاً:

```text
new_page_builder
advanced_reports
voip_v2
service_chat
```

این قابلیت امکان انتشار تدریجی امکانات جدید را فراهم می‌کند.

---

# 87. Configuration Hierarchy

تنظیمات دارای سه سطح هستند:

```text
Platform Default
↓
Tenant Override
↓
Module Configuration
```

در نتیجه Super Admin می‌تواند یک مقدار پیش‌فرض تعیین کند ولی خیریه مجاز باشد آن را تغییر دهد.

---

# 88. استقلال برند

هیچ متن Hard-code شامل نام «دارالکرم» در Core قرار نمی‌گیرد.

دارالکرم Tenant نخست است.

تمام مواردی مانند:

```text
نام
لوگو
شماره کارت
تلفن
شعار
آدرس
شبکه اجتماعی
```

از Tenant Configuration دریافت خواهند شد.

---

# 89. ساختار Repository پیشنهادی

```text
app/
modules/
    Core/
    Tenancy/
    Identity/
    CMS/
    PageBuilder/
    Campaigns/
    Donations/
    Payments/
    Donors/
    Beneficiaries/
    Services/
    DignityWall/
    Volunteers/
    Notifications/
    Reports/
    Transparency/
    CRM/
    CallCenter/
    VoIP/

resources/
    views/
    js/
    scss/

routes/
storage/
tests/
```

---

# 90. Testing

سه سطح تست الزامی خواهد بود.

## Unit Tests

Business Logic.

## Feature Tests

API و Workflow.

## Integration Tests

Payment، SMS، Database و Queue.

---

# 91. تست حیاتی Multi-Tenancy

Test Suite ویژه‌ای نوشته می‌شود که عمداً تلاش می‌کند:

```text
Tenant A
```

به اطلاعات:

```text
Tenant B
```

دسترسی پیدا کند.

این Test Suite باید در CI اجرا شود.

---

# 92. تست امنیتی پذیرش

پیش از Release:

* Authentication Test
* Authorization Test
* Tenant Isolation Test
* IDOR Test
* CSRF Test
* XSS Test
* SQL Injection Test
* Upload Test
* Rate Limit Test
* Session Test
* Payment Callback Test

اجرا می‌شود.

---

# 93. CI/CD

Pipeline پیشنهادی:

```text
Push
↓
Tests
↓
Static Analysis
↓
Dependency Security
↓
Build
↓
Deploy Staging
↓
Smoke Test
↓
Production
```

Migrationهای Production دارای Backup و Rollback Strategy خواهند بود.

---

# 94. محیط‌ها

حداقل سه Environment:

```text
Development
Staging
Production
```

خواهیم داشت.

OTP ثابت `12345` فقط Development/Staging است.

---

# 95. Deployment

زیرساخت پیشنهادی:

```text
Nginx
PHP-FPM
Laravel
MySQL
Redis
Queue Worker
Scheduler
Object Storage
Backup
```

همه سرویس‌ها Health Check خواهند داشت.

---

# 96. Logs

Logها دارای:

```text
Request ID
Tenant ID
User ID
Module
Severity
Timestamp
```

خواهند بود.

اطلاعات حساس مانند:

* Password
* OTP
* Bank Secret
* API Key
* National ID کامل

نباید در Log ثبت شود.

---

# 97. مراحل داخلی پیاده‌سازی

اگرچه محصول به‌صورت یک سامانه یکپارچه تحویل می‌شود، اجرای فنی بهتر است در موج‌های داخلی انجام شود.

### موج A — Platform Foundation

* Laravel Core
* Tenancy
* Identity
* RBAC
* Audit
* Security
* Tenant provisioning

### موج B — Public Platform

* CMS
* Page Builder
* Theme
* Domains
* SEO

### موج C — Charity Operations

* Campaign
* Donation
* Payment
* Donor
* Monthly Support
* Receipts

### موج D — Social Services

* Services Marketplace
* Dignity Wall
* Volunteers
* Beneficiaries

### موج E — Management

* Dashboard
* Reports
* Monitoring
* Notifications

### موج F — Expansion Foundation

* CRM contracts
* VoIP contracts
* API
* Webhooks
* Feature Flags

این تقسیم‌بندی صرفاً برای مدیریت توسعه است و محصول نهایی از دید تجاری می‌تواند یکپارچه تحویل شود.

---

# 98. امکانات نسخه پایه پیشنهادی

نسخه پایه قابل ارائه باید حداقل شامل موارد زیر باشد:

* Multi-Tenant
* Subdomain
* Custom Domain Ready
* Tenant Branding
* CMS
* Page Builder
* Campaign
* Donation
* Payment
* Donor
* Monthly Support
* Services Marketplace
* Professional Donation
* Dignity Wall
* Volunteers
* Beneficiaries
* OTP
* SMS Adapter
* Test OTP
* RBAC
* Custom Roles
* Audit Log
* Dashboard
* Reports
* Transparency
* Monitoring
* Backup
* API foundation

---

# 99. امکانات آماده توسعه ولی غیرفعال

ساختار موارد زیر در Core پیش‌بینی می‌شود:

```text
Advanced CRM
VoIP
Accounting
Ticketing
Internal Chat
Mobile App
Workflow Automation
AI
Marketing Automation
Email Marketing
Online Consultation
Appointment Booking
```

بدون آنکه Core برای استفاده از آنها وابستگی اجباری داشته باشد.

---

# 100. معیارهای پذیرش محصول

محصول زمانی از نظر معماری قابل قبول است که حداقل موارد زیر اثبات شوند:

1. ایجاد بیش از یک Tenant بدون تداخل اطلاعات.
2. امکان ایجاد خیریه جدید از Super Admin.
3. امکان اختصاص Subdomain.
4. امکان اتصال Custom Domain.
5. استقلال محتوای Tenantها.
6. استقلال فایل‌ها.
7. استقلال کاربران.
8. استقلال تراکنش‌ها.
9. استقلال تنظیمات پیامک.
10. استقلال درگاه.
11. فعال/غیرفعال‌شدن Micro-System.
12. Page Builder عملیاتی.
13. OTP عملیاتی.
14. OTP تستی 12345 فقط در محیط آزمایشی.
15. پرداخت قابل Verification.
16. عدم Double Payment.
17. Marketplace خدمات عملیاتی.
18. عدم نمایش تلفن بدون Consent.
19. RBAC سفارشی.
20. Audit Log.
21. Backup مستقل Tenant.
22. Restore موفق Tenant.
23. Tenant Isolation Security Tests.
24. ASVS Level 2 Security Review.
25. داشبورد Monitoring مرکزی.

---

# 101. تعریف نهایی محصول

نام فنی پیشنهادی این محصول:

## CharityOS

یا:

## Charity SaaS Platform

تعریف آن:

> «یک سیستم‌عامل ابری برای خیریه‌ها و مؤسسات نیکوکاری که وب‌سایت، مدیریت طرح، جذب خیر، کمک مالی، کمک کالایی، نذر تخصص، خدمات داوطلبانه، CRM، مددجویی، گزارش شفافیت و زیرساخت توسعه Micro-Systemهای تخصصی را در یک بستر Multi-Tenant امن فراهم می‌کند.»

در این معماری **دارالکرم یک پروژه Hard-code شده نیست؛ بلکه اولین Tenant محصول است.**

همین تصمیم موجب می‌شود پس از تکمیل دارالکرم بتوان خیریه دوم، سوم و صدم را بدون Fork کردن Source Code و بدون ایجاد پروژه جدید روی همان پلتفرم راه‌اندازی کرد.

---

# 102. نتیجه معماری پیشنهادی

معماری نهایی به‌صورت زیر خواهد بود:

```text
                       ┌────────────────────┐
                       │   SaaS Super Admin │
                       └──────────┬─────────┘
                                  │
                    ┌─────────────▼─────────────┐
                    │     Platform / Landlord    │
                    └─────────────┬─────────────┘
                                  │
          ┌───────────────────────┼──────────────────────┐
          │                       │                      │
   ┌──────▼──────┐         ┌──────▼──────┐       ┌──────▼──────┐
   │ Darolkaram  │         │ Charity B   │       │ Charity C   │
   └──────┬──────┘         └─────────────┘       └─────────────┘
          │
 ┌────────┼─────────────────────────────────────────────┐
 │        │          │          │        │              │
CMS   Campaigns  Donations  Services   CRM           VoIP
 │        │          │          │        │              │
 └────────┴──────────┴──────────┴────────┴──────────────┘
                      Domain Events
                           │
                    ┌──────▼──────┐
                    │ Queue / API │
                    └─────────────┘
```

این طراحی سه هدف اصلی را هم‌زمان تأمین می‌کند:

**استقلال هر خیریه، توسعه‌پذیری محصول و امنیت اطلاعات.**

و مهم‌تر از همه، اضافه‌شدن Micro-Systemهایی مانند CRM، VoIP، حسابداری یا Automation در آینده نیازمند بازنویسی سامانه نخواهد بود.

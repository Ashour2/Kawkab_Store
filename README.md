# Kawkab Store — لوحة تحكم ومحتوى إخباري

مشروع Laravel 10 يوفّر واجهة عرض أخبار/وسائط للزوار، ولوحة تحكم (CMS) لإدارة
المحتوى (التصنيفات، الصور، الفيديوهات، السلايدر، رسائل التواصل، المشرفين
والمستخدمين).

## المتطلبات

- PHP ^8.1
- Composer
- MySQL / MariaDB
- خادم محلي (XAMPP / Laragon / `php artisan serve`)

## التثبيت

```bash
# 1. تثبيت الحزم
composer install

# 2. إعداد البيئة
cp .env.example .env
php artisan key:generate

# 3. ضبط بيانات قاعدة البيانات في ملف .env ثم:
php artisan migrate

# 4. ربط مجلد التخزين العام (لعرض الصور المرفوعة)
php artisan storage:link

# 5. تشغيل المشروع
php artisan serve
```

> الصور والفيديوهات تُرفع داخل `public/storage/...`. تأكد من وجود مجلدات
> `storage/images` و`storage/videos` وقابليتها للكتابة.

## بنية المشروع

| المسار | الوصف |
|--------|-------|
| `app/Http/Controllers` | كنترولرز لوحة التحكم والواجهة الأمامية (`Front/HomeController`) |
| `app/Models` | الموديلات (Category, Image, Video, Slider, Contact, Admin, NormalUser, User) |
| `resources/views/cms` | واجهات لوحة التحكم (قالب AdminLTE) |
| `resources/views/news` | واجهات الموقع العام |
| `public/js/crud.js` | دوال CRUD عبر Axios + SweetAlert |

## المصادقة

- لوحة التحكم محمية بـ guard اسمه `admin` (جلسات).
- مسار لوحة التحكم: `/cms/login` ثم `/cms/ralek`.
- يوجد تحديد لعدد محاولات الدخول (5 محاولات لكل بريد + IP).

## ملاحظات أمنية مطبّقة

- حماية جميع الموديلات من Mass Assignment عبر `$fillable`.
- تجزئة كلمات المرور (`hashed` cast) وإخفاؤها في الإخراج.
- التحقق من نوع وحجم كل ملف يتم رفعه.
- حذف الملفات الفعلية من القرص عند حذف السجلات.
- تجديد الجلسة عند الدخول وإبطالها عند الخروج (منع Session Fixation).

## القاعدة المخصّصة للهاتف

رقم الهاتف يجب أن يبدأ بـ `05` ويتكوّن من 10 أرقام (قاعدة `custom_mobile`
المعرّفة في `AppServiceProvider`).

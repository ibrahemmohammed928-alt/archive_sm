# نظام الأرشفة الإلكتروني (e-Archiving System)

نظام متكامل لإدارة أرشفة الوثائق والكتب الرسمية والمعاملات في الجامعة.

## متطلبات التشغيل
- XAMPP 3.3.0
- Apache
- MySQL (phpMyAdmin)
- PHP 7.4+
- Tesseract OCR (لاستخراج النص من الصور)

## خطوات التثبيت

1. انسخ مجلد المشروع إلى `C:\xampp\htdocs\e-archiving-system`

2. افتح phpMyAdmin من المتصفح: `http://localhost/phpmyadmin`

3. قم بإنشاء قاعدة البيانات:
   - افتح ملف `database.sql`
   - انسخ المحتوى والصقه في phpMyAdmin
   - أو استورد الملف مباشرة

4. قم بتثبيت Tesseract OCR:
   - قم بتنزيل الإصدار من: https://github.com/UB-Mannheim/tesseract/releases/download/v5.3.3/tesseract-ocr-w64-setup-5.3.3.20231005.exe
   - قم بتثبيت الإصدار المناسب لنظام التشغيل (Windows 64-bit)
   - تأكد من إضافة Tesseract إلى PATH البيئي أو تحديث المسار في ocr_process.php إذا لزم الأمر

5. افتح المتصفح واذهب إلى: `http://localhost/e-archiving-system`

## بيانات الدخول الافتراضية
- **اسم المستخدم:** admin
- **كلمة المرور:** password

## المميزات
- تسجيل دخول آمن
- إضافة وعرض الوثائق
- البحث والتصفية حسب الفئة
- رفع الملفات (PDF, DOC, صور)
- استخراج تلقائي للمعلومات من صور الوثائق (العنوان، رقم الوثيقة، النوع، التاريخ، الوصف)
- إدارة المستخدمين (للمدير)
- واجهة عربية كاملة

## هيكل المشروع
- `config.php` - إعدادات الاتصال بقاعدة البيانات
- `login.php` - صفحة تسجيل الدخول
- `index.php` - لوحة التحكم الرئيسية
- `add_document.php` - إضافة وثيقة جديدة
- `view_document.php` - عرض تفاصيل الوثيقة
- `delete_document.php` - حذف الوثيقة
- `users.php` - إدارة المستخدمين (للمدير)
- `logout.php` - تسجيل الخروج
- `style.css` - ملف التنسيق
- `database.sql` - ملف قاعدة البيانات
- `uploads/` - مجلد رفع الملفات (يُنشأ تلقائياً)

## ملاحظات
- تأكد من تشغيل Apache و MySQL من XAMPP Control Panel
- المجلد `uploads` سيتم إنشاؤه تلقائياً عند رفع أول ملف


---

## ما أنجزناه حتى الآن

1. **Front Controller**
   - `public/index.php` نقطة دخول التطبيق.
   - ينشئ Application ويشغلها.

2. **Application**
   - نقطة تجميع كل الخدمات (Container)
   - يحمل إعدادات التطبيق (`config/app.php`)
   - يوفر دالة `run()` لتشغيل التطبيق

3. **Dependency Injection Container (PSR-11)**
   - تسجيل الخدمات (`set`) واستدعائها (`get`)
   - Lazy Loading للخدمات المسجلة
   - متوافق مع معيار PSR-11
   - يسهل اختبار الكود وتجربته

4. **Unit Tests**
   - اختبارات Application وContainer باستخدام PHPUnit
   - جميع الاختبارات تعمل بنجاح:
     ```
     OK (4 tests, 6 assertions)
     ```

---

## تشغيل المشروع

### المتطلبات

- PHP >= 8.1
- Composer مثبت
- PHPUnit (سيتم تثبيته عبر Composer)

### خطوات التشغيل

1. تثبيت الحزم:
```bash
composer install


### Request
- يمثل طلب المستخدم
- يحتوي على Method, URI, Query, Post, Headers, Server
- متوافق مع PSR-7

### Response
- يمثل استجابة التطبيق
- يحتوي على Status, Headers, Body
- Immutable (أي تعديل ينتج نسخة جديدة)
- يمكن إرسال الاستجابة بالمتصفح باستخدام `send()`

### تسجيل الخدمات في Container
```php
$container->set(App\Http\Request::class, fn() => new Request());
$container->set(App\Http\Response::class, fn() => new Response());




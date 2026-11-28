# PDM — الموقع + لوحة التحكم + الباك إند (مشروع واحد)

كل شي يشتغل على **دومين واحد واستضافة واحدة**:

| العنوان | المحتوى | الكود |
|---|---|---|
| `https://your-domain.com/` | الموقع (React) | `site/` |
| `https://your-domain.com/admin/` | لوحة التحكم (React) | `dashboard/` |
| `https://your-domain.com/api/...` | الـ API (Laravel) | `backend/` |

الموقع واللوحة يُبنيان (`npm run build`) داخل `backend/public/site` و `backend/public/admin`، وLaravel هو اللي يخدمهم.
الزر الصغير (أيقونة القفل) بزاوية الموقع يفتح `/admin/` وفيها شاشة تسجيل الدخول.

## 1) التشغيل المحلي
```bash
# الباك إند
cd backend
composer install
cp .env.example .env
php artisan key:generate
# عدّل .env محلياً:  APP_ENV=local  APP_DEBUG=true  APP_URL=http://localhost:8000
#                    SESSION_SECURE_COOKIE=false  SESSION_SAME_SITE=lax  + بيانات قاعدة البيانات
php artisan migrate --seed        # ينشئ الجداول + حساب المالك + المحتوى الأصلي
php artisan serve                 # http://localhost:8000

# الواجهات (من مجلد المشروع الرئيسي)
npm run install:all
npm run build                     # الموقع على http://localhost:8000  واللوحة على /admin/
```
للتطوير مع تحديث فوري: `npm --prefix site run dev` (المنفذ 5173) أو `npm --prefix dashboard run dev` (المنفذ 5174، العنوان `/admin/`)، والـ API يبقى على `php artisan serve`.

## 2) النشر على الاستضافة
1. **محلياً:** `npm run install:all` ثم `npm run build` (الاستضافة المشتركة غالباً ما فيها Node، فنبني عندك ونرفع الناتج).
2. ارفع المجلد `backend/` كامل (مع `public/site` و `public/admin` الناتجين من البناء) إلى الاستضافة.
3. **مهم جداً (أمان):** اجعل *Document Root* للدومين هو `backend/public` — وليس `backend`. هيك ملفات `.env` والكود ما يقدر أحد يوصلها من المتصفح.
4. على الاستضافة: `composer install --no-dev --optimize-autoloader`
5. انسخ `.env.example` إلى `.env` واملأ: `APP_URL` (https)، قاعدة البيانات، البريد، وكلمة سر المالك `ADMIN_PASSWORD` (10 أحرف+ حروف وأرقام)، ثم:
   ```bash
   php artisan key:generate
   php artisan migrate --force --seed
   php artisan config:cache && php artisan route:cache
   ```
6. أعطِ صلاحية الكتابة لـ `backend/storage` و `backend/bootstrap/cache` و `backend/public/uploads`.
7. فعّل HTTPS (شهادة SSL) — الجلسة مضبوطة لتعمل عبر HTTPS فقط.
8. ادخل `https://your-domain.com/admin/` بحساب المالك، وغيّر كلمة المرور من «الإعدادات».

> إذا كنت خلف Cloudflare أو بروكسي: عرّف `TrustProxies` ليظهر IP الزائر الحقيقي في حد المحاولات (Rate limit). الدولة في الإحصائيات تُقرأ من ترويسة `CF-IPCountry` إن وُجدت.

## 3) الأمان المطبّق
- **الدخول:** جلسة على السيرفر داخل كوكي `HttpOnly + Secure + SameSite=Strict` — لا يوجد توكن في JavaScript (حتى لو حصل XSS ما بيسرق الجلسة). حماية **CSRF** على كل عمليات اللوحة، وتجديد الجلسة بعد الدخول.
- **تخمين كلمات المرور:** 5 محاولات بالدقيقة لكل (IP + اسم مستخدم)، وكلمات المرور مشفّرة (bcrypt) وبسياسة قوة (10+ حروف وأرقام).
- **الصلاحيات:** مالك / محرر / مشاهد تُفرض في السيرفر (وليس في الواجهة فقط). لا يمكن حذف أو إيقاف آخر مالك.
- **المدخلات:** كل حقل يمر بقواعد تحقق صارمة؛ كل الروابط والصور تُفحص (ترفض `javascript:` و `data:`) ومحتوى النصوص محدود بالحجم والعمق.
- **رفع الصور:** jpg/png/webp/gif فقط (بدون SVG)، يُفحص المحتوى الفعلي، الاسم عشوائي، ومجلد الرفع ممنوع فيه تشغيل أي سكربت.
- **الترويسات:** `Content-Security-Policy`، `X-Frame-Options`، `X-Content-Type-Options`، `HSTS`، `Referrer-Policy`، `Permissions-Policy`.
- **حدود الاستخدام:** نموذج التواصل 5 رسائل/10 دقائق لكل IP، والإحصائيات 120/دقيقة.
- **الخصوصية:** الإحصائيات لا تخزّن IP ولا User-Agent؛ الزائر بصمة مشفّرة لا يمكن عكسها.
- **CORS مغلق** (كل شي على نفس الدومين)، و`APP_DEBUG=false` في الإنتاج.

# PDM — الباك إند (Laravel 12)

يخدم **الموقع** (`/`) و**لوحة التحكم** (`/admin/`) ويوفّر الـ API. الشرح الكامل للتشغيل والنشر في `README.md` بمجلد المشروع الرئيسي.

## الـ API العام (للموقع) — `/api`
| الطريقة | المسار | الوصف |
|---|---|---|
| GET | `/site` | النصوص، الأرقام، التواصل، الإعدادات، القصة |
| GET | `/slider` | السلايدر الرئيسي جاهزاً للعرض |
| GET | `/projects` · `/projects/{slug}` | المشاريع المنشورة |
| POST | `/contact` | رسالة نموذج التواصل (تُحفظ وتُرسل بالبريد) |
| POST | `/track` | تسجيل مشاهدة صفحة للإحصائيات |

## API اللوحة — `/api/admin` (جلسة + CSRF)
`auth/login · auth/logout · auth/me · auth/change-password` · `site` (GET/PUT) · `site/reset` · `projects` (CRUD + `projects/order`) · `messages` · `media` · `users` · `analytics?range=7|30|90`

الصلاحيات: أي حساب يقرأ؛ المالك والمحرر يعدّلان المحتوى؛ المالك فقط يدير الحسابات ويعيد الضبط.

## ملفات مهمة
- `database/data/defaults.json` — المحتوى الأصلي (يُحمّل بالـ seeder وبزر «إعادة المحتوى للأصل»).
- `app/Support/` — `SiteContent` (مستند الموقع)، `SliderBuilder`، `Analytics`، `UserAgent`.
- `app/Rules/` — `SafeUrl` و`SafeTree` (فحص الروابط والمحتوى).
- `app/Http/Middleware/` — `SecurityHeaders` و`EnsureRole`.
- حزمة `laravel/sanctum` لم تعد مستخدمة (الدخول بجلسة عادية)؛ يمكن حذفها بـ `composer remove laravel/sanctum`.

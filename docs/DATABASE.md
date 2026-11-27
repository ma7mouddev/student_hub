# قاعدة البيانات

## المحرك والإعدادات

- MariaDB 10.11 المرفق مع XAMPP (منفذ 3306 افتراضيًا).
- جميع الجداول من نوع InnoDB.
- الترميز `utf8mb4` والترتيب `utf8mb4_unicode_ci`.
- كل قيم `DATETIME` تُخزَّن بتوقيت UTC، ويُعرض الوقت بتوقيت `Africa/Cairo`.
- الاتصال يتم عبر PDO من `app/Core/Database/Connection.php`.
- إعدادات الاتصال في `config/database.php` فقط.

## ملفات الاستيراد

استورد بالترتيب من phpMyAdmin:

1. `database/01_create_database.sql`
2. `database/02_tables.sql`
3. `database/03_seed_data.sql`

الملفات لا تحتوي على `DROP TABLE` ولا تحذف بيانات موجودة. الملف الثاني
يستخدم `CREATE TABLE IF NOT EXISTS` ويضيف عمود `cover_image` إن لم يكن موجودًا.
الملف الثالث يستخدم `INSERT ... ON DUPLICATE KEY UPDATE` و`INSERT IGNORE`،
لذلك يمكن إعادة استيراده بأمان نسبيًا.

## الجداول

### `admins`

حسابات المدير والمعلمين.

| العمود | النوع | ملاحظات |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | المفتاح الأساسي |
| `name` | VARCHAR(120) | الاسم المعروض |
| `email` | VARCHAR(190) | فريد |
| `password_hash` | VARCHAR(255) | Argon2id |
| `role` | ENUM('super_admin','teacher') | صلاحية الحساب |
| `status` | ENUM('active','disabled') | الحساب المعطّل لا يسجل الدخول |
| `must_change_password` | TINYINT(1) | يجبر تغيير كلمة المرور |
| `last_login_at` | DATETIME NULL | UTC |
| `created_at`, `updated_at` | DATETIME | UTC |

### `teacher_invitations`

دعوات المعلمين. يُخزَّن هاش SHA-256 للتوكن فقط، وتنتهي الدعوة بعد ساعة.

| العمود | النوع | ملاحظات |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | المفتاح الأساسي |
| `email` | VARCHAR(190) | بريد المدعو |
| `subject`, `grade_label` | VARCHAR(120) | المادة والصف |
| `token_hash` | CHAR(64) | فريد |
| `expires_at` | DATETIME | UTC |
| `accepted_at` | DATETIME NULL | UTC |
| `created_by` | BIGINT UNSIGNED | FK إلى `admins.id` |
| `created_at` | DATETIME | UTC |

### `categories`

التصنيفات ثنائية اللغة.

| العمود | النوع | ملاحظات |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | المفتاح الأساسي |
| `name_ar`, `name_en` | VARCHAR(120) | مطلوبان |
| `slug` | VARCHAR(140) | فريد |
| `description_ar`, `description_en` | VARCHAR(500) NULL | اختياريان |
| `accent` | ENUM('gold','teal','sage') | لون العرض |
| `status` | ENUM('active','hidden') | المخفي لا يظهر للعامة |
| `sort_order` | SMALLINT UNSIGNED | 0–999 |
| `created_at`, `updated_at` | DATETIME | UTC |

الفهرس `idx_categories_status_sort (status, sort_order)` يخدم ترتيب التصنيفات.

### `posts`

المقالات ثنائية اللغة.

| العمود | النوع | ملاحظات |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | المفتاح الأساسي |
| `category_id` | BIGINT UNSIGNED | FK إلى `categories.id` |
| `title_ar`, `title_en` | VARCHAR(200) | مطلوبان |
| `slug` | VARCHAR(180) | فريد |
| `excerpt_ar`, `excerpt_en` | VARCHAR(500) | مطلوبان |
| `body_ar`, `body_en` | MEDIUMTEXT | نص المقال |
| `cover_key` | VARCHAR(40) | من `config/media.php` |
| `cover_image` | VARCHAR(2048) NULL | رابط HTTPS أو مسار صورة مرفوعة |
| `reading_minutes` | TINYINT UNSIGNED | 1–60 |
| `status` | ENUM('published','draft') | حالة النشر |
| `is_featured` | TINYINT(1) | 0 أو 1 |
| `published_at` | DATETIME NULL | UTC |
| `created_at`, `updated_at` | DATETIME | UTC |

القيود:

- `fk_posts_category`: `ON UPDATE CASCADE`, `ON DELETE RESTRICT`.
- `chk_posts_published`: المقال المنشور يجب أن يكون له تاريخ نشر، والمسودة لا.
- `chk_posts_reading`: وقت القراءة بين 1 و60.
- `chk_posts_featured`: القيمة 0 أو 1.

الفهارس:

- `idx_posts_public (status, published_at)` للصفحة الرئيسية والأرشيف.
- `idx_posts_category (category_id, status, published_at)` لتصفية التصنيف.
- `idx_posts_featured (is_featured, status, published_at)` للمقال المميز.

### `activity_logs`

سجل النشاط الإداري.

| العمود | النوع | ملاحظات |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | المفتاح الأساسي |
| `admin_id` | BIGINT UNSIGNED NULL | FK إلى `admins.id` مع `ON DELETE SET NULL` |
| `action` | VARCHAR(60) | مثل `post.updated` |
| `subject` | VARCHAR(200) NULL | وصف مختصر |
| `ip_hash` | CHAR(64) | هاش IP مع مفتاح سري |
| `created_at` | DATETIME | UTC |

### `login_attempts`

بيانات تحديد محاولات الدخول.

| العمود | النوع | ملاحظات |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED | المفتاح الأساسي |
| `email` | VARCHAR(190) | البريد |
| `ip_hash` | CHAR(64) | هاش IP |
| `succeeded` | TINYINT(1) | 0 أو 1 |
| `attempted_at` | DATETIME | UTC |

الفهارس: `idx_login_email_time (email, attempted_at)` و
`idx_login_ip_time (ip_hash, attempted_at)`.

## العلاقات

```text
admins 1 ──── * activity_logs        (admin_id, ON DELETE SET NULL)
admins 1 ──── * teacher_invitations  (created_by, ON DELETE RESTRICT)
categories 1 ──── * posts            (category_id, ON DELETE RESTRICT)
```

`login_attempts` مستقل عن `admins` حتى يمكن تحديد محاولات البريد المجهول.

## البيانات الأولية

- حساب مدير واحد: `admin@studenthub.com`، وكلمة المرور الأولية موضحة في
  `README.md`، ويُجبر على تغييرها عند أول دخول.
- أربعة تصنيفات: البرمجة، الرياضيات، اللغات، مهارات الدراسة.
- ستة مقالات ثنائية اللغة: خمسة منشورة وواحد مسودة.

## نسخ احتياطي

استخدم phpMyAdmin: اختر قاعدة `student_learning_hub` ثم **Export**، واختر
صيغة SQL. احفظ النسخة خارج مجلد `public/`. لا ترفع النسخ إلى Git.

## استعلامات تحقق

```sql
SELECT COUNT(*) FROM information_schema.tables
 WHERE table_schema = 'student_learning_hub'
   AND table_name IN (
       'admins','teacher_invitations','categories','posts','activity_logs','login_attempts'
   );

SELECT status, COUNT(*) FROM posts GROUP BY status;

SELECT COUNT(*) FROM posts p
 LEFT JOIN categories c ON c.id = p.category_id
 WHERE c.id IS NULL;
```

النتيجة المتوقعة: ستة جداول، خمسة منشور وواحد مسودة، وصفر مقالات يتيمة.

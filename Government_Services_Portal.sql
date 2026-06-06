CREATE DATABASE IF NOT EXISTS Government_Services_Portal
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE Government_Services_Portal;

CREATE TABLE users (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    full_name      VARCHAR(100) NOT NULL,
    email          VARCHAR(150) NOT NULL UNIQUE,
    password       VARCHAR(255) NOT NULL,
    phone          VARCHAR(20)  DEFAULT NULL,
    role           ENUM('citizen','staff','admin') NOT NULL DEFAULT 'citizen',
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    category       VARCHAR(50) NOT NULL DEFAULT 'other',
    is_home        TINYINT(1) NOT NULL DEFAULT 0,
    is_active      TINYINT(1) NOT NULL DEFAULT 1,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE service_translations (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    service_id     INT NOT NULL,
    lang           VARCHAR(5)   NOT NULL,
    name           VARCHAR(200) NOT NULL,
    description    TEXT,
    requirements   TEXT,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    UNIQUE KEY uq_service_lang (service_id, lang)
);

CREATE TABLE service_fields (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    service_id     INT NOT NULL,
    field_name     VARCHAR(100) NOT NULL,
    field_label    VARCHAR(200) NOT NULL,
    field_type     ENUM('text','number','date','email','textarea','select','file') NOT NULL DEFAULT 'text',
    is_required    BOOLEAN NOT NULL DEFAULT 0,
    select_options TEXT,
    field_order    INT NOT NULL DEFAULT 0,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

CREATE TABLE service_requests (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    request_number VARCHAR(30)  NOT NULL UNIQUE,
    user_id        INT NOT NULL,
    service_id     INT NOT NULL,
    status         ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    notes          TEXT,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

CREATE TABLE request_data (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    request_id     INT NOT NULL,
    field_name     VARCHAR(100) NOT NULL,
    field_value    TEXT,
    FOREIGN KEY (request_id) REFERENCES service_requests(id) ON DELETE CASCADE
);

CREATE TABLE uploaded_files (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    request_id     INT NOT NULL,
    field_name     VARCHAR(100) NOT NULL,
    file_name      VARCHAR(255) NOT NULL,
    FOREIGN KEY (request_id) REFERENCES service_requests(id) ON DELETE CASCADE
);

CREATE TABLE news (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    is_published   BOOLEAN NOT NULL DEFAULT 1,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE news_translations (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    news_id    INT NOT NULL,
    lang       VARCHAR(5) NOT NULL,
    title      VARCHAR(255) NOT NULL,
    content    TEXT,
    FOREIGN KEY (news_id) REFERENCES news(id) ON DELETE CASCADE,
    UNIQUE KEY uq_news_lang (news_id, lang)
);

CREATE TABLE announcements (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    start_date     DATE NOT NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE announcement_translations (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    announcement_id    INT NOT NULL,
    lang               VARCHAR(5) NOT NULL,
    title              VARCHAR(255) NOT NULL,
    description        TEXT,
    FOREIGN KEY (announcement_id) REFERENCES announcements(id) ON DELETE CASCADE,
    UNIQUE KEY uq_ann_lang (announcement_id, lang)
);



-- Demo accounts (passwords below are bcrypt hashes)
-- admin@demo.com   → password: Admin@1234
-- staff@demo.com   → password: Staff@1234
-- DO NOT use these credentials in a production environment
INSERT INTO users (full_name, email, password, phone, role, created_at) VALUES
('Admin Demo',  'admin@demo.com', '$2y$10$tVErAXlYPEmFGqGukPaM9uhfxkQkSM5VTbd2FJzweDxs4L7Ju4HQK', '0900000001', 'admin', '2025-01-01 08:00:00'),
('Staff Demo',  'staff@demo.com', '$2y$10$FmYlgWyy6w.w8TD5y8RoD.nGE9.7N8o6qzG0IhaDYD6QutvVg70.2', '0900000002', 'staff', '2025-01-10 08:30:00');


INSERT INTO services (category, is_home, is_active, created_at) VALUES
('documents',    1, 1, '2025-01-01 08:00:00'),  -- 1: بطاقة هوية / كارتی نیشتمانی
('documents',    1, 1, '2025-01-01 08:00:00'),  -- 2: عقد زواج / گرێبەستی هاوسەرگیری
('documents',    1, 1, '2025-01-01 08:00:00'),  -- 3: شهادة ميلاد / بڕوانامەی لەدایكبوون
('documents',    0, 1, '2025-01-01 08:00:00'),  -- 4: جواز سفر / پاسپۆرت
('health',      0, 1, '2025-01-01 08:00:00'),  -- 5: بطاقة تأمين صحي / كارتی تەندروستی
('education',   1, 1, '2025-01-01 08:00:00'),  -- 6: تسجيل مدرسي / ناوتۆماركردنی قوتابخانە
('finance',     0, 1, '2025-01-01 08:00:00'),  -- 7: استعلام ضريبي / پرسیاركردن لە باج
('other',       0, 1, '2025-01-01 08:00:00');  -- 8: رخصة قيادة / مۆڵەتی شۆفێری



INSERT INTO service_translations (service_id, lang, name, description, requirements) VALUES
(1,  'ar', 'بطاقة الهوية الوطنية',
 'تقدم بطلب للحصول على بطاقة هوية وطنية جديدة أو تجديد بطاقة حالية. هذه البطاقة وثيقة أساسية للوصول إلى جميع الخدمات الحكومية.',
 'صورة شخصية حديثة بحجم جواز السفر\nشهادة ميلاد أصلية\nإثبات سكن (فاتورة خدمات أو عقد إيجار)\nإيصال دفع الرسوم'),

(2,  'ar', 'تسجيل عقد الزواج',
 'تسجيل عقد الزواج والحصول على وثيقة زواج معتمدة رسمياً ومعترف بها من قبل جميع المؤسسات الحكومية.',
 'عقد الزواج الأصلي الموقع من المأذون\nبطاقات الهوية الوطنية للزوجين\nشاهدان بالغان يحملان هويات سارية\nصور حديثة للطرفين'),

(3,  'ar', 'إصدار شهادة ميلاد',
 'طلب شهادة ميلاد رسمية لمولود جديد أو الحصول على نسخة بدل فاقد لسجل ميلاد حالي.',
 'سجل ولادة من المستشفى أو تقرير طبي\nبطاقات الهوية الوطنية للوالدين\nشهادة طبية موقعة من الطبيب المعالج'),

(4,  'ar', 'طلب جواز سفر',
 'تقدم بطلب للحصول على جواز سفر جديد أو تجديد جواز سفر منتهي الصلاحية. تستغرق المعالجة العادية 10 أيام عمل؛ تتوفر خدمة سريعة.',
 'بطاقة الهوية الوطنية الحالية\nصورتان شخصيتان حديثتان بحجم جواز السفر (خلفية بيضاء)\nجواز السفر القديم (للتجديد)\nإيصال دفع الرسوم'),

(5,  'ar', 'بطاقة التأمين الصحي',
 'تقدم بطلب أو جدد بطاقة التأمين الصحي الصادرة عن الحكومة والتي تخول حاملها الحصول على رعاية طبية مدعومة.',
 'بطاقة الهوية الوطنية\nفاتورة خدمات حديثة كإثبات للعنوان\nوثائق توظيف أو إثبات دخل'),

(6,  'ar', 'التسجيل المدرسي',
 'تسجيل الأطفال في المدارس الحكومية للعام الدراسي القادم. يفتح باب التسجيل سنوياً في شهر يونيو.',
 'شهادة ميلاد الطالب\nصورتان شخصيتان حديثتان بحجم جواز السفر\nإثبات سكن\nالسجلات المدرسية السابقة (للمنقولين)'),

(7,  'ar', 'الاستعلام عن الحالة الضريبية',
 'تحقق من التزاماتك الضريبية الحالية أو الأرصدة المستحقة أو حالة براءة الذمة الضريبية.',
 'بطاقة الهوية الوطنية\nالرقم الضريبي\nرقم السجل التجاري (لأصحاب الأعمال)'),

(8,  'ar', 'طلب رخصة قيادة',
 'تقدم بطلب للحصول على رخصة قيادة جديدة أو تجديد رخصة حالية. يشمل كلاً من رخص المركبات الخاصة والتجارية.',
 'بطاقة الهوية الوطنية\nشهادة لياقة طبية\nشهادة اجتياز اختبار القيادة\nإيصال دفع الرسوم');


INSERT INTO service_translations (service_id, lang, name, description, requirements) VALUES
(1,  'ku', 'كارتی نیشتمانی',
 'داواكاری پێشكەش بكە بۆ بەدەستهێنانی كارتی نیشتمانی نوێ یان نوێكردنەوەی كارتێكی هەبوو. ئەم كارتە بەڵگەنامەیەكی سەرەكییە بۆ گەیشتن بە هەموو خزمەتگوزارییە حكومییەكان.',
 'وێنەیەكی كەسیی نوێ بە قەبارەی پاسپۆرت\nبڕوانامەی لەدایكبوونی ڕەسەن\nبەڵگەی نیشتەجێبوون (پسوولەی خزمەتگوزارییەكان یان گرێبەستی كرێ)\nپسوولەی پارەدان'),

(2,  'ku', 'تۆماركردنی گرێبەستی هاوسەرگیری',
 'تۆماركردنی گرێبەستی هاوسەرگیری و وەرگرتنی بەڵگەنامەیەكی هاوسەرگیری فەرمی و باوەڕپێكراو لەلایەن هەموو دامەزراوە حكومییەكانەوە.',
 'گرێبەستی هاوسەرگیری ڕەسەن واژۆكراو لەلایەن مامۆستای ئایینی\nكارتی نیشتمانی هەردوو هاوسەر\nدوو شایەتحاڵی پێگەیشتوو كە ناسنامەی كارپێكراویان هەبێت\nوێنەی نوێی هەردوو لا'),

(3,  'ku', 'دەركردنی بڕوانامەی لەدایكبوون',
 'داواكردنی بڕوانامەی لەدایكبوونی فەرمی بۆ منداڵی تازە لەدایكبوو یان وەرگرتنی وێنەیەكی لەبری ونبوو بۆ تۆمارێكی لەدایكبوونی هەبوو.',
 'تۆماری لەدایكبوونی نەخۆشخانە یان ڕاپۆرتی پزیشكی\nكارتی نیشتمانی دایك و باوك\nبڕوانامەی پزیشكی واژۆكراو لەلایەن پزیشكی چارەسەركار'),

(4,  'ku', 'داواكاری پاسپۆرت',
 'داواكاری پێشكەش بكە بۆ وەرگرتنی پاسپۆرتی نوێ یان نوێكردنەوەی پاسپۆرتێكی بەسەرچوو. مامەڵەی ئاسایی ١٠ ڕۆژی كاركردنی پێویستە؛ خزمەتگوزاری خێراش بەردەستە.',
 'كارتی نیشتمانی كارپێكراو\nدوو وێنەی كەسیی نوێ بە قەبارەی پاسپۆرت (پاشبنەمای سپی)\nپاسپۆرتی كۆن (بۆ نوێكردنەوە)\nپسوولەی پارەدان'),

(5,  'ku', 'كارتی دڵنیایی تەندروستی',
 'داواكاری پێشكەش بكە یان كارتی دڵنیایی تەندروستی حكومی نوێ بكەرەوە كە هەڵگرەكەی مافی چارەسەری پزیشكی پاڵپشتیكراوی هەیە.',
 'كارتی نیشتمانی\nپسوولەیەكی نوێی خزمەتگوزارییەكان وەك بەڵگەی ناونیشان\nبەڵگەنامەی دامەزراندن یان سەلماندنی داهات'),

(6,  'ku', 'ناوتۆماركردنی قوتابخانە',
 'ناوتۆماركردنی منداڵان لە قوتابخانە حكومییەكان بۆ ساڵی خوێندنی داهاتوو. پرۆسەی ناوتۆماركردن ساڵانە لە مانگی حوزەیران دەست پێدەكات.',
 'بڕوانامەی لەدایكبوونی قوتابی\nدوو وێنەی كەسیی نوێ بە قەبارەی پاسپۆرت\nبەڵگەی نیشتەجێبوون\nتۆمارەكانی پێشووی قوتابخانە (بۆ گواستنەوە)'),

(7,  'ku', 'پرسیاركردن لە دۆخی باج',
 'بەدواداچوون بكە بۆ پابەندبوونە باجییەكانی ئێستات، ئەو بڕانەی لەسەرتە، یان دۆخی پاكتاوكردنی باج.',
 'كارتی نیشتمانی\nژمارەی تۆماری باج\nژمارەی تۆماری بازرگانی (بۆ خاوەن كارەكان)'),

(8,  'ku', 'داواكاری مۆڵەتی شۆفێری',
 'داواكاری پێشكەش بكە بۆ مۆڵەتی شۆفێری نوێ یان نوێكردنەوەی مۆڵەتێكی هەبوو. مۆڵەتی ئۆتۆمبێلی تایبەت و بازرگانی دەگرێتەوە.',
 'كارتی نیشتمانی\nبڕوانامەی شیاوی پزیشكی\nبڕوانامەی دەرچوون لە تاقیكردنەوەی شۆفێری\nپسوولەی پارەدان');


INSERT INTO service_translations (service_id, lang, name, description, requirements) VALUES
(1,  'en', 'National ID Card',
 'Apply for a new national identity card or renew an existing one. This card is an essential document for accessing all government services.',
 'Recent passport-size photograph\nOriginal birth certificate\nProof of residence (utility bill or lease agreement)\nFee payment receipt'),

(2,  'en', 'Marriage Certificate Registration',
 'Register a marriage contract and receive an officially certified marriage document recognized by all government institutions.',
 'Original marriage contract signed by officiant\nNational ID cards of both spouses\nTwo adult witnesses with valid IDs\nRecent photographs of both parties'),

(3,  'en', 'Birth Certificate Issuance',
 'Request an official birth certificate for a newborn or obtain a duplicate of an existing birth record.',
 'Hospital birth record or medical report\nParents national ID cards\nMedical certificate signed by attending physician'),

(4,  'en', 'Passport Application',
 'Apply for a new passport or renew an expiring passport. Standard processing takes 10 business days; express service is available.',
 'Current national ID card\nTwo recent passport-size photographs (white background)\nOld passport (for renewal)\nFee payment receipt'),

(5,  'en', 'Health Insurance Card',
 'Apply for or renew a government-issued health insurance card that entitles the holder to subsidized medical care.',
 'National ID card\nRecent utility bill as proof of address\nEmployment or income documentation'),

(6,  'en', 'School Enrollment',
 'Enroll children in government schools for the upcoming academic year. Registration opens annually in June.',
 'Birth certificate of the student\nTwo recent passport-size photographs\nProof of residence\nPrevious school records (for transfers)'),

(7,  'en', 'Tax Status Inquiry',
 'Check your current tax obligations, outstanding balances, or tax clearance status.',
 'National ID card\nTax registration number\nBusiness registration number (for business owners)'),

(8, 'en', 'Driver License Application',
 'Apply for a new driver license or renew an existing one. Includes both private vehicle and commercial licenses.',
 'National ID card\nMedical fitness certificate\nPassed driving test certificate\nFee payment receipt');


INSERT INTO service_fields (service_id, field_name, field_label, field_type, is_required, select_options, field_order) VALUES
(1, 'full_name',   'Full Name / الاسم الكامل / ناوی تەواو',                          'text',     1, NULL, 1),
(1, 'birth_date',  'Date of Birth / تاريخ الميلاد / بەرواری لەدایکبوون',             'date',     1, NULL, 2),
(1, 'gender',      'Gender / الجنس / رەگەز',                                         'select',   1, 'Male / ذكر / نێر,Female / أنثى / مێ', 3),
(1, 'address',     'Current Residential Address / العنوان الحالي / ناونیشانی ئێستا', 'textarea', 1, NULL, 4),
(1, 'reason',      'Reason for Application / سبب الطلب / هۆکاری داواکاری',           'select',   1, 'First time / لأول مرة / یەکەم جار,Renewal / تجديد / نوێکردنەوە,Lost-Stolen / فاقد / وەرابووە,Damaged / تالف / خراپبووە', 5),
(1, 'birth_cert',  'Birth Certificate (scan) / شهادة الميلاد / بەڵگەی لەدایکبوون',  'file',     1, NULL, 6),
(1, 'photo',       'Recent Passport Photo / صورة شخصية حديثة / وێنەی تازە',         'file',     1, NULL, 7),
(1, 'notes',       'Additional Notes / ملاحظات إضافية / تێبینییە زیادەکان',          'textarea', 0, NULL, 8);


INSERT INTO service_fields (service_id, field_name, field_label, field_type, is_required, select_options, field_order) VALUES
(2, 'groom_name',     'Groom Full Name / اسم العريس كاملاً / ناوی زاوا بە تەواوی',          'text', 1, NULL, 1),
(2, 'bride_name',     'Bride Full Name / اسم العروس كاملاً / ناوی بووک بە تەواوی',           'text', 1, NULL, 2),
(2, 'marriage_date',  'Date of Marriage / تاريخ الزواج / بەرواری هاوسەرگیری',                'date', 1, NULL, 3),
(2, 'officiant_name', 'Officiant Name / اسم المأذون / ناوی تۆمارکەر',                        'text', 1, NULL, 4),
(2, 'contract_scan',  'Marriage Contract (scan) / عقد الزواج / گرێبەستی هاوسەرگیری',        'file', 1, NULL, 5),
(2, 'groom_id_scan',  'Groom ID Card (scan) / هوية العريس / کارتی ناسنامەی زاوا',           'file', 1, NULL, 6),
(2, 'bride_id_scan',  'Bride ID Card (scan) / هوية العروس / کارتی ناسنامەی بووک',            'file', 1, NULL, 7);


INSERT INTO service_fields (service_id, field_name, field_label, field_type, is_required, select_options, field_order) VALUES
(3, 'child_name',   'Child Full Name / اسم المولود كاملاً / ناوی منداڵ بە تەواوی',        'text',   1, NULL,              1),
(3, 'birth_date',   'Date of Birth / تاريخ الميلاد / بەرواری لەدایکبوون',                 'date',   1, NULL,              2),
(3, 'birth_place',  'Place of Birth (Hospital) / مكان الميلاد / شوێنی لەدایکبوون',        'text',   1, NULL,              3),
(3, 'gender',       'Gender / الجنس / رەگەز',                                              'select', 1, 'Male / ذكر / نێر,Female / أنثى / مێ', 4),
(3, 'father_name',  'Father Full Name / اسم الأب كاملاً / ناوی باوک بە تەواوی',           'text',   1, NULL,              5),
(3, 'mother_name',  'Mother Full Name / اسم الأم كاملاً / ناوی دایک بە تەواوی',           'text',   1, NULL,              6),
(3, 'hospital_doc', 'Hospital Birth Record / سجل الولادة / تۆمارنامەی لەدایکبوون',        'file',   1, NULL,              7);


INSERT INTO service_fields (service_id, field_name, field_label, field_type, is_required, select_options, field_order) VALUES
(4, 'full_name',        'Full Name (as on ID) / الاسم كما في الهوية / ناو وەک لە ناسنامەدا',     'text',   1, NULL, 1),
(4, 'national_id',      'National ID Number / رقم الهوية الوطنية / ژمارەی ناسنامە',               'text',   1, NULL, 2),
(4, 'birth_date',       'Date of Birth / تاريخ الميلاد / بەرواری لەدایکبوون',                     'date',   1, NULL, 3),
(4, 'application_type', 'Application Type / نوع الطلب / جۆری داواکاری',                           'select', 1, 'New Passport / جواز جديد / پاسپۆرتی نوێ,Renewal / تجديد / نوێکردنەوە,Emergency / طارئ / نائاگاھی', 4),
(4, 'travel_reason',    'Purpose of Travel / الغرض من السفر / مەبەستی گەشت',                     'select', 0, 'Tourism / سياحة / گەشتوگوزار,Business / أعمال / بازرگانی,Study / دراسة / خوێندن,Medical / علاجي / چارەسەری پزیشکی,Other / أخرى / جیتر', 5),
(4, 'id_scan',          'National ID (scan) / صورة الهوية / وێنەی ناسنامە',                      'file',   1, NULL, 6),
(4, 'old_passport',     'Old Passport (scan) / جواز قديم (للتجديد) / پاسپۆرتی کۆن (نوێکردنەوە)', 'file',   0, NULL, 7),
(4, 'photo',            'Passport Photo / صورة جواز السفر / وێنەی پاسپۆرت',                      'file',   1, NULL, 8);


INSERT INTO service_fields (service_id, field_name, field_label, field_type, is_required, select_options, field_order) VALUES
(5, 'full_name',         'Full Name / الاسم الكامل / ناوی تەواو',                           'text',   1, NULL, 1),
(5, 'national_id',       'National ID Number / رقم الهوية / ژمارەی ناسنامە',                'text',   1, NULL, 2),
(5, 'birth_date',        'Date of Birth / تاريخ الميلاد / بەرواری لەدایکبوون',              'date',   1, NULL, 3),
(5, 'employment_status', 'Employment Status / الحالة الوظيفية / دۆخی کار',                  'select', 1, 'Employed / موظف / کارکەر,Self-employed / عمل حر / خۆ کارکەر,Unemployed / عاطل / بێکار,Student / طالب / خوێندکار,Retired / متقاعد / پاشماوە', 4),
(5, 'employer_name',     'Employer Name (if employed) / جهة العمل / ناوی کارگێڕ',          'text',   0, NULL, 5),
(5, 'id_scan',           'National ID (scan) / صورة الهوية / وێنەی ناسنامە',               'file',   1, NULL, 6);


INSERT INTO service_fields (service_id, field_name, field_label, field_type, is_required, select_options, field_order) VALUES
(6, 'student_name',   'Student Full Name / اسم الطالب كاملاً / ناوی قوتابی بە تەواوی',         'text',     1, NULL, 1),
(6, 'birth_date',     'Student Date of Birth / تاريخ ميلاد الطالب / بەرواری لەدایکبوون',        'date',     1, NULL, 2),
(6, 'grade',          'Grade Applying For / الصف المراد التسجيل فيه / پلەی داواکراو',           'select',   1, 'Grade 1 / الصف الأول / پلەی ١,Grade 2 / الصف الثاني / پلەی ٢,Grade 3 / الصف الثالث / پلەی ٣,Grade 4 / الصف الرابع / پلەی ٤,Grade 5 / الصف الخامس / پلەی ٥,Grade 6 / الصف السادس / پلەی ٦,Grade 7 / الصف السابع / پلەی ٧,Grade 8 / الصف الثامن / پلەی ٨,Grade 9 / الصف التاسع / پلەی ٩,Grade 10 / الصف العاشر / پلەی ١٠,Grade 11 / الصف الحادي عشر / پلەی ١١,Grade 12 / الصف الثاني عشر / پلەی ١٢', 3),
(6, 'parent_name',    'Parent/Guardian Full Name / اسم ولي الأمر كاملاً / ناوی باپیر',          'text',     1, NULL, 4),
(6, 'parent_phone',   'Parent/Guardian Phone / هاتف ولي الأمر / مۆبایلی باپیر',                 'text',     1, NULL, 5),
(6, 'address',        'Home Address / عنوان السكن / ناونیشانی ماڵ',                             'textarea', 1, NULL, 6),
(6, 'previous_school','Previous School (if any) / المدرسة السابقة / قوتابخانەی پێشوو',          'text',     0, NULL, 7),
(6, 'birth_cert',     'Birth Certificate (scan) / شهادة الميلاد / بەڵگەی لەدایکبوون',          'file',     1, NULL, 8);


INSERT INTO service_fields (service_id, field_name, field_label, field_type, is_required, select_options, field_order) VALUES
(7, 'full_name',     'Full Name / Business Name / الاسم الكامل / ناو',                        'text',   1, NULL, 1),
(7, 'national_id',   'National ID / Business Reg. No. / الهوية / رقم السجل / ناسنامە',        'text',   1, NULL, 2),
(7, 'tax_number',    'Tax Registration Number / رقم التسجيل الضريبي / ژمارەی باجی',           'text',   1, NULL, 3),
(7, 'inquiry_type',  'Inquiry Type / نوع الاستعلام / جۆری داواکاری',                         'select', 1, 'Outstanding balance / رصيد مستحق / باڵانسی ماوە,Tax clearance certificate / براءة ذمة ضريبية / بەرەویبوونی باجی,Payment history / سجل المدفوعات / مێژووی پارەدان,Other / أخرى / جیتر', 4),
(7, 'year',          'Tax Year / السنة الضريبية / ساڵی باجی',                                'number', 1, NULL, 5),
(7, 'notes',         'Additional Details / تفاصيل إضافية / وردەکارییە زیادەکان',              'textarea',0, NULL, 6);


INSERT INTO service_fields (service_id, field_name, field_label, field_type, is_required, select_options, field_order) VALUES
(8, 'full_name',        'Full Name / الاسم الكامل / ناوی تەواو',                               'text',   1, NULL, 1),
(8, 'national_id',      'National ID Number / رقم الهوية / ژمارەی ناسنامە',                    'text',   1, NULL, 2),
(8, 'birth_date',       'Date of Birth / تاريخ الميلاد / بەرواری لەدایکبوون',                  'date',   1, NULL, 3),
(8, 'license_type',     'License Type / نوع الرخصة / جۆری مۆڵەت',                              'select', 1, 'Private vehicle / مركبة خاصة / ئوتۆمبێلی تایبەت,Motorcycle / دراجة نارية / موتڤسكل,Commercial vehicle / مركبة تجارية / ئوتۆمبێلی بازرگانی,Heavy truck / شاحنة ثقيلة / تایار', 4),
(8, 'application_type', 'Application Type / نوع الطلب / جۆری داواکاری',                       'select', 1, 'New license / رخصة جديدة / مۆڵەتی نوێ,Renewal / تجديد / نوێکردنەوە,Replacement (lost) / بديل (فاقد) / شوێنەوەگرتن', 5),
(8, 'medical_cert',     'Medical Fitness Certificate / شهادة اللياقة الطبية / بەڵگەی تەندروستی','file',  1, NULL, 6),
(8, 'id_scan',          'National ID (scan) / صورة الهوية / وێنەی ناسنامە',                   'file',   1, NULL, 7);


INSERT INTO news (is_published, created_at) VALUES
(1, '2025-01-15 08:00:00'),
(1, '2025-02-10 09:30:00'),
(1, '2025-03-05 10:00:00'),
(1, '2025-04-12 11:00:00'),
(1, '2025-05-20 08:30:00');


INSERT INTO news_translations (news_id, lang, title, content) VALUES
(1, 'en', 'Government Services Portal Officially Launched',
 'The Ministry of Digital Transformation is pleased to announce the official launch of the Government Services Portal. Citizens can now access over 10 key government services online, including national ID applications, medical appointment booking, and school enrollment. The portal is available 24/7 at portal.gov.'),
(1, 'ar', 'الإطلاق الرسمي لبوابة الخدمات الحكومية',
 'تعلن وزارة التحول الرقمي عن الإطلاق الرسمي لبوابة الخدمات الحكومية. أصبح بإمكان المواطنين الآن الوصول إلى أكثر من 10 خدمات حكومية رئيسية عبر الإنترنت، بما فيها طلبات بطاقة الهوية وحجز المواعيد الطبية والتسجيل المدرسي. البوابة متاحة على مدار الساعة.'),
(1, 'ku', 'دەرگای خزمەتگوزارییە حکومەتییەکان بە فەرمی کرایەوە',
 'وەزارەتی گۆڕانکاری دیجیتاڵ ئاگادارکردنەوەی فەرمی دەکات لە کردنەوەی دەرگای خزمەتگوزارییە حکومەتییەکان. هاوڵاتییان ئێستا دەتوانن بەرنامەیەکی زیادتر لە ١٠ خزمەتگوزاری حکومەتی سەرەکی بە ئینتەرنێت بگەن.'),


(2, 'en', 'New Health Insurance Card Service Now Available Online',
 'Citizens can now apply for government health insurance cards directly through the portal. The new service eliminates the need for in-person visits to health offices and significantly reduces processing time from 3 weeks to 5 business days.'),
(2, 'ar', 'خدمة بطاقة التأمين الصحي متاحة الآن إلكترونياً',
 'أصبح بإمكان المواطنين التقدم بطلبات بطاقة التأمين الصحي الحكومية مباشرة عبر البوابة. تلغي الخدمة الجديدة الحاجة إلى الزيارة الشخصية لمكاتب الصحة وتقلل وقت المعالجة من 3 أسابيع إلى 5 أيام عمل.'),
(2, 'ku', 'خزمەتگوزاری کارتی بیمەی تەندروستی ئێستا بە ئۆنلاین بەردەستە',
 'هاوڵاتییان ئێستا دەتوانن رەستەرانی کارتی بیمەی تەندروستی حکومەتی ڕاستەوخۆ لە ڕێگای دەرگاکەوە بکەن. خزمەتگوزارییە نوێیەکە پێویستی بە سەردانی کەسانەی ئۆفیسەکانی تەندروستی لەبین دەبات.'),


(3, 'en', 'Portal Reaches 500 Registered Citizens in First Month',
 'The Government Services Portal has reached a milestone of 500 registered citizens in its first month of operation. Over 300 service requests have been processed, with an approval rate of 85%. Officials thank all citizens for their trust and encourage more to register.'),
(3, 'ar', 'البوابة تصل إلى 500 مواطن مسجل في شهرها الأول',
 'وصلت بوابة الخدمات الحكومية إلى معلم بارز بتسجيل 500 مواطن في شهرها الأول من التشغيل. تمت معالجة أكثر من 300 طلب خدمة بمعدل موافقة بلغ 85%. يشكر المسؤولون جميع المواطنين على ثقتهم ويشجعون المزيد على التسجيل.'),
(3, 'ku', 'دەرگاکە لە مانگی یەکەمدا بە ٥٠٠ هاوڵاتیی تۆمارکراو گەیشت',
 'دەرگای خزمەتگوزارییە حکومەتییەکان لە مانگی یەکەمی کارکردنیدا بە ژمارەی ٥٠٠ هاوڵاتیی تۆمارکراو گەیشت. زیادتر لە ٣٠٠ داواکاری خزمەتگوزاری کارپێکراوە، لەگەڵ ڕێژەی ڕەزامەندییەکی ٨٥٪.'),


(4, 'en', 'Business Registration Service Added to Portal',
 'Entrepreneurs and business owners can now register new businesses or update existing business information entirely online. The service, available under the Finance category, covers sole proprietorships, partnerships, and limited liability companies.'),
(4, 'ar', 'إضافة خدمة تسجيل الأنشطة التجارية إلى البوابة',
 'يمكن لرواد الأعمال وأصحاب الأنشطة التجارية الآن تسجيل أعمال جديدة أو تحديث بيانات أعمال قائمة بالكامل عبر الإنترنت. الخدمة متاحة ضمن فئة المالية وتغطي المنشآت الفردية والشراكات والشركات ذات المسؤولية المحدودة.'),
(4, 'ku', 'خزمەتگوزاری تۆمارکردنی کارو ئیشەکان زیادکرا بۆ دەرگاکە',
 'وەبەرهێنەران و خاوەنی بازرگانییەکان ئێستا دەتوانن بازرگانییە نوێیەکان تۆمار بکەن یان زانیاری بازرگانییە هەییەکان بە تەواوی ئۆنلاین نوێ بکەنەوە.'),


(5, 'en', 'Planned System Upgrade for Improved Performance',
 'The portal will undergo a scheduled system upgrade on July 5th, 2025 from 1:00 AM to 4:00 AM. During this period, all services will be temporarily unavailable. The upgrade will bring improved performance, faster page loads, and enhanced security features. We apologize for any inconvenience.'),
(5, 'ar', 'ترقية مجدولة للنظام لتحسين الأداء',
 'ستخضع البوابة لترقية نظام مجدولة في 5 يوليو 2025 من الساعة 1:00 صباحاً حتى 4:00 صباحاً. خلال هذه الفترة ستكون جميع الخدمات غير متاحة مؤقتاً. ستجلب الترقية أداءً محسناً وتحميل أسرع للصفحات وميزات أمان محسّنة.'),
(5, 'ku', 'نوێکردنەوەی سیستەمی پلاندانراو بۆ باشترکردنی کارایی',
 'دەرگاکە لە ٥ی تەممووز ٢٠٢٥ لە کاتژمێر ١:٠٠ بەیانی تا ٤:٠٠ بەیانی نوێکردنەوەی سیستەمی پلاندانراوی تێیدەبێت. لە ئەم ماوەیەدا هەموو خزمەتگوزارییەکان بە کاتێکی کورتی بەردەست نابن.');



INSERT INTO announcements (start_date, created_at) VALUES
('2025-01-15', '2025-01-12 10:00:00'),
('2025-02-01', '2025-01-29 09:00:00'),
('2025-03-20', '2025-03-18 11:00:00'),
('2025-05-01', '2025-04-28 08:30:00'),
('2025-06-15', '2025-06-10 09:00:00');

INSERT INTO announcement_translations (announcement_id, lang, title, description) VALUES
(1, 'en', 'Portal Launch – Welcome!',
 'We are proud to welcome all citizens to the new Government Services Portal. You can now apply for essential government services from the comfort of your home. Register today and experience a simpler, faster way to interact with your government.'),
(1, 'ar', 'إطلاق البوابة – أهلاً وسهلاً!',
 'يسعدنا ترحيب جميع المواطنين في بوابة الخدمات الحكومية الجديدة. يمكنكم الآن التقدم بطلبات الخدمات الحكومية الأساسية من منازلكم. سجلوا اليوم وجربوا طريقة أبسط وأسرع للتعامل مع الحكومة.'),
(1, 'ku', 'کردنەوەی دەرگا – بەخێربێن!',
 'شانازی بە بەخێرهاتنی هەموو هاوڵاتییان دەکەین بۆ دەرگای خزمەتگوزارییە حکومەتییە نوێکە. ئێستا دەتوانن ئەزموون بکەن بۆ شێوازێکی سادەتر و خێراتر بۆ پەیوەندی لەگەڵ حکومەت.'),


(2, 'en', 'Office Hours Extended for Registration Support',
 'To support citizens during the portal launch, all civil service offices will extend their working hours to 6:00 PM on weekdays throughout February 2025. Staff will be available to assist with registration and any technical difficulties.'),
(2, 'ar', 'تمديد ساعات العمل لدعم التسجيل',
 'لدعم المواطنين خلال إطلاق البوابة، ستمدد جميع مكاتب الخدمات المدنية ساعات عملها حتى الساعة 6:00 مساءً خلال أيام الأسبوع طوال شهر فبراير 2025. سيكون الموظفون متاحين للمساعدة في التسجيل وأي صعوبات تقنية.'),
(2, 'ku', 'درێژکردنەوەی کاتژمێری ئۆفیس بۆ پشتیوانی تۆمارکردن',
 'بۆ پشتیوانی هاوڵاتییان لە کاتی کردنەوەی دەرگاکەدا، هەموو ئۆفیسەکانی خزمەتگوزاری مەدەنی کاتژمێری کارکردنیان بۆ ٦:٠٠ئێوارە درێژ دەکەنەوە.'),


(3, 'en', 'New Service: Certificate Verification Now Online',
 'Starting March 20th, citizens can submit academic and professional certificates for government verification entirely through the portal. This replaces the previous paper-based process and typically takes 3–5 business days to complete.'),
(3, 'ar', 'خدمة جديدة: التحقق من الشهادات أصبح إلكترونياً',
 'اعتباراً من 20 مارس، يمكن للمواطنين تقديم الشهادات الأكاديمية والمهنية للتحقق الحكومي بالكامل عبر البوابة. يحل هذا محل الإجراء الورقي السابق ويستغرق عادةً 3-5 أيام عمل.'),
(3, 'ku', 'خزمەتگوزاری نوێ: پشتڕاستکردنەوەی بەڵگەنامەکان ئێستا ئۆنلاینە',
 'لە ٢٠ی ئادار دەست پێدەکات، هاوڵاتییان دەتوانن بەڵگەنامەی خوێندن و پیشەیی بۆ پشتڕاستکردنەوەی حکومەتی رەستەرانی بکەن بە تەواوی لە ڕێگای دەرگاکەوە.'),


(4, 'en', 'Scheduled Maintenance – May 1st, 2:00–5:00 AM',
 'Routine maintenance will be performed on May 1st from 2:00 AM to 5:00 AM. During this window, the portal will be inaccessible. We recommend completing any pending applications before midnight on April 30th.'),
(4, 'ar', 'صيانة مجدولة – 1 مايو، 2:00-5:00 صباحاً',
 'ستُجرى صيانة دورية في 1 مايو من الساعة 2:00 صباحاً حتى 5:00 صباحاً. خلال هذه الفترة لن تكون البوابة متاحة. نوصي بإتمام أي طلبات معلقة قبل منتصف ليل 30 أبريل.'),
(4, 'ku', 'چاکسازی پلاندانراو – ١ی مایس، ٢:٠٠-٥:٠٠ بەیانی',
 'چاکسازی ئاسایی لە ١ی مایس لە کاتژمێر ٢:٠٠ بەیانی تا ٥:٠٠ بەیانی ئەنجام دەدرێت. لە ئەم ماوەیەدا دەرگاکە بەردەست نابێت.'),


(5, 'en', 'School Enrollment Period Opens June 15th',
 'Annual school enrollment for the 2025–2026 academic year opens on June 15th and closes July 31st. Parents are encouraged to complete registration online through the Education Services section. Schools will be assigned based on residential district and available capacity.'),
(5, 'ar', 'فتح فترة التسجيل المدرسي في 15 يونيو',
 'يفتح التسجيل المدرسي السنوي للعام الدراسي 2025-2026 في 15 يونيو ويُغلق في 31 يوليو. يُشجع الآباء على إتمام التسجيل إلكترونياً عبر قسم خدمات التعليم. ستُخصص المدارس بناءً على المنطقة السكنية والطاقة الاستيعابية المتاحة.'),
(5, 'ku', 'ماوەی تۆمارکردنی قوتابخانە لە ١٥ی حوزەیرانەوە کراوەتەوە',
 'تۆمارکردنی ساڵانەی قوتابخانە بۆ ساڵی خوێندنی ٢٠٢٥-٢٠٢٦ لە ١٥ی حوزەیران کراوەتەوە و لە ٣١ی تەممووز دادەخرێت. داواکاری تۆمارکردنی ئۆنلاین لەڕێگای بەشی خزمەتگوزارییە خوێندنیەکانەوە تەواو بکەن.');
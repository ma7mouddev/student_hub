-- ============================================================
-- Student Learning Hub
-- 03 - Default categories, demonstration articles and the
--      initial administrator account.
-- Import this file THIRD in phpMyAdmin.
-- Target: MariaDB 10.11 (the database bundled with XAMPP)
--
-- The initial administrator password is written in README.md.
-- The account is forced to change it at the first sign-in.
-- Rerunning this file does not reset an existing password.
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

USE `student_learning_hub`;

INSERT INTO `admins` (`name`, `email`, `password_hash`, `role`, `status`, `must_change_password`)
VALUES (
    'SLH Administrator',
    'admin@studenthub.com',
    '$argon2id$v=19$m=65536,t=4,p=1$Z3dORE44clNYV09sRU9Kag$6tks5fNasd6tupQVEZ74N7+PDXmv8uR8ZQhy/K04PBQ',
    'super_admin',
    'active',
    1
)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `role` = VALUES(`role`),
    `status` = 'active';

INSERT INTO categories (name_ar, name_en, slug, description_ar, description_en, accent, status, sort_order)
VALUES
    (
        'البرمجة',
        'Programming',
        'programming',
        'مداخل عملية إلى بناء البرامج وقراءة الشيفرة وتصحيح الأخطاء.',
        'Practical introductions to building software, reading code and debugging.',
        'teal',
        'active',
        10
    ),
    (
        'الرياضيات',
        'Mathematics',
        'mathematics',
        'براهين وأفكار أساسية تشرح لماذا تعمل الرياضيات، لا كيف نحسب فقط.',
        'Proofs and core ideas that explain why mathematics works, not only how to calculate.',
        'gold',
        'active',
        20
    ),
    (
        'اللغات',
        'Languages',
        'languages',
        'طرق هادئة لبناء مفرداتك وعادة القراءة بلغة ثانية.',
        'Calm methods for building vocabulary and a second-language reading habit.',
        'sage',
        'active',
        30
    ),
    (
        'مهارات الدراسة',
        'Study Skills',
        'study-skills',
        'استراتيجيات عملية للقراءة والمراجعة والتركيز أثناء التعلم.',
        'Practical strategies for reading, reviewing and focusing while you learn.',
        'gold',
        'active',
        40
    )
ON DUPLICATE KEY UPDATE
    name_ar = VALUES(name_ar),
    name_en = VALUES(name_en),
    description_ar = VALUES(description_ar),
    description_en = VALUES(description_en),
    accent = VALUES(accent),
    sort_order = VALUES(sort_order);

SET @cat_programming := (SELECT id FROM categories WHERE slug = 'programming');
SET @cat_mathematics := (SELECT id FROM categories WHERE slug = 'mathematics');
SET @cat_languages := (SELECT id FROM categories WHERE slug = 'languages');
SET @cat_study := (SELECT id FROM categories WHERE slug = 'study-skills');

INSERT IGNORE INTO posts
    (category_id, title_ar, title_en, slug, excerpt_ar, excerpt_en, body_ar, body_en,
     cover_key, reading_minutes, status, is_featured, published_at)
VALUES
    (
        @cat_study,
        'كيف تقرأ نصًا تقنيًا دون أن تتوه؟',
        'How to read a technical text without getting lost',
        'how-to-read-a-technical-text',
        'النص التقني ليس اختبار سرعة. هذه طريقة عملية لقراءته على ثلاث مراحل، مع خطوات يمكن تطبيقها اليوم.',
        'A technical text is not a speed test. Here is a practical three-pass method you can use today.',
        'كثيرًا ما نفتح نصًا تقنيًا ونبدأ من السطر الأول حتى نصل إلى آخره، ثم نكتشف أننا لم نحتفظ إلا بالقليل. السبب أن القراءة التقنية ليست قراءة سردية؛ إنها عملية بناء فهم.\n\n## اقرأ السؤال أولًا\n\nقبل الدخول في التفاصيل، اسأل: ما المشكلة التي يحاول النص حلّها؟ اكتب السؤال في ورقة خارجية. سيعمل هذا السؤال بوصلة أثناء القراءة، ويساعدك على تجاهل التفاصيل التي لا تخدمه في الجولة الأولى.\n\n## ثلاث جولات لا جولة واحدة\n\n- الجولة الأولى: اقرأ العناوين والمقدمة والخاتمة فقط، لترسم الخريطة.\n- الجولة الثانية: اقرأ الفقرات وعلّم على المفاهيم الجديدة.\n- الجولة الثالثة: أعد قراءة ما علّمت عليه، واكتب كل مفهوم بجملة من عندك.\n\n## اترك أثرًا\n\nبعد كل قسم، أغلق النص واسأل نفسك: ماذا تعلمت؟ إن لم تستطع الإجابة، فأنت لم تنتهِ من القسم بعد. اكتب جملة واحدة بخط يدك؛ الكتابة تكشف الفهم الوهمي أسرع من إعادة القراءة.\n\nالهدف ليس إنهاء النص، بل الخروج منه بخريطة ذهنية تستطيع استخدامها لاحقًا.',
        'We often open a technical text, read from the first line to the last, and then discover that very little stayed with us. Technical reading is not narrative reading; it is the work of building understanding.\n\n## Start with the question\n\nBefore the details, ask what problem the text is trying to solve. Write that question on a separate sheet. It becomes a compass while you read, and it helps you ignore details that do not serve the question on the first pass.\n\n## Three passes, not one\n\n- First pass: read only the headings, introduction and conclusion to draw the map.\n- Second pass: read the paragraphs and mark unfamiliar concepts.\n- Third pass: reread the marked sections and write each concept in your own sentence.\n\n## Leave a trace\n\nAfter each section, close the text and ask what you learned. If you cannot answer, the section is not finished. Write one sentence by hand; writing exposes false understanding faster than rereading.\n\nThe goal is not to finish the text. It is to leave with a mental map you can use later.',
        'books',
        6,
        'published',
        1,
        '2026-11-24 09:00:00'
    ),
    (
        @cat_programming,
        'خطواتك الأولى في PHP: من الفكرة إلى الصفحة',
        'First steps in PHP: from idea to page',
        'first-steps-in-php',
        'قبل أن تحفظ الدوال، افهم الرحلة: طلب يصل إلى الخادم، ومنطق يبني استجابة. هذه الخريطة تختصر شهورًا من التخبط.',
        'Before memorising functions, understand the journey: a request reaches the server, and logic builds a response.',
        'PHP ليست لغة سحرية؛ هي برنامج يعمل على الخادم، يقرأ الطلب ثم يبني استجابة. عندما تبدأ بهذه الصورة، تصبح كل صفحة واضحة: من أين تأتي البيانات، وأين تُعالج، وكيف تصل إلى المتصفح.\n\n## اطلب، ثم استجب\n\nعندما تفتح صفحة، يرسل المتصفح طلب HTTP إلى الخادم. يمر الطلب إلى Apache، ثم إلى ملف PHP. يقرأ الملف المدخلات، يتصل بقاعدة البيانات إن لزم، ثم يطبع HTML. كل ما يصل إلى المتصفح هو الاستجابة، لا الشيفرة نفسها.\n\n## افصل المنطق عن العرض\n\n- ضع الاتصال بقاعدة البيانات في طبقة مستقلة.\n- اكتب الاستعلامات في ملفات مخصصة، لا داخل قوالب HTML.\n- استخدم القوالب للعرض فقط، ومرّر إليها بيانات جاهزة.\n\nهذا الفصل يجعل التصحيح أسهل، ويمنع تكرار الاستعلامات في كل صفحة.\n\n## جرّب اليوم\n\nأنشئ صفحة تعرض عنوانًا وعددًا من قاعدة البيانات. ثم أضف نموذجًا يرسل قيمة جديدة. لا تنتقل إلى ميزة أخرى قبل أن تفهم كل سطر كتبته.\n\nالبرمجة ليست حفظًا؛ هي قدرة على تتبع مسار البيانات من الطلب إلى الاستجابة.',
        'PHP is not magic. It is a program running on the server: it reads a request, then builds a response. Once you hold that picture, every page becomes clearer — where the data comes from, where it is processed, and how it reaches the browser.\n\n## Request, then response\n\nWhen you open a page, the browser sends an HTTP request. Apache passes it to a PHP file. That file reads the input, talks to the database if needed, and prints HTML. The browser only receives the response, never the PHP source.\n\n## Separate logic from presentation\n\n- Keep the database connection in its own layer.\n- Write queries in dedicated files, not inside HTML templates.\n- Let templates handle presentation and receive prepared data.\n\nThis separation makes debugging easier and stops queries from being duplicated on every page.\n\n## Try it today\n\nBuild a page that displays a title and a count from the database. Then add a form that inserts a new value. Do not move to another feature until you understand every line you wrote.\n\nProgramming is not memorisation. It is the ability to trace data from request to response.',
        'coding',
        7,
        'published',
        0,
        '2026-11-21 09:00:00'
    ),
    (
        @cat_mathematics,
        'لماذا تعد البراهين جوهر الرياضيات؟',
        'Why proofs are the heart of mathematics',
        'why-proofs-matter',
        'الرياضيات ليست مجموعة أمثلة صحيحة؛ إنها سبب كونها صحيحة. البرهان هو الفرق بين الملاحظة والمعرفة.',
        'Mathematics is not a collection of correct examples; it is the reason they are correct. A proof separates observation from knowledge.',
        'يمكنك أن تجمع عددين زوجيين وتحصل على عدد زوجي، ثم تكرر التجربة عشر مرات. لكن التجربة لا تثبت أن النتيجة صحيحة دائمًا. البرهان هو ما يحوّل الملاحظة إلى معرفة.\n\n## ما البرهان؟\n\nالبرهان سلسلة خطوات منطقية تبدأ من تعريفات أو مسلّمات مقبولة، وتنتهي بالنتيجة المطلوبة. كل خطوة يجب أن تتبع من التي قبلها، لا من حدسنا أو من أمثلة سابقة.\n\n## مثال صغير\n\nليكن a وb عددين زوجيين. بحسب التعريف، يمكن كتابة a = 2m وb = 2n، حيث m وn عددان صحيحان. إذن a + b = 2m + 2n = 2(m + n). وبما أن m + n عدد صحيح، فإن a + b عدد زوجي. انتهى البرهان.\n\n## لماذا يهمك هذا؟\n\n- البرهان يعلّمك أن تسأل عن سبب صحة كل خطوة.\n- يكشف الحالات التي يفشل فيها الحدس.\n- يمنحك لغة دقيقة لشرح أفكارك للآخرين.\n\nحل المسائل مفيد، لكن كتابة البراهين هي التي تحوّلك من مستخدم للرياضيات إلى مشارك فيها.',
        'You can add two even numbers and get an even number, then repeat the experiment ten times. But repetition does not prove the result always holds. A proof is what turns observation into knowledge.\n\n## What is a proof?\n\nA proof is a chain of logical steps that begins with definitions or accepted axioms and ends with the required result. Every step must follow from the previous ones, not from intuition or earlier examples.\n\n## A small example\n\nLet a and b be even numbers. By definition, a = 2m and b = 2n for some integers m and n. Then a + b = 2m + 2n = 2(m + n). Since m + n is an integer, a + b is even. The proof is complete.\n\n## Why it matters\n\n- A proof teaches you to ask why each step is true.\n- It exposes the cases where intuition fails.\n- It gives you precise language for explaining ideas to others.\n\nSolving problems is useful, but writing proofs is what turns you from a user of mathematics into a participant.',
        'books',
        8,
        'published',
        0,
        '2026-11-18 09:00:00'
    );

INSERT IGNORE INTO posts
    (category_id, title_ar, title_en, slug, excerpt_ar, excerpt_en, body_ar, body_en,
     cover_key, reading_minutes, status, is_featured, published_at)
VALUES
    (
        @cat_languages,
        'كيف تبني عادة قراءة بالإنجليزية؟',
        'How to build an English reading habit',
        'building-an-english-reading-habit',
        'لا تحتاج إلى حفظ آلاف الكلمات قبل أن تبدأ. ابدأ بنص قصير تفهم معظمه، واجعل التكرار اليومي هو المحرك.',
        'You do not need thousands of words before you start. Begin with a short text you mostly understand, and let daily repetition do the work.',
        'أكبر خطأ يقع فيه متعلم اللغة هو انتظار المستوى المناسب قبل البدء بالقراءة. الحقيقة أن القراءة نفسها هي التي تبني ذلك المستوى، بشرط أن تختار ما يناسبك الآن.\n\n## اختر نصًا تفهم ثمانين بالمئة منه\n\nإذا كانت كل كلمة جديدة، ستتعب وتتوقف. وإذا لم تكن هناك كلمة جديدة، لن تتقدم. ابحث عن نص تفهم معظمه، بحيث تبقى الكلمات الغامضة قليلة بما يكفي لتحتملها.\n\n## عشر دقائق يوميًا\n\n- اقرأ في وقت ثابت، حتى يصبح الوقت إشارة للبدء.\n- لا تتوقف عند كل كلمة؛ ضع خطًا تحتها وأكمل الفكرة.\n- أعد قراءة النص نفسه بعد يومين، ستلاحظ ما لم تلاحظه أول مرة.\n\n## اجمع الكلمات من السياق\n\nبدلًا من قائمة كلمات منفصلة، اكتب الجملة التي واجهت فيها الكلمة. السياق يثبت المعنى، والقائمة المجردة تجعلك تحفظ ترجمة لا تستطيع استخدامها.\n\n## الاستمرار أهم من الشدة\n\nعشر دقائق كل يوم أفضل من ساعتين مرة في الأسبوع. العادة تتقوى بالتكرار الهادئ، لا بالجهد المفاجئ الذي ينتهي بعد أسبوع.',
        'The biggest mistake language learners make is waiting for the right level before they begin reading. Reading itself builds that level, provided you choose what fits you now.\n\n## Choose a text you understand eighty percent of\n\nIf every word is new, you will tire and stop. If no word is new, you will not grow. Look for a text you mostly understand, with just enough unknown words to stretch you.\n\n## Ten minutes a day\n\n- Read at a fixed time, until the time itself becomes a signal to begin.\n- Do not stop at every word; underline it and finish the idea.\n- Reread the same text two days later and notice what you missed the first time.\n\n## Collect words from context\n\nInstead of a separate word list, write the sentence where you met the word. Context fixes meaning; an isolated list makes you memorise a translation you cannot use.\n\n## Consistency beats intensity\n\nTen minutes every day is better than two hours once a week. A habit grows through calm repetition, not through a sudden effort that ends after a week.',
        'books',
        6,
        'published',
        0,
        '2026-11-14 09:00:00'
    ),
    (
        @cat_study,
        'التكرار المتباعد: أن تدرس أقل وتتذكر أكثر',
        'Spaced repetition: study less, remember more',
        'spaced-repetition',
        'النسيان ليس فشلًا في الذاكرة؛ إنه جزء من طبيعتها. التكرار المتباعد يعمل مع هذه الطبيعة بدلًا من مقاومتها.',
        'Forgetting is not a memory failure; it is part of how memory works. Spaced repetition works with that nature instead of fighting it.',
        'بعد دراسة معلومة جديدة، يبدأ النسيان سريعًا ثم يتباطأ. إذا راجعت المعلومة في اللحظة التي تكاد تنساها، فإنك تقوي مسارها الذهني بأقل جهد ممكن. هذا هو جوهر التكرار المتباعد.\n\n## كيف تطبقه؟\n\n- راجع بعد يوم من التعلم الأول.\n- ثم بعد ثلاثة أيام.\n- ثم بعد أسبوع.\n- ثم بعد شهر.\n\nلا تحتاج إلى تطبيق معقد؛ يمكنك كتابة المواعيد في تقويمك أو استخدام بطاقات مراجعة بسيطة.\n\n## الاسترجاع لا إعادة القراءة\n\nإعادة قراءة الملخص تشعرك بالألفة، لكنها لا تختبر ذاكرتك. أغلق المصدر واسأل نفسك: ما الفكرة؟ ما الخطوة التالية؟ ما المثال؟ ثم افتح المصدر وتحقق. هذا الجهد الصغير هو ما يثبت المعلومة.\n\n## ابدأ صغيرًا\n\nاختر خمس أفكار فقط من محاضرة واحدة، وراجعها بجدول واضح. إذا نجحت التجربة، وسّعها. الأنظمة الكبيرة تفشل غالبًا لأنها تبدأ كبيرة جدًا.\n\nالهدف ليس مراجعة أكثر، بل مراجعة في الوقت المناسب.',
        'After you learn something new, forgetting starts quickly and then slows down. If you review at the moment you are about to forget, you strengthen the memory with the least possible effort. That is the core of spaced repetition.\n\n## How to apply it\n\n- Review one day after the first learning session.\n- Then after three days.\n- Then after a week.\n- Then after a month.\n\nYou do not need a complex system; write the dates in a calendar or use simple review cards.\n\n## Retrieval, not rereading\n\nRereading a summary feels familiar, but it does not test your memory. Close the source and ask: what is the idea, what comes next, what is the example? Then open the source and check. That small effort is what fixes the material.\n\n## Start small\n\nChoose only five ideas from one lecture and review them on a clear schedule. If the experiment works, expand it. Large systems often fail because they start too large.\n\nThe goal is not more review. It is review at the right time.',
        'study',
        5,
        'published',
        0,
        '2026-11-10 09:00:00'
    ),
    (
        @cat_programming,
        'التصحيح بهدوء: خطوات عملية لقراءة الخطأ',
        'Debugging with calm: a practical way to read an error',
        'debugging-with-calm',
        'رسالة الخطأ ليست عقابًا؛ إنها وصف لما توقعه البرنامج وما حدث فعلًا. تعلم قراءتها قبل أن تبحث عن حل جاهز.',
        'An error message is not a punishment; it describes what the program expected and what actually happened. Learn to read it before searching for a ready-made fix.',
        'عندما يظهر الخطأ، تميل اليد إلى نسخ الرسالة والبحث عنها فورًا. لكن الرسالة غالبًا تحتوي على موقع المشكلة ونوعها. قراءتها بهدوء توفر وقتًا أكثر من أي بحث.\n\n## اقرأ الرسالة كاملة\n\nلا تتوقف عند السطر الأول. ابحث عن اسم الملف ورقم السطر ونوع الخطأ. في PHP، غالبًا ما يخبرك النوع إن كانت المشكلة في نوع قيمة أو ملف مفقود أو اتصال قاعدة بيانات.\n\n## أعد إنتاج المشكلة\n\nقبل التعديل، تأكد أنك تستطيع تكرار الخطأ بالخطوات نفسها. إذا اختفى الخطأ فجأة، فأنت لا تعرف سببه بعد، وقد يعود.\n\n## غيّر شيئًا واحدًا\n\n- اقرأ السطر الذي أشار إليه التقرير.\n- تحقق من القيمة قبل استخدامها.\n- جرّب تغييرًا واحدًا فقط، ثم أعد التشغيل.\n\nتغيير عدة أشياء معًا يجعل من المستحيل معرفة أيها حل المشكلة وأيها أدخل خطأ جديدًا.\n\n## اكتب ما تعلمته\n\nبعد الحل، اكتب سطرًا واحدًا: ما السبب؟ كيف اكتشفته؟ هذه الملاحظة الصغيرة تبني خبرتك أسرع من حل عشرين خطأ دون توقف.',
        'When an error appears, your hand may want to copy the message and search for it immediately. But the message often contains the location and type of the problem. Reading it calmly saves more time than any search.\n\n## Read the whole message\n\nDo not stop at the first line. Look for the file name, line number and error type. In PHP, the type often tells you whether the issue is a value, a missing file, or a database connection.\n\n## Reproduce the problem\n\nBefore changing anything, make sure you can repeat the error with the same steps. If it suddenly disappears, you do not yet know its cause, and it may return.\n\n## Change one thing\n\n- Read the line the report points to.\n- Check the value before it is used.\n- Try exactly one change, then run the program again.\n\nChanging several things at once makes it impossible to know which one fixed the problem and which one introduced a new one.\n\n## Write down what you learned\n\nAfter the fix, write one line: what was the cause, and how did you find it? That small note builds experience faster than solving twenty errors without pausing.',
        'coding',
        5,
        'draft',
        0,
        NULL
    );


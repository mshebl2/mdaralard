<?php
namespace Madar;

class DatabaseSeeder {

    public static function runIfNeeded(): void {
        try {
            $pdo = Database::get();

            // 1. Seed Articles if empty
            $articlesCount = (int)$pdo->query("SELECT COUNT(*) FROM `articles`")->fetchColumn();
            if ($articlesCount === 0) {
                self::seedArticles();
            }

            // 2. Seed Services if empty
            $servicesCount = (int)$pdo->query("SELECT COUNT(*) FROM `services`")->fetchColumn();
            if ($servicesCount === 0) {
                self::seedServices();
            }

            // 3. Ensure essential site settings exist without overwriting user customizations
            self::seedDefaultSettings();

            // 4. Ensure notification tables and schema columns exist
            NotificationService::ensureTableExists();

        } catch (\Throwable $e) {
            error_log("DatabaseSeeder error: " . $e->getMessage());
        }
    }

    public static function seedArticles(bool $force = false): int {
        $articles = [
            [
                'id' => 1,
                'title' => 'دليلك الشامل لتجهيز مستندات الاستيراد قبل وصول الباخرة',
                'slug' => 'import-documents-guide-before-vessel-arrival',
                'category' => 'إرشادات جمركية',
                'excerpt' => 'تعرف على الخطوات الميدانية الإلزامية لتجهيز بوالص الشحن والفواتير وشهادات سابر قبل رسو السفينة لتجنب رسوم الأرضيات وغرامات التأخير بالموانئ السعودية.',
                'content' => "## مقدمة وأهمية التجهيز المسبق\n\nتعد مرحلة التجهيز المسبق للوثائق الجمركية حجر الزاوية في نجاح عملية الاستيراد عبر الموانئ السعودية. إن انتظار وصول الباخرة ورسوها على رصيف الميناء قبل الشروع في فحص المستندات يكلف المستوردين آلاف الريالات في رسوم غرامات التأخير (Demurrage) ورسوم بقاء الحاويات على الأرضيات بالموانئ.\n\n### 1. المستندات الأساسية الإلزامية\n- **الفاتورة التجارية التفصيلية (Commercial Invoice):** يجب أن تشتمل على الأوصاف الدقيقة للبضائع باللغتين العربية والإنجليزية، شروط التسليم الدولية (Incoterms 2020)، العملة، ورقم السجل التجاري للمستورد.\n- **بوليصة الشحن البحرية (Bill of Lading):** سواء كانت بوليصة أصلية أو تنازل إلكتروني (Telex Release/Sea Waybill)، يجب مطابقة اسم المستورد تماماً مع السجل التجاري ورخصة الاستيراد.\n- **شهادة المنشأ المصادقة (Certificate of Origin):** صادرة من الغرفة التجارية أو الجهة الرسمية ببلد التصدير لإثبات المنشأ بدقة للاستفادة من الإعفاءات والاتفاقيات التجارية.\n- **بيان التعبئة (Packing List):** يوضح بالتفصيل عدد الطرود، الأوزان الإجمالية والصافية، وأرقام الحاويات والرصاصات الجمركية (Seals).\n\n### 2. التسجيل والربط بمنصة «سابر» (SABER)\nيتوجب على المستورد إصدار شهادات المطابقة للمنتجات الخاضعة للوائح الفنية عبر منصة سابر، وربط شهادة شحنة سابر الجمركية قبل إرسال البيان لهيئة الزكاة والضريبة والجمارك لضمان الفسح عبر المسار الأخضر الفوري.\n\n### 3. التفويض الإلكتروني عبر منصة «فسح» (FASAH)\nلا تنسَ إصدار تفويض رسمي لمؤسسة مدار الأرض للتخليص الجمركي عبر منصة فسح برقم رخصتنا المعتمد (4082) لتمكين فريقنا الميداني من بدء الإجراءات وسحب إذن التسليم الملاحي إلكترونياً.",
                'image_url' => 'images/services/sea_air_imports.jpg',
                'author_name' => 'مستشار الجمارك - مدار الأرض',
                'read_time_minutes' => 6,
                'is_published' => 1,
                'meta_title' => 'دليل مستندات الاستيراد قبل وصول الباخرة | مدار الأرض',
                'meta_description' => 'دليلك العملي لتجهيز مستندات الاستيراد والتخليص المسبق لتجنب غرامات الأرضيات في موانئ السعودية.',
                'views_count' => 1420
            ],
            [
                'id' => 2,
                'title' => 'كيف تحدد رمز النظام المنسق (HS Code) بدقة لتفادي الغرامات الجمركية',
                'slug' => 'how-to-determine-hs-code-accurately',
                'category' => 'التعريفة الجمركية',
                'excerpt' => 'يعد التصنيف الجمركي الخاطئ من أكثر الأسباب التي تؤدي إلى احتجاز الحاويات وفرض غرامات باهظة؛ إليك كيفية تحديد رمز التعريفة الجمركية وفق جداول الجمارك السعودية.',
                'content' => "## ما هو رمز النظام المنسق (HS Code)؟\n\nرمز النظام المنسق هو نظام ترميز دولي موحد يتكون من 6 أرقام رئيسية عالمياً، وتضيف إليه الجمارك السعودية والمجلس المالي الخليجي أرقاماً فرعية ليصل إلى 10 أو 12 رقماً لتحديد الرسوم الجمركية وضريبة القيمة المضافة والمتطلبات الإلزامية مثل موافقة هيئة الغذاء والدواء أو المواصفات والمقاييس.\n\n### مخاطر التصنيف الجمركي الخاطئ:\n1. **غرامات فروقات الرسوم:** إذا تم تصنيف بضاعة ذات رسم 15% على بند معفى بنسبة 0% فسيتم احتساب فرق الرسوم مع غرامة قد تصل إلى ضعف المبلغ.\n2. **التوجيه الإجباري للمسار الأحمر:** التصنيف المتضارب يُسقط الشحنة في مسار التفتيش اليدوي بالكامل مما يضيع وقتاً ثميناً.\n3. **تأخير إصدار إذن التسليم والفسح:** التعديل اللاحق للبند يتطلب مراجعة من لجنة التعريفة الجمركية.\n\n### نصيحة خبراء مدار الأرض:\nقدّم عينة أو الكتالوج الفني ومواصفات المادة الخام لفريق الاستشارات في مدار الأرض قبل التعاقد التجاري والشحن، لنوفر لك الرأي الاستشاري الملزم من الهيئة بدقة متناهية.",
                'image_url' => 'images/services/hs_code_consulting.jpg',
                'author_name' => 'إدارة التعريفة والالتزام',
                'read_time_minutes' => 8,
                'is_published' => 1,
                'meta_title' => 'كيف تحدد رمز النظام المنسق HS Code بدقة | مدار الأرض',
                'meta_description' => 'طريقة تحديد رمز البند الجمركي المنسق HS Code لتجنب غرامات الجمارك السعودية والفسح بالمسار الأخضر.',
                'views_count' => 980
            ],
            [
                'id' => 3,
                'title' => 'متطلبات شهادات المطابقة (سابر SABER) للمنتجات المستوردة',
                'slug' => 'saber-compliance-certificates-requirements',
                'category' => 'المواصفات والمقاييس',
                'excerpt' => 'شرح تفصيلي لمنظومة سابر الإلكترونية وكيفية إصدار شهادة المطابقة للمنتج (PCoC) وشهادة مطابقة الإرسالية (SCoC) لضمان انسيابية دخول بضائعك.',
                'content' => "## ما هي منصة سابر؟\n\nمنصة سابر هي البوابة الإلكترونية التابعة للهيئة السعودية للمواصفات والمقاييس والجودة (SASO)، والتي تهدف إلى ضمان سلامة المنتجات الاستهلاكية والتأكد من مطابقتها للوائح الفنية السعودية قبل دخولها الأسواق.\n\n### خطوات استخراج شهادات سابر:\n- **المرحلة الأولى: شهادة مطابقة المنتج (PCoC):** تصدر لمرة واحدة سنوياً لكل منتج خاضع للائحة الفنية بعد اجتياز الفحص المخبري لدى جهة تقويم مطابقة معتمدة.\n- **المرحلة الثانية: شهادة مطابقة الإرسالية (SCoC):** تصدر لكل شحنة مستوردة بالاعتماد على الفاتورة التجارية وبوليصة الشحن بعد التأكد من سريان شهادة PCoC للمنتجات المحتواة.\n\nنحن في مدار الأرض نتابع ربط رقم الإرسالية المسجل في سابر مع رقم البيان الجمركي آلياً في منصة فسح فور صدور إذن الفسح.",
                'image_url' => 'images/services/saber_sfda.jpg',
                'author_name' => 'فريق الاعتماد والمطابقة',
                'read_time_minutes' => 5,
                'is_published' => 1,
                'meta_title' => 'متطلبات شهادات سابر للمنتجات المستوردة | مدار الأرض',
                'meta_description' => 'شرح متطلبات شهادات سابر PCoC و SCoC للفسح الجمركي السريع في الموانئ والمطارات السعودية.',
                'views_count' => 1150
            ],
            [
                'id' => 4,
                'title' => 'الفرق بين الشحن الكامل (FCL) والشحن الجزئي (LCL) في الفسح الجمركي',
                'slug' => 'fcl-vs-lcl-customs-clearance-differences',
                'category' => 'حلول الشحن',
                'excerpt' => 'مقارنة بين شحن الحاويات الكاملة والشحنات المجمعة من حيث السرعة والتكلفة وإجراءات التخليص والمناولة في الموانئ السعودية.',
                'content' => "## هل تختار FCL أم LCL؟\n\nعند التخطيط لاستيراد البضائع، يواجه التاجر خيارين رئيسيين للشحن البحري:\n- **FCL (Full Container Load):** حاوية كاملة محجوزة لمستورد واحد.\n- **LCL (Less than Container Load):** شحن بضائع مجزأة ومشتركة داخل حاوية واحدة تضم عدة مستوردين.\n\n### المقارنة الجمركية الميدانية:\n1. **سرعة الفسح:** شحنات FCL تخرج أسرع بكثير لأن الحاوية تُسحب فوراً وتُفحص كوحدة واحدة، بينما تتطلب شحنات LCL تفريغ الحاوية المجمعة في ساحات الفرز والتجزئة داخل الميناء مما يضيف عادةً من يومين إلى 4 أيام عمل.\n2. **التكلفة:** LCL مناسبة للشحنات الصغيرة (أقل من 15 متر مكعب CBM)، بينما FCL أوفر اقتصادياً للشحنات الضخمة.\n3. **المسار الجمركي:** في FCL قد تحظى الشحنة بالمسار الأخضر، بينما LCL إذا احتجزت بضاعة أحد الشركاء في الحاوية لفحص خاص قد تتأخر باقي الطرود بالفرز.",
                'image_url' => 'images/reach_stacker.jpg',
                'author_name' => 'فريق العمليات البحرية',
                'read_time_minutes' => 7,
                'is_published' => 1,
                'meta_title' => 'الفرق بين FCL و LCL في التخليص الجمركي | مدار الأرض',
                'meta_description' => 'تعرف على الفرق بين الشحن بالحاويات الكاملة والمجزأة وإجراءات التخليص الجمركي لكل منهما.',
                'views_count' => 890
            ],
            [
                'id' => 5,
                'title' => 'إجراءات فسح المنتجات الغذائية والطبية عبر منصة هيئة الغذاء والدواء (SFDA)',
                'slug' => 'sfda-food-medical-clearance-procedures',
                'category' => 'لوائح تنظيمية',
                'excerpt' => 'المتطلبات الدقيقة لفسح الأغذية والمكملات والمستحضرات الدوائية والتجميلية في المملكة العربية السعودية عبر الربط الإلكتروني مع منصة فسح.',
                'content' => "## خصوصية شحنات الغذاء والدواء\n\nتخضع البضائع المصنفة كأغذية أو أدوية أو أجهزة طبية أو مستحضرات تجميل لرقابة مشددة من الهيئة العامة للغذاء والدواء (SFDA). أي نقص في إذن الاستيراد أو بطاقة البيان الملصقة على العبوات يؤدي حتماً إلى رفض الشحنة أو إعادتها لبلد المصدر.\n\n### الشروط الإلزامية:\n- الحصول على ترخيص مستودع ومستورد معتمد من هيئة الغذاء والدواء.\n- تسجيل المنتج والمصنع المصنع مسبقاً في النظام الإلكتروني للهيئة.\n- مطابقة بطاقة البيانات الغذائية للمواصفة القياسية الخليجية (اللغة العربية، تاريخ الصلاحية، المكونات، الحساسية).\n- حفظ الشحنات المبردة والمجمدة في درجات الحرارة المعتمدة ومتابعة أجهزة تسجيل الحرارة (Data Loggers).\n\nيقوم منسقونا بمرافقة مفتش هيئة الغذاء والدواء أثناء سحب العينات بالمنفذ لتسريع صدور نتيجة الفحص المخبري.",
                'image_url' => 'images/services/transit_freezones.jpg',
                'author_name' => 'مستشار الرقابة الدوائية والغذائية',
                'read_time_minutes' => 9,
                'is_published' => 1,
                'meta_title' => 'إجراءات فسح الغذاء والدواء SFDA | مدار الأرض',
                'meta_description' => 'شروط ومتطلبات فسح الأغذية والأجهزة الطبية ومستحضرات التجميل مع هيئة الغذاء والدواء السعودية.',
                'views_count' => 1220
            ],
            [
                'id' => 6,
                'title' => 'أهم أسباب تأخير الشحنات في الموانئ السعودية وكيفية تجنبها',
                'slug' => 'common-reasons-for-customs-delays-how-to-avoid',
                'category' => 'نصائح لوجستية',
                'excerpt' => 'استعراض لأبرز الأخطاء الشائعة التي يقع فيها المستوردون وتؤدي لتعطل الشحنات وكيف تضمن مدار الأرض مرور بضاعتك بانسيابية تامة.',
                'content' => "## لماذا تتعطل بعض الشحنات؟\n\nمن واقع أكثر من 15 عاماً من العمل اليومي في موانئ الدمام وجدة والمنافذ البرية والجوية، حددنا أكثر 5 أسباب لتأخير الفسح:\n1. عدم تطابق اسم المستورد أو السجل التجاري في بوليصة الشحن مع إذن التسليم.\n2. عدم توفر شهادة المنشأ الأصلية أو عدم تصديقها من الغرفة التجارية.\n3. التأخر في سداد رسوم إذن التسليم الملاحي للوكيل البحري.\n4. عدم استكمال متطلبات سابر أو هيئة الغذاء والدواء قبل تحرك البضاعة.\n5. نقص بيانات الفاتورة التفصيلية كرمز النظام المنسق والوزن الصافي لكل صنف.\n\nفي مدار الأرض نطبق نظام التدقيق المسبق للوثائق بمجرد شحن البضاعة في بلد التصدير، مما يضمن تصحيح أي خطأ قبل وصول الشحنة لأي منفذ سعودي.",
                'image_url' => 'images/services/land_transport.jpg',
                'author_name' => 'فريق المتابعة والحلول الميدانية',
                'read_time_minutes' => 6,
                'is_published' => 1,
                'meta_title' => 'أسباب تأخير الشحنات في الموانئ السعودية | مدار الأرض',
                'meta_description' => 'أهم أسباب تعطل وفسح الشحنات في الجمارك السعودية وكيفية تجنب رسوم الأرضيات والمخالفات.',
                'views_count' => 1640
            ]
        ];

        $inserted = 0;
        foreach ($articles as $art) {
            $existing = Database::fetch("SELECT id FROM `articles` WHERE `slug` = :s LIMIT 1", ['s' => $art['slug']]);
            if ($existing) {
                if ($force) {
                    Database::update('articles', [
                        'title' => $art['title'],
                        'category' => $art['category'],
                        'excerpt' => $art['excerpt'],
                        'content' => $art['content'],
                        'image_url' => $art['image_url'],
                        'author_name' => $art['author_name'],
                        'read_time_minutes' => $art['read_time_minutes'],
                        'is_published' => $art['is_published'],
                        'meta_title' => $art['meta_title'],
                        'meta_description' => $art['meta_description']
                    ], 'id = :id', ['id' => $existing['id']]);
                    $inserted++;
                }
            } else {
                Database::insert('articles', [
                    'title' => $art['title'],
                    'slug' => $art['slug'],
                    'category' => $art['category'],
                    'excerpt' => $art['excerpt'],
                    'content' => $art['content'],
                    'image_url' => $art['image_url'],
                    'author_name' => $art['author_name'],
                    'read_time_minutes' => $art['read_time_minutes'],
                    'is_published' => $art['is_published'],
                    'published_at' => date('Y-m-d H:i:s'),
                    'meta_title' => $art['meta_title'],
                    'meta_description' => $art['meta_description'],
                    'views_count' => $art['views_count'],
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                $inserted++;
            }
        }
        return $inserted;
    }

    public static function seedServices(bool $force = false): int {
        $services = [
            [
                'slug' => 'sea-air-imports',
                'title_ar' => 'تخليص الواردات البحرية والجوية',
                'title_en' => 'Sea & Air Import Clearance',
                'tag_ar' => 'موانئ ومطارات',
                'tag_en' => 'Ports & Airports',
                'short_desc_ar' => 'إنهاء الفسح الجمركي السريع للحاويات الكاملة (FCL) والشحنات المجزأة (LCL) عبر كافة موانئ ومطارات المملكة خلال 24-48 ساعة كحد أقصى مع الربط المسبق بمنصة فسح.',
                'short_desc_en' => 'Rapid customs clearance for FCL and LCL shipments across all major Saudi ports within 24-48 hours with direct FASAH integration.',
                'image_url' => 'images/services/sea_air_imports.jpg',
                'icon' => 'directions_boat',
                'badge_text' => '24-48 ساعة',
                'sort_order' => 1,
                'is_active' => 1
            ],
            [
                'slug' => 'exports-cargo',
                'title_ar' => 'تخليص وتجهيز الصادرات الوطنية',
                'title_en' => 'National Export Clearance',
                'tag_ar' => 'دعم الصادرات',
                'tag_en' => 'Saudi Exports',
                'short_desc_ar' => 'دعم المصانع والشركات السعودية في تجهيز مستندات التصدير، وتوثيق شهادات المنشأ، وتيسير خروج الشحنات دون معوقات لوجستية.',
                'short_desc_en' => 'Dedicated support for Saudi manufacturers and exporters handling Certificates of Origin, export documentation, and smooth cross-border departure.',
                'image_url' => 'images/services/exports_cargo.jpg',
                'icon' => 'flight_takeoff',
                'badge_text' => 'مسار تصدير سريع',
                'sort_order' => 2,
                'is_active' => 1
            ],
            [
                'slug' => 'saber-sfda',
                'title_ar' => 'شهادات سابر وهيئة الغذاء والدواء (SABER & SFDA)',
                'title_en' => 'SABER & SFDA Compliance',
                'tag_ar' => 'شهادات ومطابقة',
                'tag_en' => 'Certificates & SABER',
                'short_desc_ar' => 'إصدار شهادات المطابقة للمنتجات (PCoC / SCoC) عبر منصة سابر، وتسجيل المستحضرات والأغذية والمستلزمات الطبية بهيئة الغذاء والدواء (SFDA).',
                'short_desc_en' => 'Issuing Product & Shipment Conformity Certificates via SABER, and registering food, cosmetics, and medical supplies with SFDA.',
                'image_url' => 'images/services/saber_sfda.jpg',
                'icon' => 'verified',
                'badge_text' => 'امتثال معتمد 100%',
                'sort_order' => 3,
                'is_active' => 1
            ],
            [
                'slug' => 'transit-freezones',
                'title_ar' => 'خدمات الترانزيت والمناطق الحرة واللوجستية',
                'title_en' => 'Transit & Free Zones Services',
                'tag_ar' => 'إيداع وترانزيت',
                'tag_en' => 'Transit & Bonded',
                'short_desc_ar' => 'تنظيم عبور البضائع (الترانزيت) عبر المنافذ الحدودية، وتخزين الشحنات بمستودعات الإيداع الجمركي مع تعليق الرسوم الجمركية نظامياً.',
                'short_desc_en' => 'Seamless transit management between regional borders, duty suspension, and bonded warehouse storage across bonded zones.',
                'image_url' => 'images/services/transit_freezones.jpg',
                'icon' => 'swap_horiz',
                'badge_text' => 'ترانزيت حدودي موثوق',
                'sort_order' => 4,
                'is_active' => 1
            ],
            [
                'slug' => 'hs-code-consulting',
                'title_ar' => 'الاستشارات الجمركية وبنود التعريفة (HS Code)',
                'title_en' => 'Customs Tariff & HS Code Consulting',
                'tag_ar' => 'استشارات متقدمة',
                'tag_en' => 'Advisory & HS Code',
                'short_desc_ar' => 'تحديد البند الجمركي الصحيح بدقة بالغة لتفادي فروقات الرسوم والغرامات، وتطبيق الإعفاءات الصناعية واتفاقيات التجارة الحرة بحرفية.',
                'short_desc_en' => 'Accurate HS code tariff classification to avoid penalty disputes, maximizing industrial exemptions and GCC free-trade advantages.',
                'image_url' => 'images/services/hs_code_consulting.jpg',
                'icon' => 'policy',
                'badge_text' => 'حماية من الغرامات',
                'sort_order' => 5,
                'is_active' => 1
            ]
        ];

        $inserted = 0;
        foreach ($services as $srv) {
            $existing = Database::fetch("SELECT id FROM `services` WHERE `slug` = :s LIMIT 1", ['s' => $srv['slug']]);
            if ($existing) {
                if ($force) {
                    Database::update('services', [
                        'title_ar' => $srv['title_ar'],
                        'title_en' => $srv['title_en'],
                        'tag_ar' => $srv['tag_ar'],
                        'tag_en' => $srv['tag_en'],
                        'short_desc_ar' => $srv['short_desc_ar'],
                        'short_desc_en' => $srv['short_desc_en'],
                        'image_url' => $srv['image_url'],
                        'icon' => $srv['icon'],
                        'badge_text' => $srv['badge_text'],
                        'sort_order' => $srv['sort_order'],
                        'is_active' => $srv['is_active']
                    ], 'id = :id', ['id' => $existing['id']]);
                    $inserted++;
                }
            } else {
                Database::insert('services', [
                    'slug' => $srv['slug'],
                    'title_ar' => $srv['title_ar'],
                    'title_en' => $srv['title_en'],
                    'tag_ar' => $srv['tag_ar'],
                    'tag_en' => $srv['tag_en'],
                    'short_desc_ar' => $srv['short_desc_ar'],
                    'short_desc_en' => $srv['short_desc_en'],
                    'image_url' => $srv['image_url'],
                    'icon' => $srv['icon'],
                    'badge_text' => $srv['badge_text'],
                    'sort_order' => $srv['sort_order'],
                    'is_active' => $srv['is_active']
                ]);
                $inserted++;
            }
        }
        return $inserted;
    }

    public static function seedDefaultSettings(): void {
        $defaults = [
            'site_name' => ['مؤسسة مدار الأرض للتخليص الجمركي', 'general'],
            'site_tagline' => ['تخليص جمركي موثوق وسريع لأعمال الاستيراد والتصدير عبر كافة منافذ المملكة', 'general'],
            'site_description' => ['نساعدك على تجهيز وتدقيق مستندات شحنتك ومتابعة إجراءات التخليص الجمركي باحترافية عبر كافة المنافذ الجوية والبحرية والبرية السعودية حتى الفسح النهائي بأسرع وقت وأقل تكلفة.', 'general'],
            'site_logo' => ['images/logo.png', 'identity'],
            'site_name' => ['مؤسسة مدار الأرض للتخليص الجمركي', 'general'],
            'site_tagline' => ['تخليص جمركي موثوق وسريع لأعمال الاستيراد والتصدير عبر كافة منافذ المملكة', 'general'],
            'site_description' => ['مؤسسة سعودية معتمدة ومتخصصة في تقديم خدمات التخليص الجمركي الشامل والنقل اللوجستي والاستشارات لكبرى الشركات في كافة موانئ ومنافذ المملكة.', 'general'],
            'logo_height' => ['52', 'identity'],
            'logo_footer_height' => ['54', 'identity'],
            'contact_phone' => ['+966 13 833 0000', 'contact'],
            'contact_mobile' => ['0555555555', 'contact'],
            'contact_whatsapp' => ['966555555555', 'contact'],
            'contact_email' => ['info@mdaralard.com', 'contact'],
            'contact_address' => ['المملكة العربية السعودية، الدمام، طريق الملك عبد العزيز، برج التجارة اللوجستي - الطابق 4', 'contact'],
            'license_number' => ['4082', 'general'],
            'cr_number' => ['2050119842', 'general'],
            'vat_number' => ['300182918200003', 'general'],
            'working_hours' => ['الأحد - الخميس: 08:00 ص - 05:00 م | العمليات الميدانية بالموانئ: 24/7', 'contact'],
            'ports_covered' => ['ميناء الملك عبد العزيز بالدمام، ميناء جدة الإسلامي، مطار الملك خالد بالرياض، مطار الملك فهد بالدمام، جمرك جسر الملك فهد، منفذ البطحاء', 'ports'],
            'announcement_text' => ['نستقبل معاملاتكم عبر كافة الموانئ البحرية والجوية والبرية على مدار الساعة مع خدمة التسعير والرد المباشر.', 'cms'],
            'announcement_enabled' => ['1', 'cms'],
            'social_whatsapp' => ['https://wa.me/966555555555', 'social'],
            'social_x' => ['https://x.com/madar_alard', 'social'],
            'social_linkedin' => ['https://linkedin.com/company/madar-alard', 'social'],
            'social_instagram' => ['https://instagram.com/madar_alard', 'social'],
            'social_facebook' => ['https://facebook.com/madar.alard', 'social'],
            'social_youtube' => ['', 'social'],
            'social_tiktok' => ['', 'social'],
            'social_telegram' => ['', 'social'],
            'google_map_embed' => ['https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3432.7639380963824!2d50.1009086!3d26.445825299999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e49fc77d442e385%3A0xad5aa80bedacf286!2z2YXZg9iq2Kgg2YXYr9in2LEg2KfZhNin2LHYtiDZhNmE2KrYrtmE2YrYtSDYp9mE2KzZhdix2YPZig!5e1!3m2!1sar!2ssa!4v1796047937501!5m2!1sar!2ssa', 'contact'],
            'google_map_title' => ['المقر الرئيسي - مكتب مدار الأرض للتخليص الجمركي', 'contact'],
            'google_map_address' => ['الدمام، طريق الملك عبد العزيز، المنطقة الشرقية، المملكة العربية السعودية', 'contact'],
            'google_map_enabled' => ['1', 'contact'],
            'hero_badge' => ['شريكك الجمركي الأول بالمملكة • رخصة 4082', 'cms'],
            'hero_title' => ["تخليص جمركي موثوق وسريع\nلأعمالك عبر كافة موانئ ومنافذ المملكة", 'cms'],
            'hero_subtitle' => ['نساعدك على تجهيز وتدقيق مستندات شحنتك ومتابعة إجراءات التخليص الجمركي باحترافية عبر كافة المنافذ الجوية والبحرية والبرية السعودية حتى الفسح النهائي بأسرع وقت وأقل تكلفة.', 'cms'],
            'hero_images' => ["images/hero_ship.jpg\nimages/reach_stacker.jpg\nimages/panoramic_containers.png\nimages/services/sea_air_imports.jpg", 'cms'],
            'hero_interval' => ['5000', 'cms'],
            'stat_years' => ['15+', 'cms'],
            'stat_years_label' => ['عاماً من الريادة الميدانية', 'cms'],
            'stat_declarations' => ['35,000+', 'cms'],
            'stat_declarations_label' => ['بيان جمركي مفسوح بنجاح', 'cms'],
            'stat_clearance_hours' => ['24-48', 'cms'],
            'stat_clearance_hours_label' => ['ساعة معدل الفسح القياسي', 'cms'],
            'about_title' => ['خبرة متكاملة في الدعم اللوجستي والتخليص الجمركي منذ أكثر من 15 عاماً', 'cms'],
            'about_desc' => ['انطلقت مؤسسة مدار الأرض للتخليص الجمركي لتكون الركيزة الموثوقة لقطاع الأعمال والتجارة في المملكة العربية السعودية. نحن لسنا مجرد وكيل تخليص، بل شريك استراتيجي يضمن انسيابية سلاسل الإمداد وتفادي غرامات الأرضيات والتأخير عبر المنافذ البحرية والجوية والبرية.', 'cms'],
            'feat1_title' => ['سرعة قياسية وإنهاء الفسح خلال 24 - 48 ساعة', 'cms'],
            'feat1_desc' => ['فريق عمل متواجد ميدانياً بالموانئ والمنافذ لإنهاء الإجراءات فور وصول الشحنة.', 'cms'],
            'feat2_title' => ['ربط فوري ومباشر مع منصة «فسح» و«سابر»', 'cms'],
            'feat2_desc' => ['تسريع إجراءات الفسح وتفادي غرامات الأرضيات من خلال المتابعة الرقمية المؤتمتة.', 'cms'],
            'feat3_title' => ['إخطارات ومتابعة لحظية (WhatsApp & SMS)', 'cms'],
            'feat3_desc' => ['تحديثات مباشرة لحالة الحاوية خطوة بخطوة من وصول الباخرة وحتى باب المستودع.', 'cms'],
            'meta_title' => ['مؤسسة مدار الأرض للتخليص الجمركي | رخصة معتمدة 4082', 'seo'],
            'meta_description' => ['مؤسسة مدار الأرض للتخليص الجمركي رخصة 4082. خدمات فسح فوري للشحنات البحرية والجوية والبرية بميناء الدمام، جدة، ومطار الرياض مع تجنب غرامات الأرضيات وشهادات سابر.', 'seo'],
            'meta_keywords' => ['تخليص جمركي, مخلص جمركي معتمد, تخليص جمركي ميناء الملك عبدالعزيز بالدمام, تخليص جمركي الدمام, تخليص جمركي ميناء جدة الإسلامي, تخليص جمركي مطار الملك خالد الرياض, تخليص جمركي جسر الملك فهد', 'seo']
        ];

        foreach ($defaults as $key => [$val, $grp]) {
            $row = Database::fetch("SELECT id FROM `site_settings` WHERE `setting_key` = :k LIMIT 1", ['k' => $key]);
            if (!$row) {
                Database::insert('site_settings', [
                    'setting_key' => $key,
                    'setting_value' => $val,
                    'setting_group' => $grp
                ]);
            }
        }

        // Auto-upgrade map setting to the official user-provided office location if currently set to placeholder
        $currMap = Database::fetch("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'google_map_embed' LIMIT 1");
        if ($currMap && (str_contains($currMap['setting_value'] ?? '', 'King+Abdulaziz+Port+Dammam') || empty($currMap['setting_value']))) {
            Database::update('site_settings', [
                'setting_value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3432.7639380963824!2d50.1009086!3d26.445825299999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e49fc77d442e385%3A0xad5aa80bedacf286!2z2YXZg9iq2Kgg2YXYr9in2LEg2KfZhNin2LHYtiDZhNmE2KrYrtmE2YrYtSDYp9mE2KzZhdix2YPZig!5e1!3m2!1sar!2ssa!4v1796047937501!5m2!1sar!2ssa'
            ], "setting_key = 'google_map_embed'");
            Database::update('site_settings', [
                'setting_value' => 'المقر الرئيسي - مكتب مدار الأرض للتخليص الجمركي'
            ], "setting_key = 'google_map_title'");
            Database::update('site_settings', [
                'setting_value' => 'الدمام، طريق الملك عبد العزيز، المنطقة الشرقية، المملكة العربية السعودية'
            ], "setting_key = 'google_map_address'");
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseDeliveryMode;
use App\Models\CourseDiscount;
use App\Models\CourseTranslation;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            // ==========================================
            // 1. Programming Fundamentals C++
            // ==========================================
            [
                'slug' => 'programming-fundamentals-cpp',
                'lectures_count' => 15,
                'is_active' => true,
                'delivery_modes' => json_encode(['online', 'offline', 'hybrid']),
                'default_price' => 349.99,
                'lecture_duration_hours' => 2,
                'translations' => [
                    'ar' => [
                        'title' => '🎓 أكاديمية كوديرا تك – أساسيات البرمجة بلغة C++',
                        'description' => 'هذا الدورة صديقة للمبتدئين وتقدم مفاهيم البرمجة باستخدام لغة C++ القوية. مصممة لبناء التفكير المنطقي ومهارات البرمجة من الصفر، بنهج عملي.',
                        'short_description' => 'دورة C++ للمبتدئين لبناء التفكير المنطقي ومهارات البرمجة من الصفر.',
                        'content' => 'أهداف الدورة:
                        بنهاية هذه الدورة، سيكون الطلاب قادرين على:
                        - فهم كيفية عمل البرمجة
                        - كتابة كود C++ فعال باستخدام الصيغة والمنطق الصحيحين
                        - حل المشكلات باستخدام التفكير المنظم
                        - بناء تطبيق وحدة تحكم أساسي باستخدام C++ والتعامل مع الملفات
                        - التعرف على مواضيع متقدمة مثل البرمجة الكائنية والخوارزميات
                        - توجيههم إلى مسار التعلم التالي

                        المشاريع والتقييم:
                        - تمارين صغيرة في كل محاضرة
                        - 3 اختبارات (بعد المحاضرة 5، 10، و13)
                        - المشروع النهائي (تطبيق وحدة تحكم باستخدام الملفات والدوال والمصفوفات)',
                        'final_output' => 'مشروع تخرج تطبيق وحدة تحكم (ماكينة الصراف الآلي، نظام المكتبة، إلخ)',
                        'duration' => '3 أشهر - 45 ساعة تدريبية',
                        'prerequisites' => 'لا توجد متطلبات سابقة. الدورة مصممة للمبتدئين تماماً.',
                        'target_audience' => 'الطلاب الذين يرغبون في تعلم البرمجة من الصفر، والمهتمين بتطوير البرمجيات، والراغبين في بناء أساس قوي في علوم الحاسب.',
                        'certificate' => 'شهادة إتمام معتمدة من أكاديمية كوديرا تك بعد اجتياز المشروع النهائي بنجاح.',
                        'course_goals' => json_encode([
                            'فهم كيفية عمل البرمجة',
                            'كتابة كود C++ فعال باستخدام الصيغة والمنطق الصحيحين',
                            'حل المشكلات باستخدام التفكير المنظم',
                            'بناء تطبيق وحدة تحكم أساسي باستخدام C++ والتعامل مع الملفات',
                            'التعرف على مواضيع متقدمة مثل البرمجة الكائنية والخوارزميات',
                            'توجيههم إلى مسار التعلم التالي',
                        ]),
                        'course_outline' => json_encode([
                            'المحاضرة 1: مقدمة في البرمجة و C++',
                            'المحاضرة 2: المتغيرات وأنواع البيانات والتعليقات',
                            'المحاضرة 3: المعاملات والتعبيرات',
                            'المحاضرة 4: العبارات الشرطية',
                            'المحاضرة 5: الحلقات',
                            'المحاضرة 6: المصفوفات',
                            'المحاضرة 7: السلاسل النصية والتعامل معها',
                            'المحاضرة 8: الدوال',
                            'المحاضرة 9: الاستدعاء الذاتي والدوال المدمجة',
                            'المحاضرة 10: المؤشرات',
                            'المحاضرة 11: التعامل مع الملفات + نبذة عن المشروع',
                            'المحاضرة 12: هياكل البيانات والخوارزميات (مقدمة)',
                            'المحاضرة 13: مقدمة في البرمجة الكائنية',
                            'المحاضرة 14: حل المشكلات وجلسة استكشاف الأخطاء',
                            'المحاضرة 15: مراجعة المشروع النهائي والخطوات التالية',
                        ]),
                    ],
                    'en' => [
                        'title' => '🎓 Codera Tech Academy – Programming Fundamentals with C++',
                        'description' => 'This course is a beginner-friendly program that introduces programming concepts using the powerful C++ language. It\'s designed to build logical thinking and programming skills from scratch, with a hands-on approach.',
                        'short_description' => 'Beginner-friendly C++ programming course building logical thinking and programming skills from scratch.',
                        'content' => 'Course Goals:
                    By the end of this course, students will:
                    - Understand how programming works
                    - Write functional C++ code using proper syntax and logic
                    - Solve problems using structured thinking
                    - Build a basic console application using C++ and file handling
                    - Be introduced to advanced topics like OOP and Algorithms
                    - Be guided to their next learning path

                    Assessment & Projects:
                    - Small exercises every lecture
                    - 3 Quizzes (after Lecture 5, 10, and 13)
                    - Final project (console app using files, functions, arrays, etc.)',
                        'final_output' => 'Graduation Console App (ATM, Library System, etc.)',
                        'duration' => '3 months - 45 training hours',
                        'prerequisites' => 'No prerequisites. This course is designed for complete beginners.',
                        'target_audience' => 'Students who want to learn programming from scratch, those interested in software development, and those who want to build a strong foundation in computer science.',
                        'certificate' => 'Certificate of completion from Codera Tech Academy after successfully passing the final project.',
                        'course_goals' => json_encode([
                            'Understand how programming works',
                            'Write functional C++ code using proper syntax and logic',
                            'Solve problems using structured thinking',
                            'Build a basic console application using C++ and file handling',
                            'Be introduced to advanced topics like OOP and Algorithms',
                            'Be guided to their next learning path',
                        ]),
                        'course_outline' => json_encode([
                            'Lecture 1: Introduction to Programming and C++',
                            'Lecture 2: Variables, Data Types & Comments',
                            'Lecture 3: Operators & Expressions',
                            'Lecture 4: Conditional Statements',
                            'Lecture 5: Loops',
                            'Lecture 6: Arrays',
                            'Lecture 7: Strings & String Manipulation',
                            'Lecture 8: Functions',
                            'Lecture 9: Recursion & Built-in Functions',
                            'Lecture 10: Pointers',
                            'Lecture 11: File Handling + Project Brief',
                            'Lecture 12: Data Structures & Algorithms (Intro)',
                            'Lecture 13: Introduction to OOP',
                            'Lecture 14: Problem Solving + Troubleshooting Session',
                            'Lecture 15: Final Project Review + Next Steps',
                        ]),
                    ],
                ],
                'pricing' => [
                    'online' => 299.99,
                    'offline' => 399.99,
                    'hybrid' => 349.99,
                ],
            ],

            // ==========================================
            // 2. AI Track
            // ==========================================
            [
                'slug' => 'ai-track-codera-tech',
                'lectures_count' => 39,
                'lecture_duration_hours' => 2,
                'is_active' => true,
                'delivery_modes' => json_encode(['online', 'offline', 'hybrid']),
                'default_price' => 899.99,
                'translations' => [
                    'ar' => [
                        'title' => '🤖 مسار الذكاء الاصطناعي في أكاديمية كوديرا تك',
                        'description' => 'دورة شاملة في الذكاء الاصطناعي تغطي أساسيات بايثون، تعلم الآلة، التعلم العميق، ومعالجة اللغات الطبيعية. بناء تطبيقات ذكاء اصطناعي عملية بما في ذلك روبوتات المحادثة وأنظمة التعرف على الصور.',
                        'short_description' => 'مسار الذكاء الاصطناعي الكامل من أساسيات بايثون إلى تعلم الآلة المتقدم وتطبيقات معالجة اللغات الطبيعية.',
                        'content' => 'أهداف الدورة:
                                بنهاية هذه الدورة، سيكون الطلاب قادرين على:
                                - إتقان برمجة بايثون للذكاء الاصطناعي
                                - تعلم تحليل البيانات باستخدام NumPy و Pandas
                                - بناء نماذج تعلم الآلة
                                - فهم مفاهيم التعلم العميق
                                - إنشاء تطبيقات معالجة اللغات الطبيعية باستخدام Hugging Face
                                - تطوير مشاريع الذكاء الاصطناعي في العالم الحقيقي

                                المشروع النهائي:
                                بناء روبوت محادثة فعال مع قدرات معالجة اللغات الطبيعية باستخدام جميع المهارات المكتسبة خلال الدورة.',
                        'final_output' => 'بناء روبوت محادثة فعال مع قدرات معالجة اللغات الطبيعية',
                        'duration' => '5 أشهر - 75 ساعة تدريبية',
                        'prerequisites' => 'لا توجد متطلبات سابقة. الدورة مصممة للمبتدئين تماماً، ولكن يُفضل معرفة أساسية باستخدام الكمبيوتر.',
                        'target_audience' => 'الطلاب والمهتمين بمجال الذكاء الاصطناعي وتحليل البيانات، والمطورين الراغبين في الانتقال إلى مجال AI، وأي شخص يريد بناء تطبيقات ذكاء اصطناعي عملية.',
                        'certificate' => 'شهادة إتمام معتمدة من أكاديمية كوديرا تك بعد اجتياز المشروع النهائي بنجاح.',
                        'course_goals' => json_encode([
                            'إتقان برمجة بايثون للذكاء الاصطناعي',
                            'تعلم تحليل البيانات باستخدام NumPy و Pandas',
                            'بناء نماذج تعلم الآلة',
                            'فهم مفاهيم التعلم العميق',
                            'إنشاء تطبيقات معالجة اللغات الطبيعية باستخدام Hugging Face',
                            'تطوير مشاريع الذكاء الاصطناعي في العالم الحقيقي',
                        ]),
                        'course_outline' => json_encode([
                            'الوحدة 1: أساسيات بايثون (3 جلسات -- 6 ساعات)',
                            'الوحدة 2: NumPy و Pandas (5 جلسات -- 10 ساعات)',
                            'الوحدة 3: تصور البيانات والتحليل الاستكشافي (4 جلسات -- 8 ساعات)',
                            'الوحدة 4: معالجة البيانات المسبقة والرؤى (3 جلسات -- 6 ساعات)',
                            'الوحدة 5: مقدمة في تعلم الآلة (3 جلسات -- 4.5 ساعات)',
                            'الوحدة 6: التعلم الخاضع للإشراف (8 جلسات -- 16 ساعة)',
                            'الوحدة 7: scikit-learn في الممارسة (4 جلسات -- 6 ساعات)',
                            'الوحدة 8: مقدمة في التعلم العميق (جلستان -- 4 ساعات)',
                            'الوحدة 9: Hugging Face لمعالجة اللغات الطبيعية (4 جلسات -- 8 ساعات)',
                            'الوحدة 10: المشروع النهائي -- بناء روبوت محادثة! (3 جلسات -- 6 ساعات)',
                        ]),
                    ],
                    'en' => [
                        'title' => '🤖 AI Track Model for Codera Tech',
                        'description' => 'Comprehensive AI course covering Python basics, machine learning, deep learning, and NLP. Build practical AI applications including chatbots and image recognition systems.',
                        'short_description' => 'Complete AI track from Python basics to advanced machine learning and NLP applications.',
                        'content' => 'Course Goals:
                            By the end of this course, students will:
                            - Master Python programming for AI
                            - Learn data analysis with NumPy and Pandas
                            - Build machine learning models
                            - Understand deep learning concepts
                            - Create NLP applications with Hugging Face
                            - Develop real-world AI projects

                            Final Project:
                            Build a functional Chatbot with NLP capabilities using all learned skills throughout the course.',
                        'final_output' => 'Build a functional Chatbot with NLP capabilities',
                        'duration' => '5 months - 75 training hours',
                        'prerequisites' => 'No prerequisites. This course is designed for complete beginners, though basic computer familiarity is recommended.',
                        'target_audience' => 'Students and professionals interested in AI and data analysis, developers looking to transition into AI, and anyone who wants to build practical AI applications.',
                        'certificate' => 'Certificate of completion from Codera Tech Academy after successfully passing the final project.',
                        'course_goals' => json_encode([
                            'Master Python programming for AI',
                            'Learn data analysis with NumPy and Pandas',
                            'Build machine learning models',
                            'Understand deep learning concepts',
                            'Create NLP applications with Hugging Face',
                            'Develop real-world AI projects',
                        ]),
                        'course_outline' => json_encode([
                            'Module 1: Python Basics (3 sessions -- 6 hours)',
                            'Module 2: NumPy & Pandas (5 sessions -- 10 hours)',
                            'Module 3: Data Visualization & EDA (4 sessions -- 8 hours)',
                            'Module 4: Data Preprocessing & Insights (3 sessions -- 6 hours)',
                            'Module 5: Introduction to Machine Learning (3 sessions -- 4.5 hours)',
                            'Module 6: Supervised Learning (8 sessions -- 16 hours)',
                            'Module 7: scikit-learn in Practice (4 sessions -- 6 hours)',
                            'Module 8: Introduction to Deep Learning (2 sessions -- 4 hours)',
                            'Module 9: Hugging Face for NLP (4 sessions -- 8 hours)',
                            'Module 10: Final Project -- Build a Chatbot! (3 sessions -- 6 hours)',
                        ]),
                    ],
                ],
                'pricing' => [
                    'online' => 899.99,
                    'offline' => 1199.99,
                    'hybrid' => 1049.99,
                ],
            ],

            // ==========================================
            // 3. PHP & MySQL Backend Development
            // ==========================================
            [
                'slug' => 'php-mysql-backend-development',
                'lectures_count' => 20,
                'lecture_duration_hours' => 3,
                'is_active' => true,
                'delivery_modes' => json_encode(['online', 'offline', 'hybrid']),
                'default_price' => 499.99,
                'translations' => [
                    'ar' => [
                        'title' => '🎓 أكاديمية كوديرا تك – دورة تطوير الواجهة الخلفية الكاملة باستخدام PHP و MySQL',
                        'description' => 'هذه الدورة صديقة للمبتدئين وتقدم مفاهيم الواجهة الخلفية باستخدام لغة PHP. مصممة لبناء مهارات المشاريع البسيطة من الصفر، بنهج عملي.',
                        'short_description' => 'دورة تطوير الواجهة الخلفية الكاملة باستخدام PHP و MySQL، بناء تطبيقات العالم الحقيقي.',
                        'content' => 'أهداف الدورة:
                            بنهاية هذه الدورة، سيكون الطلاب قادرين على:
                            - بناء مواقع ويب مدعومة بالواجهة الخلفية الكاملة مع أنظمة المصادقة
                            - تطوير واستهلاك واجهات برمجة التطبيقات
                            - اكتساب فهم قوي لإدارة قواعد البيانات
                            - توجيههم إلى مسار التعلم التالي

                            التقييم والمشاريع:
                            تقييم مستمر:
                            - تمارين صغيرة في كل محاضرة
                            - 3 اختبارات مجدولة بعد المحاضرة 5، 12، و18
                            - مشاريع رئيسية خلال الدورة
                            - مشروع تخرج نهائي',
                        'final_output' => 'موقع ويب مدعوم بالواجهة الخلفية الكاملة مع نظام مصادقة',
                        'duration' => '4 أشهر - 60 ساعة تدريبية',
                        'prerequisites' => 'لا توجد متطلبات سابقة. يُفضل معرفة أساسية بـ HTML و CSS ولكن ليس شرطاً.',
                        'target_audience' => 'الطلاب الراغبون في تعلم تطوير الواجهة الخلفية، والمهتمون ببناء تطبيقات ويب كاملة، والمطورون الأماميون الراغبون في توسيع مهاراتهم.',
                        'certificate' => 'شهادة إتمام معتمدة من أكاديمية كوديرا تك بعد اجتياز مشروع التخرج النهائي بنجاح.',
                        'course_goals' => json_encode([
                            'بناء مواقع ويب مدعومة بالواجهة الخلفية الكاملة مع أنظمة المصادقة',
                            'تطوير واستهلاك واجهات برمجة التطبيقات',
                            'اكتساب فهم قوي لإدارة قواعد البيانات',
                            'توجيههم إلى مسار التعلم التالي',
                        ]),
                        'course_outline' => json_encode([
                            'المحاضرة 1: مقدمة في الويب و PHP',
                            'المحاضرة 2: أساسيات PHP',
                            'المحاضرة 3: عمليات الملفات ومعالجة الأخطاء',
                            'المحاضرة 4: النماذج والمتغيرات الفائقة',
                            'المحاضرة 5: البرمجة الكائنية (OOP) - الجزء 1',
                            'المحاضرة 6: البرمجة الكائنية (OOP) - الجزء 2',
                            'المحاضرة 7: مفاهيم البرمجة الكائنية المتقدمة وأنماط التصميم',
                            'المحاضرة 8: تصميم قواعد البيانات والتطبيع',
                            'المحاضرة 9: MySQL و phpMyAdmin',
                            'المحاضرة 10: أساسيات SQL',
                            'المحاضرة 11: SQL المتقدم',
                            'المحاضرة 12: تكامل PHP-MySQL مع MySQLi',
                            'المحاضرة 13: تكامل PHP-MySQL مع PDO',
                            'المحاضرة 14: بناء تطبيق CRUD كامل',
                            'المحاضرة 15: أفضل ممارسات المصادقة والأمان',
                            'المحاضرة 16: إضافة المصادقة إلى تطبيقات CRUD',
                            'المحاضرة 17: مقدمة في واجهات برمجة التطبيقات',
                            'المحاضرة 18: تطوير واجهات برمجة التطبيقات المتقدمة والأمان',
                            'المحاضرة 19: مشروع مصغر - تطبيق مدعوم بواجهة برمجة التطبيقات وتصحيح الأخطاء',
                            'المحاضرة 20: النشر والإنتاج',
                        ]),
                    ],
                    'en' => [
                        'title' => '🎓 Codera Tech Academy – Complete PHP & MySQL Backend Development Course',
                        'description' => 'This course is a beginner-friendly program that introduces backend concepts using the PHP language. It\'s designed to build simple project skills from scratch, with a hands-on approach.',
                        'short_description' => 'Complete backend development course with PHP and MySQL, building real-world applications.',
                        'content' => 'Course Goals:
                            By the end of this course, students will:
                            - Build complete backend-powered websites with authentication systems
                            - Develop and consume APIs
                            - Gain strong understanding of database management
                            - Be guided to their next learning path

                            Assessment & Projects:
                            Continuous Assessment:
                            - Small exercises every lecture
                            - 3 Quizzes scheduled after Lecture 5, 12, and 18
                            - Major Projects throughout the course
                            - Final Graduation Project',
                        'final_output' => 'Complete backend-powered website with authentication system',
                        'duration' => '4 months - 60 training hours',
                        'prerequisites' => 'No prerequisites. Basic knowledge of HTML and CSS is recommended but not required.',
                        'target_audience' => 'Students who want to learn backend development, those interested in building full web applications, and front-end developers looking to expand their skills.',
                        'certificate' => 'Certificate of completion from Codera Tech Academy after successfully passing the final graduation project.',
                        'course_goals' => json_encode([
                            'Build complete backend-powered websites with authentication systems',
                            'Develop and consume APIs',
                            'Gain strong understanding of database management',
                            'Be guided to their next learning path',
                        ]),
                        'course_outline' => json_encode([
                            'Lecture 1: Introduction to Web & PHP',
                            'Lecture 2: PHP Basics',
                            'Lecture 3: File Operations & Error Handling',
                            'Lecture 4: Forms and Superglobals',
                            'Lecture 5: Object-Oriented Programming (OOP) - Part 1',
                            'Lecture 6: Object-Oriented Programming (OOP) - Part 2',
                            'Lecture 7: Advanced OOP Concepts & Design Patterns',
                            'Lecture 8: Database Design & Normalization',
                            'Lecture 9: MySQL & phpMyAdmin',
                            'Lecture 10: Basic SQL',
                            'Lecture 11: Advanced SQL',
                            'Lecture 12: PHP-MySQL Integration with MySQLi',
                            'Lecture 13: PHP-MySQL Integration with PDO',
                            'Lecture 14: Building a Complete CRUD Application',
                            'Lecture 15: Authentication & Security Best Practices',
                            'Lecture 16: Adding Authentication to CRUD Applications',
                            'Lecture 17: Introduction to APIs',
                            'Lecture 18: Advanced API Development & Security',
                            'Lecture 19: Mini Project - API-Powered Application & Debugging',
                            'Lecture 20: Deployment & Production',
                        ]),
                    ],
                ],
                'pricing' => [
                    'online' => 499.99,
                    'offline' => 649.99,
                    'hybrid' => 574.99,
                ],
            ],

            // ==========================================
            // 4. Computer Basics
            // ==========================================
            [
                'slug' => 'computer-basics',
                'lectures_count' => 6,
                'lecture_duration_hours' => 2,
                'is_active' => true,
                'delivery_modes' => json_encode(['online', 'offline']),
                'default_price' => 149.99,
                'translations' => [
                    'ar' => [
                        'title' => '🖥️ أكاديمية كوديرا تك – أساسيات الكمبيوتر',
                        'description' => 'هذه الدورة صديقة للمبتدئين وتقدم مفاهيم الكمبيوتر الأساسية للمبتدئين تماماً. مصممة لبناء المعرفة الرقمية ومهارات الكمبيوتر العملية من الصفر، بنهج عملي.',
                        'short_description' => 'دورة أساسيات الكمبيوتر للمبتدئين تماماً لبناء المهارات الرقمية.',
                        'content' => 'أهداف الدورة:
                            بنهاية هذه الدورة، سيكون الطلاب قادرين على:
                            - فهم كيفية عمل أجهزة الكمبيوتر وأهميتها في الحياة اليومية
                            - تحديد والتمييز بين مكونات الكمبيوتر (ال hardware vs software)
                            - التنقل في أنظمة التشغيل بثقة (أساسيات Windows/macOS)
                            - إدارة الملفات والمجلدات واستخدام برامج الإنتاجية بفعالية
                            - استخدام الإنترنت بأمان وكفاءة
                            - أداء مهام الصيانة واستكشاف الأخطاء الأساسية
                            - الاستعداد لدورات الكمبيوتر الأكثر تقدماً

                            التقييم:
                            - تمارين عملية في كل محاضرة
                            - اختباران (بعد المحاضرة 3 و5)
                            - تقييم عملي نهائي: إعداد مساحة رقمية كاملة
                            - درجة مشاركة للأنشطة العملية',
                        'final_output' => 'إعداد محفظة رقمية، مهارات استكشاف الأخطاء الأساسية، والطباعة السريعة',
                        'duration' => 'شهر ونصف - 12 ساعة تدريبية',
                        'prerequisites' => 'لا توجد متطلبات سابقة. الدورة مصممة للمبتدئين تماماً الذين ليس لديهم أي خبرة سابقة مع الكمبيوتر.',
                        'target_audience' => 'المبتدئون تماماً في استخدام الكمبيوتر، كبار السن الراغبون في تعلم الأساسيات الرقمية، وأي شخص يريد بناء معرفة رقمية قوية.',
                        'certificate' => 'شهادة إتمام معتمدة من أكاديمية كوديرا تك بعد اجتياز التقييم العملي النهائي بنجاح.',
                        'course_goals' => json_encode([
                            'فهم كيفية عمل أجهزة الكمبيوتر وأهميتها في الحياة اليومية',
                            'تحديد والتمييز بين مكونات الكمبيوتر (ال hardware vs software)',
                            'التنقل في أنظمة التشغيل بثقة (أساسيات Windows/macOS)',
                            'إدارة الملفات والمجلدات واستخدام برامج الإنتاجية بفعالية',
                            'استخدام الإنترنت بأمان وكفاءة',
                            'أداء مهام الصيانة واستكشاف الأخطاء الأساسية',
                            'الاستعداد لدورات الكمبيوتر الأكثر تقدماً',
                        ]),
                        'course_outline' => json_encode([
                            'المحاضرة 1: مقدمة في أجهزة الكمبيوتر',
                            'المحاضرة 2: مكونات أجهزة الكمبيوتر',
                            'المحاضرة 3: البرامج وأنظمة التشغيل',
                            'المحاضرة 4: إدارة الملفات وأدوات الإنتاجية',
                            'المحاضرة 5: الإنترنت والشبكات',
                            'المحاضرة 6: استكشاف الأخطاء وصيانة النظام',
                        ]),
                    ],
                    'en' => [
                        'title' => '🖥️ Codera Tech Academy – Computer Basics',
                        'description' => 'This course is a beginner-friendly program that introduces fundamental computer concepts for complete beginners. It\'s designed to build digital literacy and practical computer skills from scratch, with a hands-on approach.',
                        'short_description' => 'Fundamental computer literacy course for complete beginners building digital skills.',
                        'content' => 'Course Goals:
                            By the end of this course, students will:
                            - Understand how computers work and their importance in daily life
                            - Identify and differentiate computer components (hardware vs software)
                            - Navigate operating systems confidently (Windows/macOS basics)
                            - Manage files, folders, and use productivity software effectively
                            - Use the internet safely and efficiently
                            - Perform basic troubleshooting and maintenance tasks
                            - Be prepared for more advanced computer courses

                            Assessment & Evaluation:
                            - Practical exercises in every lecture
                            - 2 Quizzes (after Lecture 3 and Lecture 5)
                            - Final practical assessment: Set up complete digital workspace
                            - Participation grade for hands-on activities',
                        'final_output' => 'Digital Portfolio Setup, Basic Troubleshooting Skills and Fast Typing',
                        'duration' => '1.5 months - 12 training hours',
                        'prerequisites' => 'No prerequisites. This course is designed for complete beginners with no prior computer experience.',
                        'target_audience' => 'Complete beginners in computer usage, seniors looking to learn digital basics, and anyone who wants to build strong digital literacy.',
                        'certificate' => 'Certificate of completion from Codera Tech Academy after successfully passing the final practical assessment.',
                        'course_goals' => json_encode([
                            'Understand how computers work and their importance in daily life',
                            'Identify and differentiate computer components (hardware vs software)',
                            'Navigate operating systems confidently (Windows/macOS basics)',
                            'Manage files, folders, and use productivity software effectively',
                            'Use the internet safely and efficiently',
                            'Perform basic troubleshooting and maintenance tasks',
                            'Be prepared for more advanced computer courses',
                        ]),
                        'course_outline' => json_encode([
                            'Lecture 1: Introduction to Computers',
                            'Lecture 2: Computer Hardware Components',
                            'Lecture 3: Software & Operating Systems',
                            'Lecture 4: File Management & Productivity Tools',
                            'Lecture 5: Internet & Networking',
                            'Lecture 6: Troubleshooting & System Maintenance',
                        ]),
                    ],
                ],
                'pricing' => [
                    'online' => 149.99,
                    'offline' => 199.99,
                    'hybrid' => 174.99,
                ],
            ],

            // ==========================================
            // 5. Data Analysis
            // ==========================================
            [
                'slug' => 'data-analysis-statistics-excel-sql-powerbi',
                'lectures_count' => 34,
                'lecture_duration_hours' => 2,
                'is_active' => true,
                'delivery_modes' => json_encode(['online', 'offline', 'hybrid']),
                'default_price' => 699.99,
                'translations' => [
                    'ar' => [
                        'title' => '📊 دورة تحليل البيانات: الإحصاء، Excel، SQL، و Power BI',
                        'description' => 'هذه الدورة مصممة للمبتدئين بدون خبرة سابقة في البرمجة أو تحليل البيانات. تبدأ من الأساسيات وتبني المهارات من خلال المشاريع والمهام العملية باستخدام مجموعات البيانات المجانية من Kaggle و Maven Analytics.',
                        'short_description' => 'دورة تحليل البيانات الشاملة تغطي الإحصاء، Excel، SQL، و Power BI مع مشاريع حقيقية.',
                        'content' => 'تركز الدورة على التعلم بالممارسة: 40% نظرية، 60% مشاريع/مهام. سيعمل الطلاب على مجموعات البيانات مثل:
                                - مجموعة بيانات Titanic (Kaggle): تحليل البقاء على قيد الحياة، الإحصاء
                                - مجموعة بيانات Iris (UCI/Kaggle): التصنيف، التصور
                                - مجموعة بيانات مبيعات المتجر (Maven Analytics/Kaggle): مشاريع Excel، SQL، Power BI
                                - مجموعة بيانات churn العملاء (Kaggle): رؤى تنبؤية
                                - مجموعة بيانات COVID-19 (Kaggle): تحليل السلاسل الزمنية
                                - مجموعة بيانات مبيعات مقهى القهوة (Maven Analytics): مقاييس الأعمال',
                        'final_output' => 'محفظة تحليل بيانات كاملة مع مشاريع متعددة',
                        'duration' => '4 أشهر - 68 ساعة تدريبية',
                        'prerequisites' => 'لا توجد متطلبات سابقة في البرمجة أو تحليل البيانات. يُفضل معرفة أساسية بـ Excel ولكن ليس شرطاً.',
                        'target_audience' => 'المبتدئون الراغبون في دخول مجال تحليل البيانات، المحترفون الراغبون في تطوير مهاراتهم التحليلية، وطلاب الأعمال والعلوم الراغبون في إتقان أدوات البيانات.',
                        'certificate' => 'شهادة إتمام معتمدة من أكاديمية كوديرا تك بعد اجتياز المشاريع التكاملية بنجاح.',
                        'course_goals' => json_encode([
                            'إتقان المفاهيم الإحصائية لتفسير البيانات',
                            'كفاءة Excel لتنظيف البيانات والتحليل',
                            'مهارات SQL للاستعلام عن قواعد البيانات والإدارة',
                            'خبرة Power BI لتصور البيانات',
                            'بناء محفظة تحليل بيانات شاملة',
                        ]),
                        'course_outline' => json_encode([
                            'الوحدة 0: مقدمة في تحليل البيانات (جلستان -- 4 ساعات)',
                            'الوحدة 1: أساسيات الإحصاء لتحليل البيانات (5 جلسات -- 10 ساعات)',
                            'الوحدة 2: Excel لمعالجة البيانات والتحليل (6 جلسات -- 12 ساعة)',
                            'الوحدة 3: SQL للاستعلام عن البيانات والإدارة (7 جلسات -- 14 ساعة)',
                            'الوحدة 4: Power BI لتصور البيانات ولوحات المعلومات (7 جلسات -- 14 ساعة)',
                            'الوحدة 5: مشاريع التكاملية الرائدة (6 جلسات -- 12 ساعة)',
                            'الجلسة 10: العروض النهائية والمراجعة (ساعتان)',
                        ]),
                    ],
                    'en' => [
                        'title' => '📊 Data Analysis Course: Statistics, Excel, SQL, and Power BI',
                        'description' => 'This course is designed for beginners with no prior coding or data analysis experience. It starts from fundamentals and builds skills through hands-on projects and tasks using free datasets from Kaggle, Maven Analytics, Data.gov, and other public sources.',
                        'short_description' => 'Comprehensive data analysis course covering statistics, Excel, SQL, and Power BI with real projects.',
                        'content' => 'The course emphasizes learning by doing: 40% theory, 60% projects/tasks. Students will work on datasets like:
                            - Titanic Dataset (Kaggle): Survival analysis, statistics
                            - Iris Dataset (UCI/Kaggle): Classification, visualization
                            - Superstore Sales Data (Maven Analytics/Kaggle): Excel, SQL, Power BI projects
                            - Customer Churn Data (Kaggle): Predictive insights
                            - COVID-19 Data (Kaggle): Time-series analysis
                            - Coffee Shop Sales (Maven Analytics): Business metrics',
                        'final_output' => 'Complete data analysis portfolio with multiple projects',
                        'duration' => '4 months - 68 training hours',
                        'prerequisites' => 'No prerequisites in coding or data analysis. Basic Excel knowledge is recommended but not required.',
                        'target_audience' => 'Beginners looking to enter the data analysis field, professionals wanting to develop their analytical skills, and business/science students wanting to master data tools.',
                        'certificate' => 'Certificate of completion from Codera Tech Academy after successfully completing the capstone projects.',
                        'course_goals' => json_encode([
                            'Master statistical concepts for data interpretation',
                            'Excel proficiency for data cleaning and analysis',
                            'SQL skills for database querying and management',
                            'Power BI expertise for data visualization',
                            'Build comprehensive data analysis portfolio',
                        ]),
                        'course_outline' => json_encode([
                            'Module 0: Introduction to Data Analysis (2 sessions -- 4 hours)',
                            'Module 1: Fundamentals of Statistics for Data Analysis (5 sessions -- 10 hours)',
                            'Module 2: Excel for Data Manipulation and Analysis (6 sessions -- 12 hours)',
                            'Module 3: SQL for Data Querying and Management (7 sessions -- 14 hours)',
                            'Module 4: Power BI for Data Visualization and Dashboards (7 sessions -- 14 hours)',
                            'Module 5: Integrated Capstone Projects (6 sessions -- 12 hours)',
                            'Session 10: Final Presentations and Review (2 hours)',
                        ]),
                    ],
                ],
                'pricing' => [
                    'online' => 699.99,
                    'offline' => 899.99,
                    'hybrid' => 799.99,
                ],
            ],

            // ==========================================
            // 6. Everyday AI Workshop
            // ==========================================
            [
                'slug' => 'everyday-ai-learn-create-build',
                'lectures_count' => 3,
                'lecture_duration_hours' => 3.5,
                'is_active' => true,
                'delivery_modes' => json_encode(['workshop']),
                'default_price' => 199.99,
                'translations' => [
                    'ar' => [
                        'title' => '🚀 الذكاء الاصطناعي اليومي: تعلم، ابتكر، ابنِ',
                        'description' => 'ورشة عمل شاملة مدتها 3 أيام مصممة لجعل الذكاء الاصطناعي متاحاً للجميع. تعلم هندسة الأوامر، أدوات الإبداع بالذكاء الاصطناعي، وابنِ موقعك الخاص بمساعدة الذكاء الاصطناعي.',
                        'short_description' => 'ورشة عمل مكثفة مدتها 3 أيام تغطي هندسة الأوامر، الأدوات الإبداعية، وبناء المواقع.',
                        'content' => 'ما ستتعلمه:
                            **اليوم 1: إتقان الأوامر واستكشاف نماذج اللغة الكبيرة**
                            - الأوامر القائمة على الأدوار والتعليمات خطوة بخطوة
                            - أفضل نماذج اللغة الكبيرة المجانية: ChatGPT، Claude، Grok، Gemini، Mistral
                            - أفضل الممارسات للتواصل الفعال مع الذكاء الاصطناعي

                            **اليوم 2: الذكاء الاصطناعي للإبداع والتعلم وبناء المواقع**
                            - توليد الصور: Ideogram، Flux.1، Kling AI
                            - توليد الفيديو: Luma Dream Machine، Runway Gen-3
                            - الذكاء الاصطناعي للتعلم: NotebookLM، مولدات البطاقات التعليمية
                            - أدوات تطوير الويب المدعومة بالذكاء الاصطناعي

                            **اليوم 3: ابنِ موقعك الخاص + وكلاء الذكاء الاصطناعي**
                            - بناء المواقع العملية بمساعدة الذكاء الاصطناعي
                            - وكلاء الذكاء الاصطناعي: ما هم وكيفية استخدامهم
                            - أدوات وكلاء الذكاء الاصطناعي المجانية: SuperAGI، AgentGPT، LangGraph
                            - مهارات إدارة المشاريع والاستقلالية',
                        'final_output' => 'موقع شخصي مع تكامل الذكاء الاصطناعي وإعداد وكلاء الذكاء الاصطناعي',
                        'duration' => '3 أيام - 10.5 ساعة تدريبية',
                        'prerequisites' => 'لا توجد متطلبات سابقة. فقط تحتاج إلى جهاز كمبيوتر واتصال بالإنترنت ورغبة في التعلم.',
                        'target_audience' => 'أي شخص يريد استخدام الذكاء الاصطناعي في حياته اليومية وعمله، المبدعون والطلاب والمهنيون الراغبون في تعزيز إنتاجيتهم باستخدام أدوات الذكاء الاصطناعي.',
                        'certificate' => 'شهادة حضور معتمدة من أكاديمية كوديرا تك بعد إكمال الورشة بنجاح.',
                        'course_goals' => json_encode([
                            'إتقان تقنيات هندسة الأوامر',
                            'إنشاء صور ومقاطع فيديو مولدة بالذكاء الاصطناعي',
                            'بناء المواقع باستخدام أدوات الذكاء الاصطناعي',
                            'إعداد وكلاء الذكاء الاصطناعي للإنتاجية الشخصية',
                            'فهم مشهد الذكاء الاصطناعي وأدواته',
                        ]),
                        'course_outline' => json_encode([
                            'اليوم 1: إتقان الأوامر واستكشاف نماذج اللغة الكبيرة (3.5 ساعات)',
                            'اليوم 2: الذكاء الاصطناعي للإبداع والتعلم وبناء المواقع (3.5 ساعات)',
                            'اليوم 3: ابنِ موقعك الخاص + وكلاء الذكاء الاصطناعي (3.5 ساعات)',
                        ]),
                    ],
                    'en' => [
                        'title' => '🚀 Everyday AI: Learn, Create, Build',
                        'description' => 'A comprehensive 3-day workshop designed to make AI accessible to everyone. Learn prompt engineering, AI creativity tools, and build your own website with AI assistance.',
                        'short_description' => '3-day intensive AI workshop covering prompt engineering, creative tools, and website building.',
                        'content' => 'What You\'ll Learn:
                            **Day 1: Mastering Prompts & Exploring LLMs**
                            - Role-based prompts and step-by-step instructions
                            - Top Free LLMs: ChatGPT, Claude, Grok, Gemini, Mistral
                            - Best practices for effective AI communication

                            **Day 2: AI for Creativity, Learning & Website Building**
                            - Image Generation: Ideogram, Flux.1, Kling AI
                            - Video Generation: Luma Dream Machine, Runway Gen-3
                            - AI for Learning: NotebookLM, Flashcard generators
                            - AI-Powered Web Development tools

                            **Day 3: Build Your Own Website + AI Agents**
                            - Hands-on website building with AI assistance
                            - AI Agents: What they are and how to use them
                            - Free AI Agent tools: SuperAGI, AgentGPT, LangGraph
                            - Project management and autonomy skills',
                        'final_output' => 'Personal website with AI integration and AI agent setup',
                        'duration' => '3 days - 10.5 training hours',
                        'prerequisites' => 'No prerequisites. You only need a computer, internet connection, and a willingness to learn.',
                        'target_audience' => 'Anyone who wants to use AI in their daily life and work, creators, students, and professionals looking to boost their productivity with AI tools.',
                        'certificate' => 'Certificate of attendance from Codera Tech Academy after successfully completing the workshop.',
                        'course_goals' => json_encode([
                            'Master prompt engineering techniques',
                            'Create AI-generated images and videos',
                            'Build websites using AI tools',
                            'Set up AI agents for personal productivity',
                            'Understand AI landscape and tools',
                        ]),
                        'course_outline' => json_encode([
                            'Day 1: Mastering Prompts & Exploring LLMs (3.5 Hours)',
                            'Day 2: AI for Creativity, Learning & Website Building (3.5 Hours)',
                            'Day 3: Build Your Own Website + AI Agents (3.5 Hours)',
                        ]),
                    ],
                ],
                'pricing' => [
                    'online' => 199.99,
                    'offline' => 299.99,
                    'hybrid' => 249.99,
                ],
            ],

            // ==========================================
            // 7. Front-End Development
            // ==========================================
            [
                'slug' => 'front-end-development-course',
                'lectures_count' => 20,
                'lecture_duration_hours' => 3,
                'is_active' => true,
                'delivery_modes' => json_encode(['online', 'offline', 'hybrid']),
                'default_price' => 599.99,
                'translations' => [
                    'ar' => [
                        'title' => '🎨 دورة تطوير الواجهة الأمامية',
                        'description' => 'دورة تطوير الواجهة الأمامية الشاملة مع 20 جلسة تغطي Tailwind CSS، JavaScript، التلاعب بـ DOM، واجهات برمجة التطبيقات، وممارسات تطوير الويب الحديثة. بناء تطبيق إدارة المهام الكامل خلال الدورة.',
                        'short_description' => 'دورة تطوير الواجهة الأمامية الكاملة من Tailwind CSS إلى JavaScript المتقدم وواجهات برمجة التطبيقات.',
                        'content' => 'المشروع قيد التشغيل: "TaskFlow Pro" - تطبيق إدارة المهام الكامل
                                سيقوم الطلاب ببناء تطبيق إدارة مهام حديث ومتجاوب يتطور خلال الدورة، ويتضمن جميع المفاهيم المكتسبة.

                                النظرة العامة للجلسات:
                                **قسم Tailwind CSS (الجلسات 1-5)**
                                - الجلسة 1: أساسيات Tailwind CSS والإعداد
                                - الجلسة 2: أساسيات التخطيط - الحاوية، التباعد، والطباعة
                                - الجلسة 3: التخطيط المتقدم - Flexbox، Grid، والتحديد
                                - الجلسة 4: التصميم المرئي - الخلفيات، الحدود، الظلال، والتأثيرات
                                - الجلسة 5: الاستجابة، التفاعلية، والتخصيص

                                **قسم JavaScript (الجلسات 7-19)**
                                - الجلسة 6: تصميم واجهة المستخدم مع Figma
                                - الجلسات 7-19: تغطية JavaScript الشاملة
                                - الجلسة 20: النشر، المراجعة، ومشروع التخرج

                                مشروع التخرج:
                                "موقع المحفظة والمدونة الشخصية"
                                - تصميم متجاوب بالكامل باستخدام Tailwind CSS
                                - التلاعب المتقدم بـ DOM والتفاعلية
                                - تكامل واجهات برمجة التطبيقات والميزات في الوقت الفعلي
                                - الاستخدام الكامل لـ BOM ونظام المصادقة',
                        'final_output' => 'موقع المحفظة والمدونة الشخصية مع ميزات متقدمة',
                        'duration' => '4 أشهر - 60 ساعة تدريبية',
                        'prerequisites' => 'يُفضل إتمام دورة HTML و CSS أو معرفة مكافئة. إذا لم تكن قد درستها، نوصي بالبدء بدورة HTML و CSS أولاً.',
                        'target_audience' => 'الطلاب الراغبون في أن يصبحوا مطوري واجهة أمامية، المصممون الراغبون في تحويل تصاميمهم إلى مواقع حية، والمطورون الراغبون في إتقان JavaScript الحديث.',
                        'certificate' => 'شهادة إتمام معتمدة من أكاديمية كوديرا تك بعد اجتياز مشروع التخرج بنجاح.',
                        'course_goals' => json_encode([
                            'بناء واجهات متجاوبة باستخدام Tailwind CSS بكفاءة',
                            'إتقان التلاعب بـ DOM لواجهات المستخدم الديناميكية',
                            'استخدام واجهات برمجة تطبيقات المتصفح لتعزيز تجارب المستخدم',
                            'التعامل مع العمليات غير المتزامنة المعقدة وتكامل واجهات برمجة التطبيقات',
                            'تنفيذ الميزات في الوقت الفعلي واتصال WebSocket',
                            'كتابة JavaScript عالي الجودة مع معالجة الأخطاء المناسبة',
                            'نشر وصيانة تطبيقات الويب احترافياً',
                        ]),
                        'course_outline' => json_encode([
                            'الجلسات 1-5: قسم Tailwind CSS',
                            'الجلسة 6: تصميم واجهة المستخدم مع Figma',
                            'الجلسات 7-19: قسم JavaScript',
                            'الجلسة 20: النشر، المراجعة، ومشروع التخرج',
                        ]),
                    ],
                    'en' => [
                        'title' => '🎨 Front-End Development Course',
                        'description' => 'Comprehensive front-end development course with 20 sessions covering Tailwind CSS, JavaScript, DOM manipulation, APIs, and modern web development practices. Build a complete task management application throughout the course.',
                        'short_description' => 'Complete front-end development course from Tailwind CSS to advanced JavaScript and APIs.',
                        'content' => 'Running Project: "TaskFlow Pro" - A Complete Task Management Application
                                Students will build a modern, responsive task management application that evolves throughout the course, incorporating all learned concepts.

                                Session-by-Session Breakdown:
                                **🎨 TAILWIND CSS SECTION (Sessions 1-5)**
                                - Session 1: Tailwind CSS Fundamentals & Setup
                                - Session 2: Layout Foundation - Container, Spacing & Typography
                                - Session 3: Advanced Layout - Flexbox, Grid & Positioning
                                - Session 4: Visual Design - Backgrounds, Borders, Shadows & Effects
                                - Session 5: Responsiveness, Interactivity & Customization

                                **🚀 JAVASCRIPT SECTION (Sessions 7-19)**
                                - Session 6: UI Design with Figma
                                - Sessions 7-19: Comprehensive JavaScript coverage
                                - Session 20: Deployment, Review & Graduation Project

                                Final Project Assignment:
                                Graduation Project: "Personal Portfolio & Blog Website"
                                - Fully responsive design using Tailwind CSS
                                - Advanced DOM manipulation and interactivity
                                - API integration and real-time features
                                - Complete BOM utilization and authentication system',
                        'final_output' => 'Personal Portfolio & Blog Website with advanced features',
                        'duration' => '4 months - 60 training hours',
                        'prerequisites' => 'It is recommended to complete the HTML & CSS course or have equivalent knowledge. If you haven\'t studied it, we recommend starting with the HTML & CSS course first.',
                        'target_audience' => 'Students who want to become front-end developers, designers looking to turn their designs into live websites, and developers wanting to master modern JavaScript.',
                        'certificate' => 'Certificate of completion from Codera Tech Academy after successfully passing the graduation project.',
                        'course_goals' => json_encode([
                            'Build responsive interfaces using Tailwind CSS efficiently',
                            'Master DOM manipulation for dynamic user interfaces',
                            'Utilize Browser APIs for enhanced user experiences',
                            'Handle complex asynchronous operations and API integrations',
                            'Implement real-time features and WebSocket communication',
                            'Write production-quality JavaScript with proper error handling',
                            'Deploy and maintain web applications professionally',
                        ]),
                        'course_outline' => json_encode([
                            'Sessions 1-5: Tailwind CSS Section',
                            'Session 6: UI Design with Figma',
                            'Sessions 7-19: JavaScript Section',
                            'Session 20: Deployment, Review & Graduation Project',
                        ]),
                    ],
                ],
                'pricing' => [
                    'online' => 599.99,
                    'offline' => 799.99,
                    'hybrid' => 699.99,
                ],
            ],

            // ==========================================
            // 8. Scratch Programming
            // ==========================================
            [
                'slug' => 'scratch-programming-course',
                'lectures_count' => 10,
                'lecture_duration_hours' => 2,
                'is_active' => true,
                'delivery_modes' => json_encode(['online', 'offline']),
                'default_price' => 199.99,
                'translations' => [
                    'ar' => [
                        'title' => '🎓 أكاديمية كوديرا تك – دورة برمجة Scratch',
                        'description' => 'هذه الدورة صديقة للمبتدئين وتقدم أساسيات البرمجة باستخدام Scratch، لغة البرمجة المرئية. مصممة لبناء التفكير الحاسوبي ومهارات البرمجة الأساسية من الصفر من خلال المشاريع والألعاب التفاعلية.',
                        'short_description' => 'دورة البرمجة المرئية باستخدام Scratch لبناء التفكير الحاسوبي والإبداع.',
                        'content' => 'أهداف الدورة:
                                    بنهاية هذه الدورة، سيكون الطلاب قادرين على:
                                    **أساسيات البرمجة:**
                                    - فهم مفاهيم البرمجة الأساسية: الحلقات، الشروط، المتغيرات، الأحداث
                                    - كتابة تسلسلات منطقية من التعليمات لحل المشكلات
                                    - تصحيح واستكشاف مشكلات البرمجة بشكل مستقل

                                    **التفكير الحاسوبي:**
                                    - تقسيم المشكلات المعقدة إلى أجزاء أصغر قابلة للإدارة
                                    - التعرف على الأنماط وإنشاء حلول قابلة لإعادة الاستخدام
                                    - التفكير الخوارزمي في حل المشكلات

                                    **التعبير الإبداعي:**
                                    - تصميم وإنشاء قصص رقمية تفاعلية وألعاب
                                    - دمج منطق البرمجة بالإبداع الفني
                                    - التعبير عن الأفكار من خلال مشاريع الوسائط المتعددة

                                    التقييم والمشاريع:
                                    - تمارين عملية في كل محاضرة
                                    - التعاون بين الأقران ومشاركة الكود
                                    - تحديات إبداعية ومشاريع مصغرة
                                    - اختباران ومشاريع رئيسية خلال الدورة',
                        'final_output' => 'مشروع لعبة أو رسوم متحركة تفاعلية',
                        'duration' => 'شهرين - 20 ساعة تدريبية',
                        'prerequisites' => 'لا توجد متطلبات سابقة. الدورة مصممة للأطفال والمبتدئين من سن 7 سنوات فما فوق.',
                        'target_audience' => 'الأطفال والمراهقون المهتمون بالبرمجة والألعاب، والآباء الراغبون في تعليم أبنائهم أساسيات البرمجة بطريقة ممتعة.',
                        'certificate' => 'شهادة إتمام معتمدة من أكاديمية كوديرا تك بعد عرض المشروع النهائي بنجاح.',
                        'course_goals' => json_encode([
                            'فهم مفاهيم البرمجة الأساسية من خلال الكتل المرئية',
                            'إنشاء ألعاب ورسوم متحركة وقصص تفاعلية',
                            'تطوير التفكير الحاسوبي ومهارات حل المشكلات',
                            'بناء الثقة في منطق البرمجة والإبداع',
                            'الاستعداد للغات البرمجة النصية',
                        ]),
                        'course_outline' => json_encode([
                            'المحاضرة 1: مقدمة في Scratch',
                            'المحاضرة 2: الحركة والإحداثيات',
                            'المحاضرة 3: المظهر والأصوات',
                            'المحاضرة 4: الأحداث والتفاعل',
                            'المحاضرة 5: الحلقات والشروط',
                            'المحاضرة 6: المتغيرات والبيانات',
                            'المحاضرة 7: الاستشعار والذكاء الاصطناعي البسيط',
                            'المحاضرة 8: الرسوم المتحركة المتقدمة',
                            'المحاضرة 9: مبادئ تصميم الألعاب',
                            'المحاضرة 10: المشروع النهائي والمحفظة',
                        ]),
                    ],
                    'en' => [
                        'title' => '🎓 Codera Tech Academy – Scratch Programming Course',
                        'description' => 'This course is a beginner-friendly program that introduces programming fundamentals using Scratch, a visual programming language. It\'s designed to build computational thinking and basic programming skills from scratch through interactive projects and games.',
                        'short_description' => 'Visual programming course using Scratch to build computational thinking and creativity.',
                        'content' => 'Course Goals:
                                        By the end of this course, students will be able to:
                                        **Programming Fundamentals:**
                                        - Understand core programming concepts: loops, conditions, variables, events
                                        - Write logical sequences of instructions to solve problems
                                        - Debug and troubleshoot programming issues independently

                                        **Computational Thinking:**
                                        - Break down complex problems into smaller, manageable parts
                                        - Recognize patterns and create reusable solutions
                                        - Think algorithmically about problem-solving

                                        **Creative Expression:**
                                        - Design and create interactive digital stories and games
                                        - Combine programming logic with artistic creativity
                                        - Express ideas through multimedia programming projects

                                        Assessment & Projects:
                                        - Hands-on exercises in every lecture
                                        - Peer collaboration and code sharing
                                        - Creative challenges and mini-projects
                                        - 2 Quizzes and Major Projects throughout the course',
                        'final_output' => 'Interactive game or animation project',
                        'duration' => '2 months - 20 training hours',
                        'prerequisites' => 'No prerequisites. This course is designed for kids and beginners aged 7 and above.',
                        'target_audience' => 'Kids and teens interested in programming and games, and parents who want to teach their children programming basics in a fun way.',
                        'certificate' => 'Certificate of completion from Codera Tech Academy after successfully presenting the final project.',
                        'course_goals' => json_encode([
                            'Understand fundamental programming concepts through visual blocks',
                            'Create interactive games, stories, and animations',
                            'Develop computational thinking and problem-solving skills',
                            'Build confidence in programming logic and creativity',
                            'Be prepared for text-based programming languages',
                        ]),
                        'course_outline' => json_encode([
                            'Lecture 1: Introduction to Scratch',
                            'Lecture 2: Motion & Coordinates',
                            'Lecture 3: Looks & Sounds',
                            'Lecture 4: Events & Interaction',
                            'Lecture 5: Loops & Conditions',
                            'Lecture 6: Variables & Data',
                            'Lecture 7: Sensing & Simple AI',
                            'Lecture 8: Advanced Animation',
                            'Lecture 9: Game Design Principles',
                            'Lecture 10: Final Project & Portfolio',
                        ]),
                    ],
                ],
                'pricing' => [
                    'online' => 199.99,
                    'offline' => 249.99,
                    'hybrid' => 224.99,
                ],
            ],

            // ==========================================
            // 9. HTML & CSS
            // ==========================================
            [
                'slug' => 'html-css-course',
                'lectures_count' => 15,
                'lecture_duration_hours' => 3,
                'is_active' => true,
                'delivery_modes' => json_encode(['online', 'offline', 'hybrid']),
                'default_price' => 349.99,
                'translations' => [
                    'ar' => [
                        'title' => '🌐 أكاديمية كوديرا تك – دورة HTML و CSS',
                        'description' => 'هذه الدورة برنامج شامل صديق للمبتدئين يقدم تطوير الواجهة الأمامية للويب باستخدام HTML و CSS. مصممة لبناء مهارات تطوير الويب الأساسية من الصفر من خلال المشاريع العملية والتمارين العملية.',
                        'short_description' => 'دورة HTML و CSS الكاملة لبناء مواقع الويب المتجاوبة من الصفر.',
                        'content' => 'أهداف الدورة:
                                    بنهاية هذه الدورة، سيكون الطلاب قادرين على:
                                    **بناء مواقع الويب الحديثة:**
                                    - إنشاء هياكل HTML دلالية قابلة للوصول مع تنسيق CSS حديث
                                    - تطوير مواقع تعمل بسلاسة عبر جميع الأجهزة وأحجام الشاشات
                                    - تطبيق مبادئ الطباعة ونظرية الألوان والتسلسل الهرمي المرئي

                                    **الإتقان التقني:**
                                    - إتقان تقنيات تخطيط CSS بما في ذلك Flexbox و CSS Grid
                                    - كتابة CSS فعال وتحسين المواقع للتحميل السريع
                                    - اتباع معايير الويب الحديثة وإرشادات الوصول ومبادئ تحسين محركات البحث

                                    **المهارات الاحترافية:**
                                    - تصحيح مشكلات التخطيط ومشكلات توافق المتصفح
                                    - تخطيط وبناء ونشر مشاريع الويب الكاملة من المفهوم إلى الإنتاج

                                    التقييم والمشاريع:
                                    - تمارين برمجية صغيرة بعد كل محاضرة
                                    - 3 اختبارات تقدمية مجدولة بعد المحاضرات 5، 10، و14
                                    - مشاريع رئيسية تبنى تدريجياً خلال الدورة
                                    - المحفظة الاحترافية النهائية المنشورة والمقدمة',
                        'final_output' => 'موقع محفظة متجاوب كامل + مشروع التخرج',
                        'duration' => '3 أشهر - 45 ساعة تدريبية',
                        'prerequisites' => 'لا توجد متطلبات سابقة. الدورة مصممة للمبتدئين تماماً في تطوير الويب.',
                        'target_audience' => 'المبتدئون الراغبون في تعلم تطوير الويب، المصممون الراغبون في تعلم كيفية تحويل تصاميمهم إلى كود، وأي شخص يريد بناء مواقع ويب من الصفر.',
                        'certificate' => 'شهادة إتمام معتمدة من أكاديمية كوديرا تك بعد نشر موقع المحفظة النهائي بنجاح.',
                        'course_goals' => json_encode([
                            'بناء مواقع ويب متجاوبة كاملة باستخدام HTML الدلالي و CSS الحديث',
                            'إتقان تقنيات تخطيط CSS بما في ذلك Flexbox و Grid',
                            'تنفيذ مبادئ التصميم المتجاوب لجميع أحجام الأجهزة',
                            'إنشاء عناصر ويب تفاعلية باستخدام رسوم CSS والانتقالات',
                            'تطوير موقع محفظة احترافي يعرض مهاراتهم',
                            'فهم أفضل ممارسات الوصول وتحسين محركات البحث',
                        ]),
                        'course_outline' => json_encode([
                            'المحاضرة 1: مقدمة في الويب + صفحة HTML الأولى',
                            'المحاضرة 2: عناصر HTML الأساسية',
                            'المحاضرة 3: القوائم، الجداول، الروابط، والوسائط المتعددة',
                            'المحاضرة 4: النماذج + Iframe',
                            'المحاضرة 5: العناصر الدلالية + أساسيات تحسين محركات البحث',
                            'المحاضرة 6: مقدمة في CSS + المحددات + تنسيق النص',
                            'المحاضرة 7: الخطوط، الفئات الزائفة، أدوات المطور، الوراثة',
                            'المحاضرة 8: نموذج الصندوق + العناصر الزائفة',
                            'المحاضرة 9: الخلفيات، خصائص العرض، والتأثيرات المرئية',
                            'المحاضرة 10: أساسيات التحديد والتخطيط',
                            'المحاضرة 11: نظام تخطيط Flexbox',
                            'المحاضرة 12: نظام تخطيط CSS Grid',
                            'المحاضرة 13: رسوم CSS والانتقالات',
                            'المحاضرة 14: التصميم المتجاوب واستعلامات الوسائط',
                            'المحاضرة 15: نشر المشروع النهائي',
                        ]),
                    ],
                    'en' => [
                        'title' => '🌐 Codera Tech Academy – HTML & CSS Course',
                        'description' => 'This course is a comprehensive beginner-friendly program that introduces frontend web development using HTML and CSS. It\'s designed to build foundational web development skills from scratch through hands-on projects and practical exercises.',
                        'short_description' => 'Complete HTML and CSS course building responsive websites from scratch.',
                        'content' => 'Course Goals:
                                        By the end of this course, students will be able to:
                                        **Build Modern Websites:**
                                        - Create semantic, accessible HTML structures with modern CSS styling
                                        - Develop websites that work seamlessly across all devices and screen sizes
                                        - Apply typography, color theory, and visual hierarchy principles

                                        **Technical Mastery:**
                                        - Master CSS layout techniques including Flexbox and CSS Grid
                                        - Write efficient CSS and optimize websites for fast loading
                                        - Follow modern web standards, accessibility guidelines, and SEO principles

                                        **Professional Skills:**
                                        - Debug layout issues and browser compatibility problems
                                        - Plan, build, and deploy complete web projects from concept to production

                                        Assessment & Projects:
                                        - Small coding exercises after every lecture
                                        - 3 Progressive Quizzes scheduled after Lectures 5, 10, and 14
                                        - Major Projects building progressively throughout the course
                                        - Final Professional Portfolio deployed and presented',
                        'final_output' => 'Complete responsive portfolio website + Graduation project',
                        'duration' => '3 months - 45 training hours',
                        'prerequisites' => 'No prerequisites. This course is designed for complete beginners in web development.',
                        'target_audience' => 'Beginners who want to learn web development, designers who want to learn how to turn their designs into code, and anyone who wants to build websites from scratch.',
                        'certificate' => 'Certificate of completion from Codera Tech Academy after successfully deploying the final portfolio website.',
                        'course_goals' => json_encode([
                            'Build complete, responsive websites using semantic HTML and modern CSS',
                            'Master CSS layout techniques including Flexbox and Grid',
                            'Implement responsive design principles for all device sizes',
                            'Create interactive web elements using CSS animations and transitions',
                            'Develop a professional portfolio website showcasing their skills',
                            'Understand web accessibility and SEO best practices',
                        ]),
                        'course_outline' => json_encode([
                            'Lecture 1: Introduction to the Web + First HTML Page',
                            'Lecture 2: Basic HTML Elements',
                            'Lecture 3: Lists, Tables, Links, and Multimedia',
                            'Lecture 4: Forms + Iframe',
                            'Lecture 5: Semantic Elements + SEO Basics',
                            'Lecture 6: Introduction to CSS + Selectors + Text Styling',
                            'Lecture 7: Fonts, Pseudo-Classes, DevTools, Inheritance',
                            'Lecture 8: Box Model + Pseudo-Elements',
                            'Lecture 9: Backgrounds, Display Properties, and Visual Effects',
                            'Lecture 10: Positioning and Layout Fundamentals',
                            'Lecture 11: Flexbox Layout System',
                            'Lecture 12: CSS Grid Layout System',
                            'Lecture 13: CSS Animations and Transitions',
                            'Lecture 14: Responsive Design and Media Queries',
                            'Lecture 15: Final Project Publish and Deployment',
                        ]),
                    ],
                ],
                'pricing' => [
                    'online' => 349.99,
                    'offline' => 449.99,
                    'hybrid' => 399.99,
                ],
            ],
        ];

        foreach ($courses as $courseData) {
            // 1. Create the course (Removed delivery_modes)
            $course = Course::create([
                'slug' => $courseData['slug'],
                'default_price' => $courseData['default_price'],
                'is_active' => $courseData['is_active'],
                'lectures_count' => $courseData['lectures_count'],
                'lecture_duration_hours' => $courseData['lecture_duration_hours'],
                'created_by' => null,
                'updated_by' => null,
            ]);

            // 2. Create translations for each language (Unchanged)
            foreach ($courseData['translations'] as $language => $translations) {
                foreach ($translations as $field => $value) {
                    CourseTranslation::create([
                        'course_id' => $course->id,
                        'language' => $language,
                        'field_name' => $field,
                        'field_value' => $value,
                    ]);
                }
            }

            // 3. Create Delivery Modes (Mapped from the old 'pricing' array)
            foreach ($courseData['pricing'] as $mode => $price) {
                CourseDeliveryMode::create([
                    'course_id' => $course->id,
                    'mode' => $mode, // 'online', 'offline', 'hybrid'
                    'price' => $price,
                    // Dummy logic for installments: 1 for online, 2 for hybrid, 3 for offline
                    'installments_count' => $mode === 'online' ? 1 : ($mode === 'hybrid' ? 2 : 3),

                    'is_active' => true,
                    'created_by' => null,
                    'updated_by' => null,
                ]);
            }

            // 4. Create Promotional Course Discounts (New Feature)
            // Adding dummy promotional discounts for specific courses as an example
            if (in_array($courseData['slug'], ['programming-fundamentals-cpp', 'ai-track-codera-tech'])) {
                CourseDiscount::create([
                    'course_id' => $course->id,
                    'type' => 'percentage',
                    'value' => 15.00, // 15% promotional discount
                    'reason' => 'Early Bird Campaign',
                    'valid_from' => now(),
                    'valid_to' => now()->addDays(30),
                    'is_active' => true,
                    'created_by' => null,
                    'updated_by' => null,
                ]);
            }

            $this->command->info("\✅ Created course: {$courseData['slug']}");
        }

        $this->command->info('🎉 Courses seeded successfully!');
    }
}

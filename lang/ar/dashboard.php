<?php

return [
    'profile' => [
        'controller' => [
            'profile_updated_success' => 'تم تحديث الملف الشخصي بنجاح',
            'profile_update_failed' => 'فشل تحديث الملف الشخصي: :error',
            'password_updated_success' => 'تم تحديث كلمة المرور بنجاح',
            'password_update_failed' => 'فشل تحديث كلمة المرور: :error',
            'current_password_incorrect' => 'كلمة المرور الحالية غير صحيحة',
            'two_factor_setup_initiated' => 'تم بدء إعداد المصادقة الثنائية',
            'two_factor_enable_failed' => 'فشل تفعيل المصادqة الثنائية: :error',
            'two_factor_confirmed_success' => 'تم تأكيد المصادقة الثنائية بنجاح',
            'two_factor_confirm_failed' => 'فشل تأكيد المصادقة الثنائية: :error',
            'two_factor_session_expired' => 'انتهت جلسة إعداد المصادقة الثنائية. يرجى البدء من جديد.',
            'invalid_auth_code' => 'رمز المصادقة غير صالح',
            'two_factor_disabled_success' => 'تم تعطيل المصادقة الثنائية بنجاح',
            'two_factor_disable_failed' => 'فشل تعطيل المصادقة الثنائية: :error',
            'no_recovery_codes_found' => 'لم يتم العثور على رموز استرداد',
            'recovery_codes_retrieval_failed' => 'فشل استرجاع رموز الاسترداد: :error',
            'recovery_codes_regenerated_success' => 'تم إعادة إنشاء رموز الاسترداد بنجاح',
            'recovery_codes_regenerate_failed' => 'فشل إعادة إنشاء رموز الاسترداد: :error',
            'two_factor_not_enabled' => 'المصادقة الثنائية غير مفعلة',
            'logout_other_devices_success' => 'تم تسجيل الخروج من :count أجهزة أخرى بنجاح',
            'logout_other_devices_failed' => 'فشل تسجيل الخروج من الأجهزة الأخرى: :error',
            'account_deleted_success' => 'تم حذف الحساب بنجاح',
            'account_delete_failed' => 'فشل حذف الحساب: :error',
            'password_incorrect' => 'كلمة المرور غير صحيحة',
        ],
        'index' => [
            'page_title' => 'الملف الشخصي',
            'page_pretitle' => 'إعدادات الحساب',
            'profile_information' => 'معلومات الملف الشخصي',
            'update_profile' => 'تحديث الملف الشخصي',
            'full_name' => 'الاسم الكامل',
            'email_address' => 'عنوان البريد الإلكتروني',
            'phone_number' => 'رقم الهاتف',
            'language' => 'اللغة',
            'english' => 'الإنجليزية',
            'arabic' => 'العربية',
            'member_since' => 'عضو منذ',
            'security' => 'الأمان',
            'change_password' => 'تغيير كلمة المرور',
            'current_password' => 'كلمة المرور الحالية',
            'new_password' => 'كلمة المرور الجديدة',
            'confirm_new_password' => 'تأكيد كلمة المرور الجديدة',
            'update_password' => 'تحديث كلمة المرور',
            'two_factor_authentication' => 'المصادقة الثنائية',
            'two_factor_enabled' => 'المصادقة الثنائية مفعلة',
            'two_factor_enabled_message' => 'حسابك محمي بالمصادقة الثنائية.',
            'show_recovery_codes' => 'إظهار رموز الاسترداد',
            'regenerate_recovery_codes' => 'إعادة إنشاء رموز الاسترداد',
            'disable_two_factor' => 'تعطيل المصادقة الثنائية',
            'two_factor_not_enabled' => 'المصادقة الثنائية غير مفعلة',
            'two_factor_not_enabled_message' => 'أضف طبقة إضافية من الأمان لحسابك بتفعيل المصادقة الثنائية.',
            'enable_two_factor' => 'تفعيل المصادقة الثنائية',
            'recovery_codes' => 'رموز الاسترداد',
            'recovery_codes_warning' => 'قم بتخزين رموز الاسترداد هذه في مكان آمن. يمكن استخدامها لاستعادة الوصول إلى حسابك إذا فقدت جهاز المصادقة الثنائية.',
            'download_recovery_codes' => 'تحميل رموز الاسترداد',
            'copy_recovery_codes' => 'نسخ رموز الاسترداد',
            'active_sessions' => 'الجلسات النشطة',
            'logout_other_devices' => 'تسجيل الخروج من الأجهزة الأخرى',
            'this_device' => 'هذا الجهاز',
            'current' => 'الحالي',
            'active_now' => 'نشط الآن',
            'sessions_info' => 'إذا لزم الأمر، يمكنك تسجيل الخروج من جميع جلسات المتصفح الأخرى عبر جميع أجهزتك. يتم سرد بعض جلساتك الأخيرة أدناه؛ ومع ذلك، قد لا تكون هذه القائمة شاملة.',
            'danger_zone' => 'منطقة الخطر',
            'delete_account' => 'حذف الحساب',
            'delete_account_warning' => 'بمجرد حذف حسابك، سيتم حذف جميع موارده وبياناته نهائيًا. قبل حذف حسابك، يرجى تحميل أي بيانات أو معلومات ترغب في الاحتفاظ بها.',
            'yes_delete_account' => 'نعم، حذف الحساب',
            'setup_two_factor' => 'إعداد المصادقة الثنائية',
            'step_1_scan_qr' => 'الخطوة 1: مسح رمز QR',
            'scan_qr_message' => 'امسح رمز QR هذا باستخدام تطبيق المصادقة الخاص بك:',
            'setup_key_message' => 'أو أدخل مفتاح الإعداد هذا يدويًا:',
            'copy_setup_key' => 'نسخ',
            'step_2_verify' => 'الخطوة 2: التحقق من الإعداد',
            'verify_setup_message' => 'أدخل الرمز المكون من 6 أرقام من تطبيق المصادقة الخاص بك:',
            'confirm_setup' => 'تأكيد الإعداد',
            'two_factor_success' => 'تم تفعيل المصادقة الثنائية!',
            'success' => 'نجاح',
            'error' => 'خطأ',
            'something_went_wrong' => 'حدث خطأ ما. يرجى المحاولة مرة أخرى.',
            'copied' => 'تم النسخ!',
            'setup_key_copied' => 'تم نسخ مفتاح الإعداد إلى الحافظة',
            'recovery_codes_copied' => 'تم نسخ رموز الاسترداد إلى الحافظة',
            'account_deleted' => 'تم حذف الحساب',
            'are_you_sure' => 'هل أنت متأكد؟',
            'disable_two_factor_confirm' => 'سيؤدي هذا إلى تعطيل المصادقة الثنائية لحسابك.',
            'yes_disable_it' => 'نعم، قم بتعطيله',
            'regenerate_codes_confirm' => 'سيؤدي هذا إلى إبطال رموز الاسترداد الحالية الخاصة بك.',
            'yes_regenerate' => 'نعم، إعادة الإنشاء',
            'logout_other_devices_confirm' => 'سيؤدي هذا إلى تسجيل خروجك من جميع الأجهزة الأخرى.',
            'yes_logout_other_devices' => 'نعم، تسجيل الخروج من الأجهزة الأخرى',
            'cancel' => 'إلغاء',
            'close' => 'إغلاق',
            'confirm_password' => 'أدخل كلمة المرور الخاصة بك للتأكيد',
        ],
    ],
    'users' => [
        'index' => [
            // Page Titles & Headers
            'users_management' => 'إدارة المستخدمين',
            'dashboard' => 'لوحة التحكم',
            'users_list' => 'قائمة المستخدمين',
            'add_user' => 'إضافة مستخدم',
            'create_user' => 'إنشاء مستخدم',
            'edit_user' => 'تحرير المستخدم',
            'user_details' => 'تفاصيل المستخدم',
            'user_profile' => 'الملف الشخصي للمستخدم',

            // Table Headers
            'user' => 'المستخدم',
            'contact' => 'الاتصال',
            'status' => 'الحالة',
            'roles' => 'الأدوار',
            'permissions' => 'الصلاحيات',
            'created' => 'تاريخ الإنشاء',
            'actions' => 'الإجراءات',
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'phone' => 'الهاتف',
            'avatar' => 'الصورة الشخصية',

            // Status & States
            'active' => 'نشط',
            'inactive' => 'غير نشط',
            'verified' => 'مفعّل',
            'unverified' => 'غير مفعّل',
            'all_status' => 'جميع الحالات',
            'all_verification' => 'جميع حالات التفعيل',
            'all_roles' => 'جميع الأدوار',
            'no_roles' => 'لا توجد أدوار',

            // Search & Filters
            'search_users' => 'البحث في المستخدمين...',
            'clear_filters' => 'مسح المرشحات',
            'total_users' => 'المجموع: :count مستخدم',
            'showing' => 'عرض',
            'to' => 'إلى',
            'of' => 'من',
            'results' => 'النتائج',
            'selected' => 'محدد',

            // Actions
            'view' => 'عرض',
            'edit' => 'تحرير',
            'delete' => 'حذف',
            'activate' => 'تفعيل',
            'deactivate' => 'إلغاء التفعيل',
            'resend_verification' => 'إعادة إرسال رسالة التفعيل',
            'delete_selected' => 'حذف المحدد',
            'toggle_status' => 'تبديل الحالة',

            // Messages & Confirmations
            'no_users_found' => 'لم يتم العثور على مستخدمين',
            'no_users_subtitle' => 'جرب تعديل البحث أو المرشح للعثور على ما تبحث عنه.',
            'add_first_user' => 'أضف أول مستخدم',
            'delete_user_confirm' => 'حذف المستخدم؟',
            'delete_user_message' => 'لا يمكن التراجع عن هذا الإجراء. هل أنت متأكد من رغبتك في حذف هذا المستخدم؟',
            'delete_selected_confirm' => 'حذف المستخدمين المحددين؟',
            'delete_selected_message' => 'لا يمكن التراجع عن هذا الإجراء. هل أنت متأكد من رغبتك في حذف المستخدمين المحددين؟',
            'no_users_selected' => 'لم يتم تحديد مستخدمين',
            'select_users_message' => 'الرجاء تحديد المستخدمين المراد حذفهم.',
            'yes_delete' => 'نعم، احذف',
            'cancel' => 'إلغاء',
            'ok' => 'موافق',
            'error' => 'خطأ',
            'something_went_wrong' => 'حدث خطأ ما',

            // Form Labels & Placeholders
            'user_information' => 'معلومات المستخدم',
            'personal_details' => 'التفاصيل الشخصية',
            'account_settings' => 'إعدادات الحساب',
            'role_permissions' => 'الأدوار والصلاحيات',
            'full_name' => 'الاسم الكامل',
            'email_address' => 'عنوان البريد الإلكتروني',
            'phone_number' => 'رقم الهاتف',
            'profile_avatar' => 'صورة الملف الشخصي',
            'password' => 'كلمة المرور',
            'confirm_password' => 'تأكيد كلمة المرور',
            'account_status' => 'حالة الحساب',
            'email_verification' => 'تفعيل البريد الإلكتروني',
            'assign_roles' => 'تعيين الأدوار',
            'direct_permissions' => 'الصلاحيات المباشرة',

            // Success Messages
            'user_created' => 'تم إنشاء المستخدم بنجاح!',
            'user_updated' => 'تم تحديث المستخدم بنجاح!',
            'user_deleted' => 'تم حذف المستخدم!',
            'status_updated' => 'تم تحديث الحالة!',
            'verification_sent' => 'تم إرسال رسالة التفعيل!',
            'users_deleted' => 'تم حذف المستخدمين بنجاح!',

            // Error Messages
            'creation_failed' => 'فشل في الإنشاء!',
            'update_failed' => 'فشل في التحديث!',
            'deletion_failed' => 'فشل في الحذف!',
            'status_update_failed' => 'فشل في تحديث الحالة!',
            'email_send_failed' => 'فشل في إرسال البريد الإلكتروني!',
            'action_not_allowed' => 'الإجراء غير مسموح!',
            'cannot_delete_self' => 'لا يمكنك حذف حسابك الخاص.',
            'cannot_deactivate_self' => 'لا يمكنك إلغاء تفعيل حسابك الخاص.',
            'protected_user_error' => 'لا يمكن حذف مستخدم محمي',
            'validation_error' => 'خطأ في التحقق',
            'unexpected_error' => 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى أو الاتصال بالدعم إذا استمرت المشكلة.',

            // Helper Text
            'created_by' => 'بواسطة :name',
            'updated_by' => 'بواسطة :name',
            'default_password_notice' => 'كلمة المرور الافتراضية: \'password\'. تم إرسال رسالة التفعيل إلى :email.',
            'avatar_updated' => '(تم تحديث الصورة)',
            'avatar_removed' => '(تم حذف الصورة)',
            'password_updated' => '(تم تحديث كلمة المرور)',
            'roles_assigned' => 'مع :count دور/أدوار',
            'permissions_assigned' => 'مع :count صلاحية/صلاحيات',
            'roles_and_permissions' => 'مع :roles دور/أدوار و :permissions صلاحية/صلاحيات',

            // Pagination
            'previous' => 'السابق',
            'next' => 'التالي',
            'page' => 'الصفحة',

            // Bulk Operations
            'bulk_actions' => 'العمليات المجمعة',
            'bulk_delete' => 'الحذف المجمع',
            'bulk_activate' => 'التفعيل المجمع',
            'bulk_deactivate' => 'إلغاء التفعيل المجمع',

            // Additional States
            'online' => 'متصل',
            'offline' => 'غير متصل',
            'last_seen' => 'آخر ظهور :time',
            'never_logged_in' => 'لم يسجل دخول مطلقاً',
            'email_verified_at' => 'تم تفعيل البريد في :date',
            'created_at' => 'تم الإنشاء في :date',
            'updated_at' => 'تم التحديث في :date',

            'pagination' => 'تصفح الصفحات',
            'first_page' => 'الصفحة الأولى',
            'previous_page' => 'الصفحة السابقة',
            'next_page' => 'الصفحة التالية',
            'last_page' => 'الصفحة الأخيرة',
            'go_to' => 'الذهاب إلى',
            'show' => 'عرض',
            'per_page' => 'لكل صفحة',
            'page' => 'الصفحة',
            'invalid_page_number' => 'رقم الصفحة غير صالح',
            'enter_page_number' => 'يرجى إدخال رقم بين 1 و',
        ],
        'create' => [
            // Page titles
            'page_title' => 'إنشاء مستخدم',
            'page_pretitle' => 'إدارة المستخدمين',

            // Actions
            'back_to_users' => 'العودة إلى المستخدمين',
            'cancel' => 'إلغاء',
            'create_user' => 'إنشاء مستخدم',

            // Section titles
            'basic_information' => 'المعلومات الأساسية',
            'account_security' => 'أمان الحساب',
            'user_roles' => 'أدوار المستخدم',
            'direct_permissions' => 'الصلاحيات المباشرة',

            // Form labels
            'full_name' => 'الاسم الكامل',
            'email_address' => 'البريد الإلكتروني',
            'phone_number' => 'رقم الهاتف',
            'profile_avatar' => 'الصورة الشخصية',
            'account_active' => 'الحساب نشط',
            'language' => 'اللغة',
            'custom_password' => 'كلمة المرور المخصصة',
            'confirm_password' => 'تأكيد كلمة المرور',

            // Placeholders
            'enter_full_name' => 'أدخل الاسم الكامل',
            'enter_email_address' => 'أدخل البريد الإلكتروني',
            'enter_phone_number' => 'أدخل رقم الهاتف',
            'select_language' => 'اختر اللغة',
            'leave_empty_default_password' => 'اترك الحقل فارغًا لاستخدام كلمة المرور الافتراضية',
            'confirm_the_password' => 'تأكيد كلمة المرور',

            // Help text
            'avatar_help_text' => 'رفع صورة شخصية (JPEG, PNG, JPG, GIF - الحد الأقصى: 2 ميجابايت)',
            'account_active_help' => 'تفعيل هذا الخيار لتنشيط حساب المستخدم فورًا',
            'additional_permissions_help' => 'صلاحيات إضافية غير مشمولة في الأدوار',

            // Password section
            'default_password_policy_title' => 'سياسة كلمة المرور الافتراضية',
            'default_password_policy_message' => 'سيتم إنشاء المستخدمين الجدد بكلمة المرور الافتراضية "password" ويجب عليهم التحقق من بريدهم الإلكتروني قبل الوصول إلى النظام. يجب عليهم تغيير كلمة المرور عند تسجيل الدخول الأول.',

            // Empty states
            'no_roles_available' => 'لا توجد أدوار متاحة',
            'no_roles_message' => 'لم يتم تعريف أي أدوار بعد.',
            'no_permissions_available' => 'لا توجد صلاحيات متاحة',
            'no_permissions_message' => 'لم يتم تعريف أي صلاحيات بعد.',
            'no_description' => 'لا يوجد وصف',

            // Password strength
            'very_weak' => 'ضعيفة جدًا',
            'weak' => 'ضعيفة',
            'fair' => 'متوسطة',
            'good' => 'جيدة',
            'strong' => 'قوية',

            // Language options
            'english' => 'الإنجليزية',
            'arabic' => 'العربية',
        ],
        'edit' => [
            // Page titles
            'page_title' => 'تعديل المستخدم',
            'page_pretitle' => 'إدارة المستخدمين',

            // Actions
            'view_user' => 'عرض المستخدم',
            'back_to_users' => 'العودة إلى المستخدمين',
            'cancel' => 'إلغاء',
            'update_user' => 'تحديث المستخدم',
            'upload_new_avatar' => 'رفع صورة شخصية جديدة',
            'remove_avatar' => 'إزالة الصورة الشخصية',
            'resend_verification_email' => 'إعادة إرسال بريد التحقق',

            // Status badges
            'active' => 'نشط',
            'inactive' => 'غير نشط',
            'verified' => 'تم التحقق',
            'unverified' => 'لم يتم التحقق',
            'pending' => 'قيد الانتظار',

            // Section titles
            'basic_information' => 'المعلومات الأساسية',
            'change_password' => 'تغيير كلمة المرور',
            'account_information' => 'معلومات الحساب',
            'user_roles' => 'أدوار المستخدم',
            'direct_permissions' => 'الصلاحيات المباشرة',
            'self_edit_warning' => 'تحذير التعديل الذاتي',

            // Form labels
            'full_name' => 'الاسم الكامل',
            'email_address' => 'البريد الإلكتروني',
            'phone_number' => 'رقم الهاتف',
            'profile_avatar' => 'الصورة الشخصية',
            'account_active' => 'الحساب نشط',
            'new_password' => 'كلمة المرور الجديدة',
            'confirm_new_password' => 'تأكيد كلمة المرور الجديدة',

            // Placeholders
            'enter_full_name' => 'أدخل الاسم الكامل',
            'enter_email_address' => 'أدخل البريد الإلكتروني',
            'enter_phone_number' => 'أدخل رقم الهاتف',
            'enter_new_password' => 'أدخل كلمة المرور الجديدة (اختياري)',
            'confirm_the_new_password' => 'تأكيد كلمة المرور الجديدة',

            // Help text
            'avatar_help_text' => 'رفع صورة شخصية (JPEG, PNG, JPG, GIF - الحد الأقصى: 2 ميجابايت)',
            'account_active_help' => 'تفعيل هذا الخيار لتنشيط حساب المستخدم',
            'additional_permissions_help' => 'صلاحيات إضافية غير مشمولة في الأدوار',

            // Password section
            'password_update_title' => 'تحديث كلمة المرور',
            'password_update_message' => 'اترك حقول كلمة المرور فارغة للحفاظ على كلمة المرور الحالية دون تغيير. إذا قمت بإدخال كلمة مرور جديدة، سيحتاج المستخدم إلى استخدامها في تسجيل الدخول القادم.',

            // Password strength
            'very_weak' => 'ضعيفة جداً',
            'weak' => 'ضعيفة',
            'fair' => 'متوسطة',
            'good' => 'جيدة',
            'strong' => 'قوية',

            // Account info
            'created' => 'تم الإنشاء',
            'last_updated' => 'آخر تحديث',
            'email_verified' => 'تم التحقق من البريد',
            'email_verification' => 'التحقق من البريد الإلكتروني',
            'not_verified_yet' => 'لم يتم التحقق بعد',

            // Self-edit warning
            'self_edit_title' => 'أنت تقوم بتعديل حسابك الخاص',
            'self_edit_message' => 'كن حذراً عند تعديل أدوارك وصلاحياتك. إزالة أدوار المسؤول أو تعطيل حسابك قد يمنعك من إدارة النظام.',

            // Empty states
            'no_roles_available' => 'لا توجد أدوار متاحة',
            'no_roles_message' => 'لم يتم تعريف أي أدوار بعد.',
            'no_permissions_available' => 'لا توجد صلاحيات متاحة',
            'no_permissions_message' => 'لم يتم تعريف أي صلاحيات بعد.',
            'no_description' => 'لا يوجد وصف',

            // Undo button
            'undo_remove' => 'تراجع عن الإزالة',
        ],
        'show' => [
            // Page metadata
            'page_title' => 'ملف المستخدم: :name',
            'page_pretitle' => 'تفاصيل المستخدم',

            // Page actions
            'edit_button' => 'تعديل المستخدم',
            'back_button' => 'العودة إلى المستخدمين',

            // Status badges
            'status_active' => 'نشط',
            'status_inactive' => 'غير نشط',
            'verified' => 'تم التحقق',
            'unverified' => 'غير متحقق',

            // Profile card
            'no_address' => 'لم يتم تقديم عنوان',
            'joined' => 'تاريخ الانضمام',
            'last_update' => 'آخر تحديث',

            // Quick actions
            'quick_actions' => 'إجراءات سريعة',
            'resend_verification' => 'إعادة إرسال بريد التحقق',
            'deactivate_account' => 'إلغاء تنشيط الحساب',
            'activate_account' => 'تنشيط الحساب',

            // Basic information
            'basic_info_title' => 'المعلومات الأساسية',
            'full_name' => 'الاسم الكامل',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الهاتف',
            'address' => 'العنوان',

            // Roles and permissions
            'roles_permissions_title' => 'الأدوار والصلاحيات',
            'roles' => 'الأدوار',
            'no_roles' => 'لم يتم تعيين أي أدوار',
            'direct_permissions' => 'الصلاحيات المباشرة',
            'no_permissions' => 'لم يتم تعيين أي صلاحيات مباشرة',

            // Audit information
            'audit_title' => 'معلومات التدقيق',
            'created_at' => 'تاريخ الإنشاء',
            'created_by' => 'أنشئ بواسطة',
            'updated_at' => 'تاريخ التحديث',
            'updated_by' => 'تم التحديث بواسطة',
            'verified_at' => 'تم التحقق في',
        ],
        'userRequest' => [
            // Validation messages
            'name_required' => 'حقل الاسم مطلوب.',
            'name_min' => 'يجب أن يتكون الاسم من 2 أحرف على الأقل.',
            'name_max' => 'يجب ألا يتجاوز الاسم 255 حرفًا.',

            'email_required' => 'حقل البريد الإلكتروني مطلوب.',
            'email_email' => 'يرجى إدخال عنوان بريد إلكتروني صالح.',
            'email_unique' => 'عنوان البريد الإلكتروني هذا مسجل بالفعل.',
            'email_max' => 'يجب ألا يتجاوز البريد الإلكتروني 255 حرفًا.',

            'phone_max' => 'يجب ألا يتجاوز رقم الهاتف 20 حرفًا.',

            'language_required' => 'يرجى اختيار لغة.',
            'language_in' => 'اللغة المختارة غير صالحة.',

            'password_required' => 'حقل كلمة المرور مطلوب.',
            'password_min' => 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل.',
            'password_confirmed' => 'تأكيد كلمة المرور غير متطابق.',

            'avatar_image' => 'يجب أن تكون الصورة الشخصية ملف صورة.',
            'avatar_mimes' => 'يجب أن تكون الصورة الشخصية من نوع: jpeg، png، jpg، gif.',
            'avatar_max' => 'يجب ألا يتجاوز حجم ملف الصورة الشخصية 2 ميجابايت.',

            'roles_array' => 'يجب أن يكون حقل الأدوار مصفوفة.',
            'roles_each_string' => 'يجب أن يكون كل دور سلسلة نصية.',
            'roles_each_exists' => 'واحد أو أكثر من الأدوار المختارة غير موجود.',

            'permissions_array' => 'يجب أن يكون حقل الصلاحيات مصفوفة.',
            'permissions_each_string' => 'يجب أن تكون كل صلاحية سلسلة نصية.',
            'permissions_each_exists' => 'واحد أو أكثر من الصلاحيات المختارة غير موجود.',

            'roles_self_demotion' => 'لا يمكنك إزالة أدوار الإدارة من حسابك الخاص.',

            // Custom attributes
            'attribute_name' => 'الاسم الكامل',
            'attribute_email' => 'البريد الإلكتروني',
            'attribute_phone' => 'رقم الهاتف',
            'attribute_is_active' => 'حالة الحساب',
            'attribute_password' => 'كلمة المرور',
            'attribute_roles_each' => 'الدور',
            'attribute_permissions_each' => 'الصلاحية',
        ],
        'userController' => [
            // Store method success message
            'store_success_title' => 'تم إنشاء المستخدم بنجاح!',
            'store_success_text' => "تم إنشاء المستخدم ':name':assignmentText. كلمة المرور الافتراضية: 'password'. تم إرسال بريد التحقق إلى :email.",

            // Store method error message
            'store_error_title' => 'فشل الإنشاء!',
            'store_error_text' => 'حدث خطأ أثناء إنشاء المستخدم. يرجى التحقق من السجلات وإعادة المحاولة.',

            // Update method success message
            'update_success_title' => 'تم تحديث المستخدم بنجاح!',
            'update_success_text' => "تم تحديث المستخدم ':name':assignmentText:avatarText.",

            // Update method error message
            'update_error_title' => 'فشل التحديث!',
            'update_error_text' => 'حدث خطأ أثناء تحديث المستخدم. يرجى إعادة المحاولة.',

            // Destroy method self-deletion error
            'destroy_self_error_title' => 'الإجراء غير مسموح!',
            'destroy_self_error_text' => 'لا يمكنك حذف حسابك الخاص.',
            'destroy_self_confirm_button' => 'أفهم',

            // Destroy method protected user error
            'destroy_protected_error_title' => 'لا يمكن حذف مستخدم محمي',
            'destroy_protected_error_text' => "المستخدم ':name' لديه أدوار محمية (:roles) ولا يمكن حذفه.",
            'destroy_protected_confirm_button' => 'أفهم',

            // Destroy method success message
            'destroy_success_title' => 'تم حذف المستخدم!',
            'destroy_success_text' => "تم حذف المستخدم ':name' نهائيًا.",
            'destroy_success_confirm_button' => 'موافق',

            // Destroy method error message
            'destroy_error_title' => 'فشل الحذف!',
            'destroy_error_text' => 'حدث خطأ غير متوقع أثناء حذف المستخدم. يرجى إعادة المحاولة أو التواصل مع الدعم إذا استمرت المشكلة.',
            'destroy_error_footer' => 'تواصل مع المسؤول إذا استمرت هذه المشكلة.',
            'destroy_error_footer_debug' => 'خطأ: :error',
            'destroy_error_confirm_button' => 'حاول مرة أخرى',

            // Toggle status self-deactivation error
            'toggle_status_self_error_title' => 'الإجراء غير مسموح!',
            'toggle_status_self_error_text' => 'لا يمكنك إلغاء تنشيط حسابك الخاص.',

            // Toggle status success
            'toggle_status_success_message' => "تم :status المستخدم ':name' بنجاح.",
            'toggle_status_success_title_activated' => 'تم التنشيط!',
            'toggle_status_success_title_deactivated' => 'تم إلغاء التنشيط!',
            'toggle_status_success_text_activated' => "المستخدم ':name' الآن مُنشط.",
            'toggle_status_success_text_deactivated' => "المستخدم ':name' الآن غير مُنشط.",

            // Toggle status error
            'toggle_status_error_title' => 'فشل تحديث الحالة!',
            'toggle_status_error_text' => 'يرجى إعادة المحاولة أو التواصل مع المسؤول.',

            // Bulk delete validation messages
            'bulk_delete_validation_required' => 'لم يتم اختيار أي مستخدمين للحذف.',
            'bulk_delete_validation_array' => 'تنسيق اختيار المستخدمين غير صالح.',
            'bulk_delete_validation_min' => 'يجب اختيار مستخدم واحد على الأقل.',
            'bulk_delete_validation_exists' => 'واحد أو أكثر من المستخدمين المختارين غير موجود.',
            'bulk_delete_validation_integer' => 'تنسيق معرف المستخدم غير صالح.',

            // Bulk delete self-exclusion warning
            'bulk_delete_self_warning_title' => 'إشعار أمان',
            'bulk_delete_self_warning_text' => 'تم استثناء حسابك الخاص من الحذف الجماعي لأسباب أمنية.',

            // Bulk delete no valid users
            'bulk_delete_no_valid_title' => 'لم يتم اختيار مستخدمين صالحين',
            'bulk_delete_no_valid_text' => 'يرجى اختيار مستخدمين صالحين للحذف (باستثناء نفسك).',

            // Bulk delete protected users error
            'bulk_delete_protected_error_title' => 'لا يمكن حذف المستخدمين المحميين',
            'bulk_delete_protected_error_text' => 'المستخدمون التاليون لديهم أدوار محمية ولا يمكن حذفهم: :names',

            // Bulk delete success
            'bulk_delete_success_title' => 'اكتمل الحذف الجماعي!',
            'bulk_delete_success_text' => 'تم حذف :count مستخدم(ين) بنجاح: :names',

            // Bulk delete validation error
            'bulk_delete_validation_error_title' => 'خطأ في التحقق',

            // Bulk delete error
            'bulk_delete_error_title' => 'فشل الحذف الجماعي!',
            'bulk_delete_error_text' => 'حدث خطأ غير متوقع أثناء الحذف الجماعي. يرجى إعادة المحاولة أو التواصل مع الدعم إذا استمرت المشكلة.',
            'bulk_delete_error_footer' => '',
            'bulk_delete_error_footer_debug' => 'خطأ: :error',

            // Bulk delete AJAX error
            'bulk_delete_ajax_error_message' => 'حدث خطأ أثناء الحذف الجماعي.',
            'bulk_delete_ajax_no_valid_message' => 'لم يتم اختيار مستخدمين صالحين للحذف.',
            'bulk_delete_ajax_error_debug' => 'خطأ داخلي في الخادم',

            // Resend verification already verified
            'resend_verification_already_verified_title' => 'تم التحقق مسبقًا',
            'resend_verification_already_verified_text' => 'البريد الإلكتروني لهذا المستخدم تم التحقق منه مسبقًا.',

            // Resend verification success
            'resend_verification_success_title' => 'تم إرسال بريد التحقق!',
            'resend_verification_success_text' => 'تم إرسال بريد التحقق إلى :email',

            // Resend verification error
            'resend_verification_error_title' => 'فشل إرسال البريد!',
            'resend_verification_error_text' => 'تعذر إرسال بريد التحقق. يرجى إعادة المحاولة.',
        ]
    ],
];

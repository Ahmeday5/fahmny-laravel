<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Arabic (Egyptian-friendly) messages for Laravel's built-in validation
    | rules. Keeping every rule translated here means any FormRequest in any
    | module gets clear Arabic messages automatically, without repeating a
    | messages() override in every single class.
    |
    */

    'accepted' => 'يجب الموافقة على :attribute',
    'accepted_if' => 'يجب الموافقة على :attribute عندما تكون :other هي :value',
    'active_url' => 'حقل :attribute يجب أن يكون رابطًا صحيحًا',
    'after' => 'حقل :attribute يجب أن يكون تاريخًا بعد :date',
    'after_or_equal' => 'حقل :attribute يجب أن يكون تاريخًا بعد أو يساوي :date',
    'alpha' => 'حقل :attribute يجب أن يحتوي على حروف فقط',
    'alpha_dash' => 'حقل :attribute يجب أن يحتوي على حروف وأرقام وشرطات فقط',
    'alpha_num' => 'حقل :attribute يجب أن يحتوي على حروف وأرقام فقط',
    'any_of' => 'حقل :attribute غير صحيح',
    'array' => 'حقل :attribute يجب أن يكون قائمة',
    'ascii' => 'حقل :attribute يجب أن يحتوي على حروف ورموز إنجليزية فقط',
    'before' => 'حقل :attribute يجب أن يكون تاريخًا قبل :date',
    'before_or_equal' => 'حقل :attribute يجب أن يكون تاريخًا قبل أو يساوي :date',
    'between' => [
        'array' => 'حقل :attribute يجب أن يحتوي على عدد عناصر بين :min و :max',
        'file' => 'حجم :attribute يجب أن يكون بين :min و :max كيلوبايت',
        'numeric' => 'قيمة :attribute يجب أن تكون بين :min و :max',
        'string' => 'عدد حروف :attribute يجب أن يكون بين :min و :max',
    ],
    'boolean' => 'حقل :attribute يجب أن يكون صحيحًا أو خاطئًا',
    'can' => 'حقل :attribute يحتوي على قيمة غير مسموح بها',
    'confirmed' => 'تأكيد :attribute غير مطابق',
    'contains' => 'حقل :attribute يفتقد قيمة مطلوبة',
    'current_password' => 'كلمة المرور غير صحيحة',
    'date' => 'حقل :attribute يجب أن يكون تاريخًا صحيحًا',
    'date_equals' => 'حقل :attribute يجب أن يكون تاريخًا يساوي :date',
    'date_format' => 'حقل :attribute لا يطابق الصيغة :format',
    'decimal' => 'حقل :attribute يجب أن يحتوي على :decimal خانة عشرية',
    'declined' => 'يجب رفض :attribute',
    'declined_if' => 'يجب رفض :attribute عندما تكون :other هي :value',
    'different' => 'حقل :attribute و :other يجب أن يكونا مختلفين',
    'digits' => 'حقل :attribute يجب أن يتكون من :digits أرقام',
    'digits_between' => 'حقل :attribute يجب أن يكون بين :min و :max أرقام',
    'dimensions' => 'حقل :attribute يحتوي على أبعاد صورة غير صحيحة',
    'distinct' => 'حقل :attribute يحتوي على قيمة مكررة',
    'doesnt_contain' => 'حقل :attribute يجب ألا يحتوي على أي من: :values',
    'doesnt_end_with' => 'حقل :attribute يجب ألا ينتهي بأي من: :values',
    'doesnt_start_with' => 'حقل :attribute يجب ألا يبدأ بأي من: :values',
    'email' => 'يرجى إدخال بريد إلكتروني صحيح',
    'encoding' => 'حقل :attribute يجب أن يكون مشفرًا بترميز :encoding',
    'ends_with' => 'حقل :attribute يجب أن ينتهي بأحد القيم: :values',
    'enum' => ':attribute المختار غير صحيح',
    'exists' => ':attribute المختار غير موجود',
    'extensions' => 'حقل :attribute يجب أن يكون من نوع: :values',
    'file' => 'حقل :attribute يجب أن يكون ملفًا',
    'filled' => 'حقل :attribute يجب ألا يكون فارغًا',
    'gt' => [
        'array' => 'حقل :attribute يجب أن يحتوي على أكثر من :value عنصر',
        'file' => 'حجم :attribute يجب أن يكون أكبر من :value كيلوبايت',
        'numeric' => 'قيمة :attribute يجب أن تكون أكبر من :value',
        'string' => 'عدد حروف :attribute يجب أن يكون أكبر من :value',
    ],
    'gte' => [
        'array' => 'حقل :attribute يجب أن يحتوي على :value عنصر أو أكثر',
        'file' => 'حجم :attribute يجب أن يكون أكبر من أو يساوي :value كيلوبايت',
        'numeric' => 'قيمة :attribute يجب أن تكون أكبر من أو تساوي :value',
        'string' => 'عدد حروف :attribute يجب أن يكون أكبر من أو يساوي :value',
    ],
    'hex_color' => 'حقل :attribute يجب أن يكون لونًا صحيحًا',
    'image' => 'حقل :attribute يجب أن يكون صورة',
    'in' => ':attribute المختار غير صحيح',
    'in_array' => 'حقل :attribute غير موجود ضمن :other',
    'in_array_keys' => 'حقل :attribute يجب أن يحتوي على واحد على الأقل من: :values',
    'integer' => 'حقل :attribute يجب أن يكون رقمًا صحيحًا',
    'ip' => 'حقل :attribute يجب أن يكون عنوان IP صحيحًا',
    'ipv4' => 'حقل :attribute يجب أن يكون عنوان IPv4 صحيحًا',
    'ipv6' => 'حقل :attribute يجب أن يكون عنوان IPv6 صحيحًا',
    'json' => 'حقل :attribute يجب أن يكون نص JSON صحيح',
    'list' => 'حقل :attribute يجب أن يكون قائمة',
    'lowercase' => 'حقل :attribute يجب أن يكون بحروف صغيرة',
    'lt' => [
        'array' => 'حقل :attribute يجب أن يحتوي على أقل من :value عنصر',
        'file' => 'حجم :attribute يجب أن يكون أقل من :value كيلوبايت',
        'numeric' => 'قيمة :attribute يجب أن تكون أقل من :value',
        'string' => 'عدد حروف :attribute يجب أن يكون أقل من :value',
    ],
    'lte' => [
        'array' => 'حقل :attribute يجب ألا يحتوي على أكثر من :value عنصر',
        'file' => 'حجم :attribute يجب ألا يزيد عن :value كيلوبايت',
        'numeric' => 'قيمة :attribute يجب ألا تزيد عن :value',
        'string' => 'عدد حروف :attribute يجب ألا يزيد عن :value',
    ],
    'mac_address' => 'حقل :attribute يجب أن يكون عنوان MAC صحيحًا',
    'max' => [
        'array' => 'حقل :attribute يجب ألا يحتوي على أكثر من :max عنصر',
        'file' => 'حجم :attribute يجب ألا يزيد عن :max كيلوبايت',
        'numeric' => 'قيمة :attribute يجب ألا تزيد عن :max',
        'string' => 'عدد حروف :attribute يجب ألا يزيد عن :max',
    ],
    'max_digits' => 'حقل :attribute يجب ألا يحتوي على أكثر من :max أرقام',
    'mimes' => 'حقل :attribute يجب أن يكون ملفًا من نوع: :values',
    'mimetypes' => 'حقل :attribute يجب أن يكون ملفًا من نوع: :values',
    'min' => [
        'array' => 'حقل :attribute يجب أن يحتوي على :min عنصر على الأقل',
        'file' => 'حجم :attribute يجب ألا يقل عن :min كيلوبايت',
        'numeric' => 'قيمة :attribute يجب ألا تقل عن :min',
        'string' => 'عدد حروف :attribute يجب ألا يقل عن :min',
    ],
    'min_digits' => 'حقل :attribute يجب ألا يقل عن :min أرقام',
    'missing' => 'حقل :attribute يجب ألا يكون موجودًا',
    'missing_if' => 'حقل :attribute يجب ألا يكون موجودًا عندما تكون :other هي :value',
    'missing_unless' => 'حقل :attribute يجب ألا يكون موجودًا إلا إذا كانت :other هي :value',
    'missing_with' => 'حقل :attribute يجب ألا يكون موجودًا عند وجود :values',
    'missing_with_all' => 'حقل :attribute يجب ألا يكون موجودًا عند وجود :values',
    'multiple_of' => 'حقل :attribute يجب أن يكون من مضاعفات :value',
    'not_in' => ':attribute المختار غير صحيح',
    'not_regex' => 'صيغة حقل :attribute غير صحيحة',
    'numeric' => 'حقل :attribute يجب أن يكون رقمًا',
    'password' => [
        'letters' => 'حقل :attribute يجب أن يحتوي على حرف واحد على الأقل',
        'mixed' => 'حقل :attribute يجب أن يحتوي على حرف كبير وحرف صغير على الأقل',
        'numbers' => 'حقل :attribute يجب أن يحتوي على رقم واحد على الأقل',
        'symbols' => 'حقل :attribute يجب أن يحتوي على رمز واحد على الأقل',
        'uncompromised' => 'كلمة المرور هذه تم تسريبها من قبل في اختراقات بيانات معروفة، يرجى اختيار كلمة مرور أخرى',
    ],
    'present' => 'حقل :attribute يجب أن يكون موجودًا',
    'present_if' => 'حقل :attribute يجب أن يكون موجودًا عندما تكون :other هي :value',
    'present_unless' => 'حقل :attribute يجب أن يكون موجودًا إلا إذا كانت :other هي :value',
    'present_with' => 'حقل :attribute يجب أن يكون موجودًا عند وجود :values',
    'present_with_all' => 'حقل :attribute يجب أن يكون موجودًا عند وجود :values',
    'prohibited' => 'حقل :attribute غير مسموح به',
    'prohibited_if' => 'حقل :attribute غير مسموح به عندما تكون :other هي :value',
    'prohibited_if_accepted' => 'حقل :attribute غير مسموح به عندما تتم الموافقة على :other',
    'prohibited_if_declined' => 'حقل :attribute غير مسموح به عند رفض :other',
    'prohibited_unless' => 'حقل :attribute غير مسموح به إلا إذا كانت :other ضمن :values',
    'prohibits' => 'حقل :attribute يمنع وجود :other',
    'regex' => 'صيغة حقل :attribute غير صحيحة',
    'required' => 'حقل :attribute مطلوب',
    'required_array_keys' => 'حقل :attribute يجب أن يحتوي على: :values',
    'required_if' => 'حقل :attribute مطلوب عندما تكون :other هي :value',
    'required_if_accepted' => 'حقل :attribute مطلوب عندما تتم الموافقة على :other',
    'required_if_declined' => 'حقل :attribute مطلوب عند رفض :other',
    'required_unless' => 'حقل :attribute مطلوب إلا إذا كانت :other ضمن :values',
    'required_with' => 'حقل :attribute مطلوب عند وجود :values',
    'required_with_all' => 'حقل :attribute مطلوب عند وجود :values',
    'required_without' => 'حقل :attribute مطلوب عند عدم وجود :values',
    'required_without_all' => 'حقل :attribute مطلوب عند عدم وجود أي من :values',
    'same' => 'حقل :attribute يجب أن يطابق :other',
    'size' => [
        'array' => 'حقل :attribute يجب أن يحتوي على :size عنصر',
        'file' => 'حجم :attribute يجب أن يكون :size كيلوبايت',
        'numeric' => 'قيمة :attribute يجب أن تكون :size',
        'string' => 'عدد حروف :attribute يجب أن يكون :size',
    ],
    'starts_with' => 'حقل :attribute يجب أن يبدأ بأحد القيم: :values',
    'string' => 'حقل :attribute يجب أن يكون نصًا',
    'timezone' => 'حقل :attribute يجب أن يكون منطقة زمنية صحيحة',
    'unique' => ':attribute المدخل مستخدم بالفعل',
    'uploaded' => 'فشل رفع :attribute',
    'uppercase' => 'حقل :attribute يجب أن يكون بحروف كبيرة',
    'url' => 'حقل :attribute يجب أن يكون رابطًا صحيحًا',
    'ulid' => 'حقل :attribute يجب أن يكون ULID صحيحًا',
    'uuid' => 'حقل :attribute يجب أن يكون UUID صحيحًا',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'custom' => [],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | Field names as they should read inside an Arabic sentence, e.g.
    | "حقل البريد الإلكتروني مطلوب" instead of "حقل email مطلوب".
    |
    */

    'attributes' => [
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'password_confirmation' => 'تأكيد كلمة المرور',
        'current_password' => 'كلمة المرور الحالية',
        'phone' => 'رقم الهاتف',
        'device_name' => 'اسم الجهاز',
        'agree_to_terms' => 'الموافقة على الشروط والأحكام',
        'refresh_token' => 'رمز التحديث',
        'role_id' => 'الدور',
        'permissions' => 'الصلاحيات',
        'permissions.*' => 'الصلاحية',
        'is_active' => 'الحالة',
        'search' => 'كلمة البحث',
        'page' => 'رقم الصفحة',
        'per_page' => 'عدد العناصر في الصفحة',
    ],

];

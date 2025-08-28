<?php

return [
    // خطاهای عمومی
    'required' => 'لطفا :attribute رو پر کنید',
    'email' => 'لطفا یک ایمیل معتبر وارد کنید',
    'min' => [
        'string' => ':attribute باید حداقل :min حرف داشته باشه',
    ],
    'max' => [
        'string' => ':attribute نباید بیشتر از :max حرف داشته باشه',
    ],
    'unique' => 'این :attribute قبلا ثبت شده',
    'confirmed' => 'تکرار :attribute با قبلی همخوانی نداره',
    'numeric' => ':attribute باید عدد باشد',
    'string' => ':attribute باید متن باشد',
    'exists' => 'این :attribute وجود نداره',
    'password' => 'رمز عبور اشتباه است',
    
    // خطاهای فایل و آپلود
    'image' => 'فقط میتونی عکس آپلود کنی',
    'mimes' => 'نوع فایل باید یکی از اینها باشه: :values',
    'max' => [
        'file' => 'حجم فایل نباید بیشتر از :max کیلوبایت باشه',
    ],
    
    // خطاهای تاریخ
    'date' => 'تاریخ معتبر نیست',
    'after' => 'تاریخ باید بعد از :date باشه',
    'before' => 'تاریخ باید قبل از :date باشه',
    
    // خطاهای عددی
    'between' => [
        'numeric' => ':attribute باید بین :min و :max باشه',
    ],
    'digits' => ':attribute باید :digits رقم باشه',
    
    // نام فیلدها
    'attributes' => [
        'full_name' => 'نام کامل', // این خط رو اضافه کنید
        'nat_code' => 'کد ملی',
        'class_id' => 'کلاس',
        'phone' => 'شماره تلفن',
        'mobile' => 'شماره موبایل',
        'address' => 'آدرس',
        'title' => 'عنوان',
        'description' => 'توضیحات',
        'content' => 'محتوا',
        'price' => 'قیمت',
        'quantity' => 'تعداد',
        'image' => 'عکس',
        'file' => 'فایل',
        'birth_date' => 'تاریخ تولد',
        'national_code' => 'کد ملی',
        'postal_code' => 'کد پستی',
        'city' => 'شهر',
        'province' => 'استان',
        'country' => 'کشور',
        'first_name' => 'نام',
        'last_name' => 'نام خانوادگی',
        'username' => 'نام کاربری',
        'captcha' => 'کد امنیتی',
        'current_password' => 'رمز عبور فعلی',
        'new_password' => 'رمز عبور جدید',
        'confirm_password' => 'تکرار رمز عبور',
        'message' => 'پیام',
        'subject' => 'موضوع',
        'category' => 'دسته‌بندی',
        'tags' => 'برچسب‌ها',
        'status' => 'وضعیت',
        'type' => 'نوع',
        'priority' => 'اولویت',
        'start_date' => 'تاریخ شروع',
        'end_date' => 'تاریخ پایان',
        'time' => 'زمان',
        'duration' => 'مدت زمان',
        'age' => 'سن',
        'weight' => 'وزن',
        'height' => 'قد',
        'color' => 'رنگ',
        'size' => 'سایز',
        'brand' => 'برند',
        'model' => 'مدل',
        'year' => 'سال',
        'month' => 'ماه',
        'day' => 'روز',
        'hour' => 'ساعت',
        'minute' => 'دقیقه',
        'second' => 'ثانیه',
    ],
];
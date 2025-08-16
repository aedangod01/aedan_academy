<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد | آموزشگاه موسیقی</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <!-- آیکون‌های فونت آوسام -->
       <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <!-- سایدبار -->
    @include('layouts.sidebar')

    <!-- محتوای اصلی -->
    <div class="main-content">
        @include('layouts.header')

    @yield('content')

    </div>
</body>

</html>
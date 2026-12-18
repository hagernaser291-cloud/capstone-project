
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Capstone')</title>

    <!-- الخط العربي -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- ملف التصميم الموحد -->
    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

</head>

<body>

    <!-- شريط التنقل في الصفحات العامة -->
    @if(request()->routeIs('capstone.*'))

        @include('components.navbar')

    @endif

    <!-- محتوى الصفحة -->
    @yield('content')

    <!-- ملف JavaScript الموحد -->
    <script src="{{ asset('js/script.js') }}" defer></script>

</body>

</html>

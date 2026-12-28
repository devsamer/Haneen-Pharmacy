
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'صيدلية حنين')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            صيدلية حنين
        </a>

        <div class="navbar-nav">

            <a class="nav-link @class(['active' => request()->routeIs('home')])"
               href="{{ route('home') }}">الرئيسية</a>

            <a class="nav-link @class(['active' => request()->routeIs('about')])"
               href="{{ route('about') }}">من نحن</a>

            <a class="nav-link @class(['active' => request()->routeIs('contact')])"
               href="{{ route('contact') }}">تواصل معنا</a>

            <a class="nav-link @class(['active' => request()->routeIs('offers')])"
               href="{{ route('offers') }}">العروض</a>

            <a class="nav-link @class(['active' => request()->routeIs('medicines.*')])"
               href="{{ route('medicines.index') }}">الأدوية</a>

        </div>
    </div>
</nav>

<div class="container mt-4">

    @yield('content')

</div>

<footer class="bg-success text-white text-center p-3 mt-5">
    جميع الحقوق محفوظة لصيدلية حنين © {{ date('Y') }}
</footer>

</body>
</html>

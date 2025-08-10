<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    @include('admin.css')
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        @yield('content')
    </div>

    @include('admin.footer')
</body>
</html>
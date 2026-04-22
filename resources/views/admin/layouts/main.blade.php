@include('admin.layouts.header')
@include('admin.layouts.aside')
<head>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
@yield('container')
@include('admin.layouts.footer')


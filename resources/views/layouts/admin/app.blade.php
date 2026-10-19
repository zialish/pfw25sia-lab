<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.admin.css')
</head>

<body>

    @include('layouts.admin.header')

    @include('layouts.admin.sidebar')

    <main class="content">

        {{-- main content --}}
        @yield('content')

        @include('layouts.admin.footer')

    </main>

    @include('layouts.admin.js')

</body>
</html>

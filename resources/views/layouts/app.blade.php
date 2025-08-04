<!DOCTYPE html>
<html lang="es">
<head>
    @include('layouts.partials.head') 
</head>
<body>
    @include('layouts.partials.header')

    <main>
        @yield('content')
    </main>

    @include('layouts.partials.footer')

    @stack('scripts')
</body>
</html>
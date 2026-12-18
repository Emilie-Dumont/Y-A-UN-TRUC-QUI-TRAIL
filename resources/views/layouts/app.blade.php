<!DOCTYPE html>
<html lang="fr">

<head>
    {{-- HEAD : partial commun à toutes les pages (le title est un @yield à l'intérieur) --}}
    @include('partials.head')
</head>

<body class="text-forest min-h-screen">

    {{-- NAV : partial identique sur toutes les pages --}}
    @include('partials.nav')

    {{-- HERO : trou rempli par chaque page avec @section('hero') --}}
    @yield('hero')

    {{-- CONTENT : trou rempli par chaque page avec @section('content') --}}
    @yield('content')

    {{-- FOOTER : partial identique sur toutes les pages --}}
    @include('partials.footer')

</body>

</html>

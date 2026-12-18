<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Y a un truc qui blog — @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: '#2C3B2D',
                        moss: '#8FAF6A',
                        stone: '#6B7B5E',
                        earth: '#A8845C',
                        linen: '#F0EBE1',
                        bark: '#4A3728',
                        fog: '#D6CEBF',
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                        body: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #F0EBE1;
        }

        .font-display {
            font-family: 'Playfair Display', Georgia, serif;
        }

        .card-lift {
            transition: transform 0.25s ease;
        }

        .card-lift:hover {
            transform: translateY(-5px);
        }

        .tag {
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.12em;
        }
    </style>
</head>

<body class="text-forest min-h-screen">

    <!-- NAV -->
    <header class="bg-forest text-linen">
        <div class="max-w-5xl mx-auto px-5 flex items-center justify-between h-16">
            <a href="index.html"
                class="font-display text-xl font-bold italic text-linen hover:text-moss transition-colors duration-200">
                Y a un truc qui blog
            </a>
            <nav>
                <ul class="flex items-center gap-2">
                    <li>
                        <a href="blog.html"
                            class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                            Blog
                        </a>
                    </li>
                    <li>
                        <a href="products.html"
                            class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                            Produits
                        </a>
                    </li>
                    <li>
                        <a href="qui.html"
                            class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                            Qui je suis
                        </a>
                    </li>
                    <li>
                        <a href="contacts.html"
                            class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                            Contacts
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    {{-- HERO : rempli par chaque page --}}
    @yield('hero')
    {{-- MAIN : rempli par chaque page --}}
    @yield('content')
    <!-- FOOTER -->
    <footer class="bg-forest text-fog/40 py-7 border-t border-moss/20">
        <div class="max-w-5xl mx-auto px-5 flex flex-col md:flex-row items-center justify-between gap-3 text-xs">
            <span class="font-display italic text-fog/60 text-sm">Y a un truc qui blog</span>
            <div class="flex gap-4 items-center">
                <span class="tag text-xs uppercase text-stone">#wild-life · #vegan · #trek</span>
                <span>&copy; EAFC 2023</span>
            </div>
        </div>
    </footer>

</body>

</html>

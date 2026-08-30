<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>{{ $title ?? 'Mini Catalogue' }}</title>

    {{-- Bootstrap 5 --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Notre CSS personnalisé --}}
    <link
        rel="stylesheet"
        href="{{ asset('css/app.css') }}?v=2"
    >
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">

        <div class="container">

            <a
                class="navbar-brand"
                href="{{ route('shop.index') }}"
            >
                Mini Catalogue
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div
                class="collapse navbar-collapse"
                id="mainNavbar"
            >

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="{{ route('shop.index') }}"
                        >
                            Boutique
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="{{ route('admin.produits.index') }}"
                        >
                            Administration
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    {{-- MESSAGES --}}
    <main>

        @if(session('success'))

            <div class="container pt-4">

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            </div>

        @endif


        {{-- CONTENU DE CHAQUE PAGE --}}
        @yield('content')

    </main>


    {{-- FOOTER --}}
    <footer class="site-footer">

        <div class="container text-center">

            <strong>Mini Catalogue</strong>

            <div class="small mt-2">
                Gestion simple et efficace de vos produits.
            </div>

            <div class="small mt-3">
                © {{ date('Y') }} — Tous droits réservés.
            </div>

        </div>

    </footer>


    {{-- Bootstrap JS --}}
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>
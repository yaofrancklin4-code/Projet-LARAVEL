<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ESATIC TWIN') - ESATIC TWIN</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav>
        <a href="{{ route('etudiants.index') }}" class="logo">ESATIC TWIN</a>
        <ul>
            <li>
                <a href="{{ route('etudiants.index') }}"
                   class="{{ request()->routeIs('etudiants.*') && !request()->routeIs('etudiants.create') ? 'active' : '' }}">
                    Etudiants
                </a>
            </li>
            <li>
                <a href="{{ route('etudiants.create') }}"
                   class="{{ request()->routeIs('etudiants.create') ? 'active' : '' }}">
                    + Etudiant
                </a>
            </li>
            <li>
                <a href="{{ route('filieres.create') }}"
                   class="{{ request()->routeIs('filieres.*') ? 'active' : '' }}">
                    + Filiere
                </a>
            </li>
        </ul>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">
                {!! session('success') !!}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {!! session('error') !!}
            </div>
        @endif

        @yield('content')
    </div>

    @yield('scripts')

</body>
</html>

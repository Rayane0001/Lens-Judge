<!-- Header component with navigation links and authentication options -->
<header class="bg-dark pt-3 text-white py-2 fixed-top w-100 z-index-1000">
    <nav class="d-flex justify-content-between align-items-center">
        <!-- Navigation links -->
        <ul class="list-unstyled d-flex mb-2">
            <li class="mx-3">
                <a href="{{ route('home') }}" class="text-white text-decoration-none p-2 rounded hover-bg-dark">Accueil</a>
            </li>
            <li class="mx-3">
                <a href="{{ route('about') }}" class="text-white text-decoration-none p-2 rounded hover-bg-dark">À propos</a>
            </li>
            <li class="mx-3">
                <a href="{{ route('contact') }}" class="text-white text-decoration-none p-2 rounded hover-bg-dark">Contacts</a>
            </li>
        </ul>

        <!-- Authentication options -->
        <ul class="list-unstyled d-flex mb-0 ml-auto align-items-center">
            @auth
                <li class="mx-3">
                    <a href="{{ route('dashboard.index') }}" class="text-white text-decoration-none p-2 rounded hover-bg-dark">Dashboard</a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0 d-inline">
                        @csrf
                        <button class="btn btn-danger mb-2 p-2 border-0 shadow-none">Déconnexion</button>
                    </form>
                </li>
            @else
                <li class="mx-3">
                    <a href="{{ route('login') }}" class="btn btn-danger mb-2 p-2 border-0 shadow-none">Connexion</a>
                </li>
                <li class="mx-3">
                    <a href="{{ route('register') }}" class="btn btn-danger mb-2 p-2 border-0 shadow-none">Inscription</a>
                </li>
            @endauth
        </ul>
    </nav>
</header>

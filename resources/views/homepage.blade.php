<x-app>

    @auth
        <h1> Ciao {{ Auth::user()->name }}, email: {{ Auth::user()->email }}</h1>
        <div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger" type="submit">Logout</button>
            </form>
        </div>

    @endauth

    @guest
        <h1> Ciao Ospite</h1>

        <div>
            <a href="{{ route('login') }}">Sei gia registrato? Clicca qui</a>
            <a href="{{ route('register') }}">Registrati</a>
        </div>


    @endguest
</x-app>

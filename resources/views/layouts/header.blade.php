<header class="bg-blue-600">
    <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3 text-white">
            <span class="text-xl">💰</span>
            <a href="{{ route('dashboard') }}" class="text-lg font-semibold">MoneyFlow</a>
        </div>

        <div class="flex items-center gap-4">
            @auth
                <span class="text-blue-100 hidden sm:inline">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-white text-blue-600 px-3 py-1 rounded hover:bg-blue-50">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-white hover:underline">Login</a>
                <a href="{{ route('register') }}" class="text-white hover:underline">Register</a>
            @endauth
        </div>
    </div>
</header>

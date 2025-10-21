<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Система')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Уведомления -->
    @if (session()->has('ok'))
        <div class="bg-gray-800 text-white px-4 py-2 text-center">
            {{ session('ok') }}
        </div>
    @endif
    @if (session()->has('alert'))
        <div class="bg-gray-800 text-white px-4 py-2 text-center">
            {{ session('alert') }}
        </div>
    @endif

    <!-- Навигация -->
    <div class="border-b border-gray-300 bg-white">
        <div class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="text-lg font-medium">Система</div>
            <div class="flex items-center space-x-3">
                @auth
                    <span class="text-sm">{{ Auth::user()->fio }}</span>
                    @if(Auth::user()->is_admin)
                        <a href="{{ route('dashboard.users.index') }}" class="text-sm underline">Пользователи</a>
                    @endif
                    <a href="{{ route('logout') }}" class="text-sm underline">Выход</a>
                @endauth
                @guest
                    <a href="{{ route('loginIndex') }}" class="text-sm underline">Вход</a>
                    <a href="{{ route('registerIndex') }}" class="text-sm underline">Регистрация</a>
                @endguest
            </div>
        </div>
    </div>

    <!-- Контент -->
    <div class="max-w-4xl mx-auto px-4 py-6">
        {{ $slot }}
    </div>


</body>
</html>
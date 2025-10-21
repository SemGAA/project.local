<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Блог система')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Уведомления -->
    @if (session()->has('ok'))
        <div class="bg-green-600 text-white px-4 py-3 text-center">
            {{ session('ok') }}
        </div>
    @endif
    @if (session()->has('alert'))
        <div class="bg-red-600 text-white px-4 py-3 text-center">
            {{ session('alert') }}
        </div>
    @endif

    <!-- Навигация -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="text-xl font-bold text-gray-900">БлогПлатформа</div>
                <div class="flex items-center space-x-6">
                    @auth
                        <span class="text-sm text-gray-700">{{ Auth::user()->fio }}</span>
                        <a href="{{ route('dashboard.posts.index') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Мои посты</a>
                        <a href="{{ route('dashboard.posts.create') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Новый пост</a>
                        @if(Auth::user()->is_admin)
                            <a href="{{ route('dashboard.categories.index') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Категории</a>
                            <a href="{{ route('dashboard.users.index') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Пользователи</a>
                        @endif
                        <a href="{{ route('logout') }}" class="text-sm text-red-600 hover:text-red-800 transition-colors">Выход</a>
                    @endauth
                    @guest
                        <a href="{{ route('loginIndex') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Вход</a>
                        <a href="{{ route('registerIndex') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Регистрация</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <!-- Контент -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </div>
</body>
</html>
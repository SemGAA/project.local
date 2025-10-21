<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BlogPlatform')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        accent: {
                            50: '#fdf4ff',
                            100: '#fae8ff',
                            500: '#d946ef',
                            600: '#c026d3',
                            700: '#a21caf',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-primary-50 to-accent-50 min-h-screen">
    <!-- Уведомления -->
    @if (session()->has('ok'))
        <div class="bg-green-500 text-white px-4 py-3 text-center font-medium">
            <i class="fas fa-check-circle mr-2"></i>{{ session('ok') }}
        </div>
    @endif
    @if (session()->has('alert'))
        <div class="bg-red-500 text-white px-4 py-3 text-center font-medium">
            <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('alert') }}
        </div>
    @endif

    <!-- Навигация -->
    <nav class="bg-white/80 backdrop-blur-md shadow-lg border-b border-primary-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Логотип -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-primary-500 to-accent-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-pen-nib text-white text-lg"></i>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-accent-600 bg-clip-text text-transparent">
                        BlogPlatform
                    </span>
                </div>

                <!-- Меню -->
                <div class="flex items-center space-x-6">
                    @auth
                        <div class="flex items-center space-x-4">
                            <span class="text-primary-700 font-medium">
                                <i class="fas fa-user mr-1"></i>{{ Auth::user()->fio }}
                            </span>
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('dashboard.posts.index') }}" 
                                   class="text-gray-600 hover:text-primary-600 transition-colors font-medium flex items-center space-x-1">
                                    <i class="fas fa-newspaper"></i>
                                    <span>Мои посты</span>
                                </a>
                                <a href="{{ route('dashboard.posts.create') }}" 
                                   class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-lg transition-colors font-medium flex items-center space-x-1">
                                    <i class="fas fa-plus"></i>
                                    <span>Новый пост</span>
                                </a>
                                @if(Auth::user()->is_admin)
                                    <a href="{{ route('dashboard.users.index') }}" 
                                       class="text-gray-600 hover:text-accent-600 transition-colors font-medium flex items-center space-x-1">
                                        <i class="fas fa-users"></i>
                                        <span>Пользователи</span>
                                    </a>
                                    <a href="{{ route('dashboard.categories.index') }}" 
                                       class="text-gray-600 hover:text-accent-600 transition-colors font-medium flex items-center space-x-1">
                                        <i class="fas fa-tags"></i>
                                        <span>Категории</span>
                                    </a>
                                @endif
                            </div>
                            <a href="{{ route('logout') }}" 
                               class="text-red-500 hover:text-red-700 transition-colors font-medium flex items-center space-x-1">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Выход</span>
                            </a>
                        </div>
                    @endauth
                    @guest
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('loginIndex') }}" 
                               class="text-primary-600 hover:text-primary-700 transition-colors font-medium flex items-center space-x-1">
                                <i class="fas fa-sign-in-alt"></i>
                                <span>Вход</span>
                            </a>
                            <a href="{{ route('registerIndex') }}" 
                               class="bg-gradient-to-r from-primary-500 to-accent-500 hover:from-primary-600 hover:to-accent-600 text-white px-6 py-2 rounded-lg transition-all font-medium flex items-center space-x-1 shadow-lg">
                                <i class="fas fa-user-plus"></i>
                                <span>Регистрация</span>
                            </a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Контент -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>

    <!-- Футер -->
    <footer class="bg-white/50 border-t border-primary-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="text-center text-gray-600">
                <p>&copy; 2024 BlogPlatform. Все права защищены.</p>
            </div>
        </div>
    </footer>
</body>
</html>
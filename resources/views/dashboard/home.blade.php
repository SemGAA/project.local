<x-layout title="Панель управления">
    <div class="space-y-6">
        <div class="text-2xl font-bold text-gray-800">Панель управления</div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @if(Auth::user()->is_admin)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <div class="text-lg font-semibold text-blue-800">Администратор</div>
                <div class="text-sm text-blue-600 mt-2">У вас есть полный доступ к системе</div>
            </div>
            @endif
            
            <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                <div class="text-lg font-semibold text-gray-800">Быстрые действия</div>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('dashboard.posts.index') }}" class="block text-blue-600 hover:text-blue-800 text-sm">
                        📝 Мои посты
                    </a>
                    <a href="{{ route('dashboard.posts.create') }}" class="block text-blue-600 hover:text-blue-800 text-sm">
                        ✨ Создать пост
                    </a>
                    @if(Auth::user()->is_admin)
                    <a href="{{ route('dashboard.categories.index') }}" class="block text-blue-600 hover:text-blue-800 text-sm">
                        📂 Управление категориями
                    </a>
                    <a href="{{ route('dashboard.users.index') }}" class="block text-blue-600 hover:text-blue-800 text-sm">
                        👥 Управление пользователями
                    </a>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
            <div class="text-sm text-gray-600">Добро пожаловать в систему управления контентом</div>
        </div>
    </div>
</x-layout>
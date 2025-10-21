<x-layout title="Мои посты">
    <div class="space-y-6">
        <!-- Заголовок и кнопка -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Мои посты</h1>
                <p class="text-gray-600 mt-2">Управление вашими публикациями</p>
            </div>
            <a href="{{ route('dashboard.posts.create') }}" 
               class="bg-gradient-to-r from-primary-500 to-accent-500 hover:from-primary-600 hover:to-accent-600 text-white px-6 py-3 rounded-lg transition-all font-medium flex items-center space-x-2 shadow-lg">
                <i class="fas fa-plus"></i>
                <span>Создать пост</span>
            </a>
        </div>

        <!-- Карточки постов -->
        <div class="grid gap-6">
            @forelse ($posts as $post)
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $post->title }}</h3>
                        
                        @if($post->summary)
                        <p class="text-gray-600 mb-3">{{ $post->summary }}</p>
                        @endif

                        <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
                            <span class="flex items-center space-x-1">
                                <i class="fas fa-tag"></i>
                                <span>{{ $post->category->name }}</span>
                            </span>
                            <span class="flex items-center space-x-1">
                                <i class="far fa-clock"></i>
                                <span>{{ $post->created_at->format('d.m.Y H:i') }}</span>
                            </span>
                            <span class="flex items-center space-x-1">
                                <i class="fas fa-eye"></i>
                                <span>{{ $post->views_count }} просмотров</span>
                            </span>
                        </div>

                        <!-- Статус -->
                        <div class="inline-flex items-center space-x-2">
                            @if($post->is_published)
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium flex items-center space-x-1">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Опубликован</span>
                                </span>
                            @else
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium flex items-center space-x-1">
                                    <i class="fas fa-pencil-alt"></i>
                                    <span>Черновик</span>
                                </span>
                            @endif
                            
                            @if(Auth::user()->is_admin && !$post->belongsToUser(Auth::user()))
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                    Автор: {{ $post->author->fio }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Действия -->
                    <div class="flex items-center space-x-2 ml-4">
                        <a href="{{ route('dashboard.posts.edit', $post) }}" 
                           class="bg-primary-500 hover:bg-primary-600 text-white p-2 rounded-lg transition-colors flex items-center space-x-1 text-sm">
                            <i class="fas fa-edit"></i>
                            <span class="hidden sm:inline">Редактировать</span>
                        </a>
                        <form action="{{ route('dashboard.posts.destroy', $post) }}" method="post" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition-colors flex items-center space-x-1 text-sm"
                                    onclick="return confirm('Удалить этот пост?')">
                                <i class="fas fa-trash"></i>
                                <span class="hidden sm:inline">Удалить</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-12 text-center">
                <i class="fas fa-newspaper text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-600 mb-2">Пока нет постов</h3>
                <p class="text-gray-500 mb-6">Создайте свой первый пост!</p>
                <a href="{{ route('dashboard.posts.create') }}" 
                   class="bg-gradient-to-r from-primary-500 to-accent-500 hover:from-primary-600 hover:to-accent-600 text-white px-6 py-3 rounded-lg transition-all font-medium inline-flex items-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>Создать первый пост</span>
                </a>
            </div>
            @endforelse
        </div>

        <!-- Навигация -->
        <div class="flex justify-between items-center pt-6">
            <a href="{{ route('dashboard.home') }}" 
               class="text-primary-600 hover:text-primary-700 font-medium flex items-center space-x-2">
                <i class="fas fa-arrow-left"></i>
                <span>Вернуться в панель управления</span>
            </a>
            
            @if($posts->count() > 0)
            <div class="text-sm text-gray-500">
                Всего постов: <span class="font-bold text-primary-600">{{ $posts->count() }}</span>
            </div>
            @endif
        </div>
    </div>
</x-layout>
<x-layout title="Мои посты">
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div class="text-xl font-medium">Мои посты</div>
            <a href="{{ route('dashboard.posts.create') }}" 
               class="bg-gray-800 text-white px-4 py-2 text-sm">
                Создать пост
            </a>
        </div>
        
        <div class="bg-white border border-gray-300">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-300">
                        <th class="text-left p-3 text-sm font-medium">Заголовок</th>
                        <th class="text-left p-3 text-sm font-medium">Категория</th>
                        <th class="text-left p-3 text-sm font-medium">Статус</th>
                        <th class="text-left p-3 text-sm font-medium">Дата</th>
                        <th class="text-left p-3 text-sm font-medium">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                    <tr class="border-b border-gray-200">
                        <td class="p-3 text-sm">
                            <div class="font-medium">{{ $post->title }}</div>
                            <div class="text-gray-600 text-xs mt-1">{{ $post->excerpt }}</div>
                        </td>
                        <td class="p-3 text-sm">{{ $post->category->name }}</td>
                        <td class="p-3 text-sm">
                            @if($post->is_published)
                                <span class="text-green-600">Опубликован</span>
                            @else
                                <span class="text-yellow-600">Черновик</span>
                            @endif
                        </td>
                        <td class="p-3 text-sm text-gray-600">
                            {{ $post->created_at->format('d.m.Y') }}
                        </td>
                        <td class="p-3 text-sm">
                            <div class="flex space-x-2">
                                <a href="{{ route('dashboard.posts.edit', $post) }}" 
                                   class="text-blue-600 underline text-sm">
                                    Редактировать
                                </a>
                                <form action="{{ route('dashboard.posts.destroy', $post) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 underline text-sm"
                                            onclick="return confirm('Удалить этот пост?')">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-600 text-sm">
                            У вас пока нет постов
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div>
            <a href="{{ route('dashboard.home') }}" class="text-sm underline">В панель управления</a>
        </div>
    </div>
</x-layout>
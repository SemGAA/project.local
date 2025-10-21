<x-layout title="Создать пост">
    <div class="max-w-4xl mx-auto">
        <!-- Заголовок -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Создать новый пост</h1>
            <p class="text-gray-600 mt-2">Поделитесь своими мыслями с миром</p>
        </div>
        
        <!-- Форма -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <form action="{{ route('dashboard.posts.store') }}" method="post" class="space-y-6">
                @csrf
                
                <!-- Заголовок -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-1">
                        <i class="fas fa-heading text-primary-500"></i>
                        <span>Заголовок поста</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors text-lg font-medium" 
                           placeholder="Введите заголовок..." required>
                    @error('title')
                        <div class="text-red-600 text-sm mt-2 flex items-center space-x-1">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
                
                <!-- Категория и изображение в одной строке -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Категория -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-1">
                            <i class="fas fa-tag text-primary-500"></i>
                            <span>Категория</span>
                        </label>
                        <select name="category_id" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" required>
                            <option value="">Выберите категорию</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="text-red-600 text-sm mt-2 flex items-center space-x-1">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                    
                    <!-- Изображение -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-1">
                            <i class="fas fa-image text-primary-500"></i>
                            <span>URL изображения</span>
                        </label>
                        <input type="url" name="featured_image" value="{{ old('featured_image') }}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                               placeholder="https://example.com/image.jpg">
                        @error('featured_image')
                            <div class="text-red-600 text-sm mt-2 flex items-center space-x-1">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>
                
                <!-- Краткое описание -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-1">
                        <i class="fas fa-align-left text-primary-500"></i>
                        <span>Краткое описание</span>
                        <span class="text-gray-400 text-xs">(необязательно)</span>
                    </label>
                    <textarea name="summary" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" 
                              rows="3" placeholder="Краткое описание вашего поста...">{{ old('summary') }}</textarea>
                    @error('summary')
                        <div class="text-red-600 text-sm mt-2 flex items-center space-x-1">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
                
                <!-- Содержание -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center space-x-1">
                        <i class="fas fa-file-alt text-primary-500"></i>
                        <span>Содержание</span>
                    </label>
                    <textarea name="content" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" 
                              rows="12" placeholder="Напишите содержание вашего поста..." required>{{ old('content') }}</textarea>
                    @error('content')
                        <div class="text-red-600 text-sm mt-2 flex items-center space-x-1">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
                
                <!-- Настройки публикации -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" name="is_published" value="1" id="is_published" 
                                   class="sr-only"
                                   {{ old('is_published') ? 'checked' : '' }}>
                            <div class="block bg-gray-300 w-12 h-6 rounded-full transition-colors"></div>
                            <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform"></div>
                        </div>
                        <span class="text-gray-700 font-medium">Опубликовать сразу</span>
                    </label>
                    <p class="text-gray-500 text-sm mt-2 ml-15">Если включено, пост будет сразу доступен для чтения</p>
                </div>
                
                <!-- Кнопки -->
                <div class="flex space-x-4 pt-6">
                    <button type="submit" 
                            class="bg-gradient-to-r from-primary-500 to-accent-500 hover:from-primary-600 hover:to-accent-600 text-white px-8 py-3 rounded-lg transition-all font-medium flex items-center space-x-2 shadow-lg flex-1 justify-center">
                        <i class="fas fa-plus"></i>
                        <span>Создать пост</span>
                    </button>
                    <a href="{{ route('dashboard.posts.index') }}" 
                       class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-3 rounded-lg transition-colors font-medium flex items-center space-x-2 flex-1 justify-center">
                        <i class="fas fa-arrow-left"></i>
                        <span>Отмена</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <style>
        input:checked ~ .dot {
            transform: translateX(150%);
            background-color: #10b981;
        }
        input:checked ~ .block {
            background-color: #10b981;
        }
    </style>
</x-layout>
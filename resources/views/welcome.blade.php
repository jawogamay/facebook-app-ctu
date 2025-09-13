<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Facebook-like Social App</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        facebook: '#1877f2',
                        'facebook-hover': '#166fe5'
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-md border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-facebook">
                    <i class="fab fa-facebook-square mr-2"></i>
                    Social Feed
                </h1>
                <div class="text-gray-600">
                    <i class="fas fa-user-circle text-2xl"></i>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="max-w-2xl mx-auto py-6 px-4">
        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Post Creation Form -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <form action="{{ route('posts.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- User Avatar and Input -->
                <div class="flex space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-facebook rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <textarea 
                            name="content" 
                            placeholder="What's on your mind?" 
                            class="w-full p-3 border-0 resize-none text-lg placeholder-gray-500 focus:outline-none bg-gray-50 rounded-lg focus:bg-white focus:ring-2 focus:ring-facebook"
                            rows="3"
                            maxlength="1000"
                        >{{ old('content') }}</textarea>
                        
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Post Options -->
                <div class="border-t border-gray-200 pt-3">
                    <div class="flex items-center justify-between">
                        <div class="flex space-x-4 text-gray-600">
                            <button type="button" class="flex items-center space-x-2 hover:bg-gray-100 px-3 py-2 rounded-lg transition-colors">
                                <i class="fas fa-image text-green-500"></i>
                                <span class="text-sm font-medium">Photo/Video</span>
                            </button>
                            <button type="button" class="flex items-center space-x-2 hover:bg-gray-100 px-3 py-2 rounded-lg transition-colors">
                                <i class="fas fa-smile text-yellow-500"></i>
                                <span class="text-sm font-medium">Feeling/Activity</span>
                            </button>
                        </div>
                        
                        <button 
                            type="submit"
                            class="bg-facebook hover:bg-facebook-hover text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200 flex items-center space-x-2"
                        >
                            <i class="fas fa-paper-plane"></i>
                            <span>Post</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Posts Feed -->
        <div class="space-y-4">
            @forelse($posts as $post)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <!-- Post Header -->
                    <div class="p-4 border-b border-gray-100">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-facebook to-purple-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">Anonymous User</h3>
                                <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Post Content -->
                    <div class="p-4">
                        <p class="text-gray-800 leading-relaxed whitespace-pre-line">{{ $post->content }}</p>
                    </div>

                    <!-- Post Actions -->
                    <div class="border-t border-gray-100">
                        <!-- Like, Comment, Share counts -->
                        <div class="px-4 py-2 flex items-center justify-between text-sm text-gray-500 border-b border-gray-100">
                            <div class="flex items-center space-x-4">
                                <span class="flex items-center">
                                    <i class="fas fa-thumbs-up text-facebook mr-1"></i>
                                    {{ rand(0, 50) }}
                                </span>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span>{{ rand(0, 20) }} comments</span>
                                <span>{{ rand(0, 10) }} shares</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="px-4 py-2 flex items-center justify-around">
                            <button class="flex-1 flex items-center justify-center space-x-2 py-2 rounded-lg hover:bg-gray-50 transition-colors text-gray-600">
                                <i class="fas fa-thumbs-up"></i>
                                <span class="font-medium">Like</span>
                            </button>
                            <button class="flex-1 flex items-center justify-center space-x-2 py-2 rounded-lg hover:bg-gray-50 transition-colors text-gray-600">
                                <i class="fas fa-comment"></i>
                                <span class="font-medium">Comment</span>
                            </button>
                            <button class="flex-1 flex items-center justify-center space-x-2 py-2 rounded-lg hover:bg-gray-50 transition-colors text-gray-600">
                                <i class="fas fa-share"></i>
                                <span class="font-medium">Share</span>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="bg-white rounded-lg shadow-md p-8 text-center">
                    <div class="text-6xl text-gray-300 mb-4">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No posts yet</h3>
                    <p class="text-gray-500">Be the first to share something with the community!</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Floating Action Button for Mobile -->
    <div class="fixed bottom-6 right-6 md:hidden">
        <button class="bg-facebook hover:bg-facebook-hover text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center text-xl">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <script>
        // Auto-resize textarea
        const textarea = document.querySelector('textarea[name="content"]');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 150) + 'px';
            });
        }

        // Character counter
        const maxLength = 1000;
        if (textarea) {
            const counter = document.createElement('div');
            counter.className = 'text-sm text-gray-500 text-right mt-2';
            textarea.parentNode.appendChild(counter);
            
            function updateCounter() {
                const remaining = maxLength - textarea.value.length;
                counter.textContent = `${remaining} characters remaining`;
                counter.className = remaining < 100 ? 'text-sm text-red-500 text-right mt-2' : 'text-sm text-gray-500 text-right mt-2';
            }
            
            textarea.addEventListener('input', updateCounter);
            updateCounter();
        }
    </script>
</body>
</html>

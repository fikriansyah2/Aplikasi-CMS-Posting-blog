<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title }} - {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white dark:bg-gray-800 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="text-xl font-bold text-gray-900 dark:text-white">
                            {{ config('app.name', 'Laravel CMS') }}
                        </a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('home') }}" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                            Home
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                                Login
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                @if($post->featured_image)
                    <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-96 object-cover">
                @endif
                
                <div class="p-8">
                    @if($post->category)
                        <a href="{{ route('posts.category', $post->category->slug) }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                            {{ $post->category->name }}
                        </a>
                    @endif
                    
                    <h1 class="mt-4 text-4xl font-bold text-gray-900 dark:text-white">
                        {{ $post->title }}
                    </h1>
                    
                    <div class="mt-4 flex items-center text-sm text-gray-500 dark:text-gray-400">
                        <span>By {{ $post->user->name }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ $post->published_at->format('F d, Y') }}</span>
                    </div>
                    
                    @if($post->excerpt)
                        <p class="mt-6 text-xl text-gray-600 dark:text-gray-300">
                            {{ $post->excerpt }}
                        </p>
                    @endif
                    
                    <div class="mt-8 prose dark:prose-invert max-w-none">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                </div>
            </article>

            <!-- Related Posts -->
            @if($relatedPosts->count() > 0)
                <div class="mt-12">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Related Posts</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedPosts as $relatedPost)
                            <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                                @if($relatedPost->featured_image)
                                    <a href="{{ route('posts.show', $relatedPost->slug) }}">
                                        <img src="{{ $relatedPost->featured_image }}" alt="{{ $relatedPost->title }}" class="w-full h-48 object-cover">
                                    </a>
                                @endif
                                <div class="p-4">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        <a href="{{ route('posts.show', $relatedPost->slug) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                            {{ $relatedPost->title }}
                                        </a>
                                    </h3>
                                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $relatedPost->published_at->format('M d, Y') }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Back to Home -->
            <div class="mt-8 text-center">
                <a href="{{ route('home') }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                    ← Back to All Posts
                </a>
            </div>
        </main>
    </div>
</body>
</html>


<x-app-layout>
<section class="relative mb-10 overflow-hidden rounded-3xl bg-[#e9eee7] px-7 py-12 dark:bg-emerald-950 sm:px-12">
<p class="mb-5 text-xs font-bold uppercase tracking-[.24em] text-emerald-800 dark:text-emerald-300">THE FIELDNOTES JOURNAL</p>
<h1 class="max-w-2xl font-serif text-5xl leading-tight sm:text-6xl">Good stories start<br>with a little <em class="text-emerald-800 dark:text-emerald-300">curiosity.</em></h1>
<p class="mt-5 max-w-lg text-stone-600 dark:text-emerald-100">Ideas, discoveries, and everyday inspiration.<br class="hidden sm:block"> Find your next perspective, or share one of your own.</p>
<a href="{{ route('posts.create') }}" class="mt-7 inline-block rounded-full bg-emerald-800 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700">Share your story ↗</a>
<div aria-hidden="true" class="absolute -right-10 -top-10 hidden h-80 w-80 rounded-full border-[35px] border-emerald-800/10 lg:block"></div>
</section>
<div class="mb-7 flex flex-wrap items-end justify-between gap-5">
<div><p class="mb-2 text-xs font-semibold uppercase tracking-widest text-emerald-700 dark:text-emerald-400">THE LATEST</p><h2 class="font-serif text-3xl">{{ request('mine') ? 'Your stories' : 'Fresh perspectives' }}</h2></div>
<form action="{{ route('posts.index') }}" method="GET" class="flex w-full gap-2 sm:w-auto">
@if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
@if(request('mine'))<input type="hidden" name="mine" value="1">@endif
<label for="search" class="sr-only">Search stories</label><input id="search" name="search" value="{{ request('search') }}" maxlength="200" placeholder="Search stories…" class="min-w-0 flex-1 rounded-full border-stone-300 bg-white text-sm dark:border-gray-700 dark:bg-gray-900">
<button class="rounded-full bg-stone-800 px-4 text-sm text-white dark:bg-emerald-800">Search</button>
</form>
</div>
<nav aria-label="Browse categories" class="mb-8 flex flex-wrap gap-2">
<a href="{{ route('posts.index', request()->only('search','mine')) }}" @class(['rounded-full border px-4 py-2 text-sm', 'bg-emerald-800 text-white border-emerald-800'=>!request('category'), 'border-stone-300 dark:border-gray-700'=>request('category')])>All stories</a>
@foreach($categories as $category)
<a href="{{ route('posts.index', array_merge(request()->only('search','mine'), ['category'=>$category->id])) }}" @class(['rounded-full border px-4 py-2 text-sm hover:border-emerald-700', 'bg-emerald-800 text-white border-emerald-800'=>request('category') == $category->id, 'border-stone-300 dark:border-gray-700'=>request('category') != $category->id])>{{ $category->name }} <span class="ml-1 opacity-60">{{ $category->posts_count }}</span></a>
@endforeach
</nav>
@if(request('search'))<p class="mb-6 text-sm">{{ $posts->total() }} results for “{{ request('search') }}” · <a class="underline" href="{{ route('posts.index') }}">Clear filters</a></p>@endif
<div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
@forelse($posts as $post)
<article class="group overflow-hidden rounded-2xl border border-stone-200 bg-white dark:border-gray-800 dark:bg-gray-900">
<a href="{{ route('posts.show',$post) }}" class="block overflow-hidden"><img src="{{ $post->feature_image }}" alt="" loading="lazy" width="1200" height="800" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105"></a>
<div class="p-6">
<div class="mb-3 flex items-center justify-between text-xs"><a href="{{ route('posts.index',['category'=>$post->category_id]) }}" class="font-semibold uppercase tracking-wider text-emerald-800 dark:text-emerald-400">{{ $post->category->name }}</a><span class="text-stone-500 dark:text-gray-400">{{ max(1, ceil(str_word_count($post->body)/200)) }} min read</span></div>
<h3 class="mb-3 font-serif text-2xl leading-snug"><a href="{{ route('posts.show',$post) }}" class="hover:text-emerald-700">{{ $post->title }}</a></h3>
<p class="mb-6 line-clamp-2 text-sm leading-relaxed text-stone-600 dark:text-gray-400">{{ $post->body }}</p>
<div class="flex items-center justify-between border-t border-stone-100 pt-4 text-xs dark:border-gray-800"><div class="flex items-center gap-2"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100 font-bold text-emerald-800">{{ mb_substr($post->user->name,0,1) }}</span><span>{{ $post->user->name }}<span class="mt-1 block text-stone-500">{{ $post->created_at->format('M j, Y') }}</span></span></div><span class="text-stone-500">{{ $post->comments_count }} comments</span></div>
</div>
</article>
@empty
<div class="col-span-full rounded-2xl border border-dashed border-stone-300 p-14 text-center dark:border-gray-700"><h3 class="font-serif text-2xl">A blank page, full of possibility.</h3><p class="mt-3 text-stone-500">No stories match yet. Try another search or write the first one.</p><a href="{{ route('posts.create') }}" class="mt-5 inline-block text-emerald-700 underline dark:text-emerald-400">Write a story</a></div>
@endforelse
</div>
<div class="mt-10">{{ $posts->links() }}</div>
</x-app-layout>

<x-app-layout>
<article class="mx-auto max-w-4xl">
<a href="{{ route('posts.index') }}" class="text-sm text-emerald-700 dark:text-emerald-400">← All stories</a>
<a href="{{ route('posts.index',['category'=>$post->category_id]) }}" class="mb-4 mt-8 block text-xs font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-400">{{ $post->category->name }}</a>
<h1 class="font-serif text-4xl leading-tight sm:text-6xl">{{ $post->title }}</h1>
<p class="mb-6 mt-5 text-sm text-stone-500 dark:text-gray-400">By {{ $post->user->name }} · {{ $post->created_at->format('F j, Y') }} · {{ max(1,ceil(str_word_count($post->body)/200)) }} min read</p>
@can('update',$post)
<div class="mb-6 flex gap-5 text-sm"><a href="{{ route('posts.edit',$post) }}" class="text-emerald-700 underline dark:text-emerald-400">Edit story</a><form method="POST" action="{{ route('posts.destroy',$post) }}" onsubmit="return confirm('Delete this story and all its comments?')">@csrf @method('DELETE')<button class="text-red-600 dark:text-red-400">Delete story</button></form></div>
@endcan
<img src="{{ $post->feature_image }}" alt="" width="1200" height="800" class="mb-10 aspect-[16/9] w-full rounded-2xl object-cover">
<div class="mx-auto max-w-2xl whitespace-pre-wrap break-words font-serif text-xl leading-relaxed">{{ $post->body }}</div>
</article>
<section class="mx-auto mt-16 max-w-2xl border-t border-stone-200 pt-8 dark:border-gray-800" id="comments">
<h2 class="mb-6 font-serif text-3xl">Join the conversation</h2>
@auth
<form method="POST" action="{{ route('comments.store',$post) }}" class="mb-10">@csrf<label for="content" class="mb-2 block text-sm">Your comment</label><textarea name="content" id="content" rows="3" required maxlength="2000" class="w-full rounded-xl border-stone-300 dark:border-gray-700 dark:bg-gray-900" placeholder="Share a thought…">{{ old('content') }}</textarea><x-input-error :messages="$errors->get('content')" class="mt-2" /><button class="mt-3 rounded-full bg-emerald-800 px-5 py-2 text-sm text-white">Post comment</button></form>
@else
<p class="mb-8 rounded-xl bg-stone-100 p-5 dark:bg-gray-900"><a href="{{ route('login') }}" class="text-emerald-700 underline dark:text-emerald-400">Log in</a> to share your thoughts.</p>
@endauth
@forelse($comments as $comment)
<div class="mb-5 rounded-xl border border-stone-200 p-5 dark:border-gray-800"><div class="flex justify-between gap-3 text-sm"><span class="font-semibold">{{ $comment->user->name }} <span class="ml-2 text-xs font-normal text-stone-500">{{ $comment->created_at->diffForHumans() }}</span></span>@can('delete',$comment)<form method="POST" action="{{ route('comments.destroy',$comment) }}" onsubmit="return confirm('Delete this comment?')">@csrf @method('DELETE')<button class="text-xs text-red-600 dark:text-red-400">Delete</button></form>@endcan</div><p class="mt-3 whitespace-pre-wrap break-words text-sm leading-relaxed">{{ $comment->content }}</p></div>
@empty<p class="text-stone-500">No comments yet. Start the conversation.</p>@endforelse
{{ $comments->links() }}
</section>
</x-app-layout>

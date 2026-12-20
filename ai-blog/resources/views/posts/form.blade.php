<x-app-layout>
<div class="mx-auto max-w-3xl">
<a href="{{ route('posts.index') }}" class="text-sm text-emerald-700 dark:text-emerald-400">← Back to stories</a>
<h1 class="mb-3 mt-6 font-serif text-4xl">{{ $post->exists ? 'Refine your story.' : 'Every perspective matters.' }}</h1>
<p class="mb-8 text-stone-500">Give your ideas a place to grow.</p>
<form method="POST" action="{{ $post->exists ? route('posts.update',$post) : route('posts.store') }}" class="space-y-6 rounded-2xl border border-stone-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900 sm:p-8">
@csrf
@if($post->exists) @method('PUT') @endif
<div><x-input-label for="title" value="Title" /><x-text-input id="title" name="title" class="mt-2 w-full" :value="old('title',$post->title)" required maxlength="255" autofocus /><x-input-error :messages="$errors->get('title')" class="mt-2" /></div>
<div><x-input-label for="category_id" value="Category" /><select id="category_id" name="category_id" required class="mt-2 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900"><option value="">Choose a category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$post->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select><x-input-error :messages="$errors->get('category_id')" class="mt-2" /></div>
<div><x-input-label for="feature_image" value="Feature image (Picsum URL)" /><x-text-input id="feature_image" name="feature_image" type="url" class="mt-2 w-full" :value="old('feature_image',$post->feature_image ?? 'https://picsum.photos/seed/'.Str::uuid().'/1200/800')" required maxlength="255" /><p class="mt-2 text-xs text-stone-500">Use https://picsum.photos/seed/your-story/1200/800 for a consistent photo.</p><x-input-error :messages="$errors->get('feature_image')" class="mt-2" /></div>
<div><x-input-label for="body" value="Your story" /><textarea id="body" name="body" rows="14" required maxlength="100000" class="mt-2 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900">{{ old('body',$post->body) }}</textarea><x-input-error :messages="$errors->get('body')" class="mt-2" /></div>
<div class="flex items-center gap-5"><button class="rounded-full bg-emerald-800 px-6 py-3 font-medium text-white hover:bg-emerald-700">{{ $post->exists ? 'Save changes' : 'Publish story' }} ↗</button><a href="{{ $post->exists ? route('posts.show',$post) : route('posts.index') }}">Cancel</a></div>
</form>
</div>
</x-app-layout>

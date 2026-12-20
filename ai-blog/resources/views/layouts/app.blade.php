<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Fieldnotes — Stories worth sharing' }}</title>
@include('layouts.theme')
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-800 antialiased dark:bg-gray-950 dark:text-gray-100">
<header class="border-b border-stone-200 bg-white dark:border-gray-800 dark:bg-gray-900">
<nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-5">
<a href="{{ route('posts.index') }}" class="flex items-center gap-2 text-2xl font-bold tracking-tight"><span class="rounded-lg bg-emerald-800 px-2 py-1 text-white">f.</span> Fieldnotes<span class="text-emerald-700">.</span></a>
<div class="flex flex-wrap items-center gap-4 text-sm font-medium">
<a href="{{ route('posts.index') }}" class="hover:text-emerald-600">Explore</a>
@auth
<a href="{{ route('posts.index', ['mine'=>1]) }}">My stories</a>
<a href="{{ route('profile.edit') }}" class="hidden sm:inline">{{ auth()->user()->name }}</a>
<a href="{{ route('posts.create') }}" class="rounded-full bg-emerald-800 px-4 py-2 text-white hover:bg-emerald-700">Write a story ↗</a>
<form method="POST" action="{{ route('logout') }}">@csrf<button>Log out</button></form>
@else
<a href="{{ route('login') }}">Log in</a>
<a href="{{ route('register') }}" class="rounded-full bg-emerald-800 px-4 py-2 text-white">Join the community ↗</a>
@endauth
@include('layouts.theme-switch')
</div>
</nav>
</header>
<main class="mx-auto min-h-[75vh] max-w-7xl px-5 py-10">
@if(session('status'))<div role="status" class="mb-6 rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-emerald-900 dark:bg-emerald-950 dark:text-emerald-200">{{ session('status') }}</div>@endif
@if(isset($header))<div class="mb-8">{{ $header }}</div>@endif
{{ $slot }}
</main>
<footer class="border-t border-stone-200 px-5 py-8 text-sm text-stone-500 dark:border-gray-800"><div class="mx-auto flex max-w-7xl flex-wrap justify-between gap-3"><span class="font-semibold">Fieldnotes.</span><span>A little curiosity. A world of stories.</span><span>© {{ date('Y') }} Fieldnotes</span></div></footer>
</body>
</html>

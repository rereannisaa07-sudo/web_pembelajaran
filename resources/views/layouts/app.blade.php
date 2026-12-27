<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Web Pembelajaran')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100">
    <nav class="bg-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <span class="font-bold text-slate-800">Web Pembelajaran</span>
            <div class="flex items-center gap-3">
                <span class="text-sm text-slate-600">{{ auth()->user()->name }}</span>
                <span class="text-xs font-semibold uppercase rounded-full bg-indigo-100 text-indigo-700 px-2.5 py-1">
                    {{ auth()->user()->role }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm rounded-lg bg-red-500 px-3 py-1.5 text-white hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-4">
        @yield('content')
    </main>
</body>
</html>
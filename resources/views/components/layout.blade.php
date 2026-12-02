<!DOCTYPE html>
<html lang="uk" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Мій Laravel проєкт' }}</title>
    @vite(['resources/scss/reset.scss', 'resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
</head>
<body {{ $attributes->merge(['class' => 'min-h-screen bg-base-200 text-base-content']) }}>
    <div class="navbar bg-base-100 shadow-sm px-4 lg:px-8">
        <div class="navbar-start">
            <a href="/" class="btn btn-ghost text-xl">Laravel Notes</a>
        </div>

        <div class="navbar-end gap-2">
            <a href="/" class="btn btn-ghost btn-sm">Head</a>
            <a href="/about" class="btn btn-ghost btn-sm">About us</a>

            @can('viewAny', App\Models\Note::class)
                <a href="/notes" class="btn btn-ghost btn-sm">Notes</a>
            @endcan

            @can('view-admin')
                <a href="/admin" class="btn btn-warning btn-outline btn-sm">Admin</a>
                <a href="/components-test" class="btn btn-ghost btn-sm">UI Test</a>
            @endcan


            @guest
                <a href="/login" class="btn btn-outline btn-sm">Log In</a>
                <a href="/register" class="btn btn-primary btn-sm">Register</a>
            @endguest

            @auth
                <form method="POST" action="/logout" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-error btn-outline btn-sm">Log Out</button>
                </form>
            @endauth
        </div>

    </div>

    <main class="max-w-4xl mx-auto p-6">
        {{ $slot }}
    </main>
</body>
</html>
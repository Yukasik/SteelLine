<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
    <title>403 — Доступ запрещён</title>
</head>

<body class="min-h-screen bg-white dark:bg-zinc-900 flex items-center justify-center p-6">
    <div class="max-w-md w-full text-center space-y-6">
        <div class="inline-flex items-center justify-center size-16 rounded-2xl bg-red-50 text-red-600 dark:bg-red-950/50 dark:text-red-400 font-bold text-2xl">
            403
        </div>

        <div class="space-y-2">
            <flux:heading size="xl">Доступ запрещён</flux:heading>
            <flux:text>
                У вас недостаточно прав для просмотра этой страницы.
            </flux:text>
        </div>

        <div>
            <flux:button variant="primary" :href="route('dashboard')">
                На главную страницу
            </flux:button>
        </div>
    </div>

    @fluxScripts
</body>

</html>
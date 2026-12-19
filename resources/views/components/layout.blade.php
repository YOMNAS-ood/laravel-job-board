<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Modern Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f6f1ea] text-slate-800 antialiased  h-full bg-gray-100">
    <div class="min-h-screen">
        <header class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between rounded-full border border-[#e8dccd] bg-white/80 px-4 py-3 shadow-sm backdrop-blur-sm sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#1f1b18] text-sm font-bold text-white">
                        Y
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.22em] text-[#7a6b5e]"> YOMNA</p>
                    </div>
                </div>
                <nav class=" items-center gap-8 text-sm text-[#50473f] md:flex">
                    <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                    <x-nav-link href="/jobs" :active="request()->is('jobs')">Jobs</x-nav-link>
                    <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>
                </nav>
                @guest
                <nav class=" items-left gap-8 text-sm text-[#50473f] md:flex">
                    <x-nav-link href="/login" :active="request()->is('login')">Log in </x-nav-link>
                    <x-nav-link href="/register" :active="request()->is('register')">Register </x-nav-link>
                </nav>
                @endguest
                @auth
                <form action="/logout" method="POST">
                    @csrf
                    <x-form-button href="/logout" method="POST">Log out</x-form-button>
                </form>
                @endauth
            </div>
        </header>
        <main class="mx-auto max-w-6xl px-4 pb-16 sm:px-6 lg:px-8">
            <section class="w-full rounded-[32px] border border-[#eadfce] bg-[#fffdfb] px-6 py-10 shadow-[0_25px_70px_rgba(46,35,27,0.08)] sm:px-8 lg:px-12 lg:py-14">
                <div class="text-3xl tracking-tight text-[#1f1b18]  sm:flex sm:justify-between">
                    <h2>{{ $heading }}</h2>
                    <x-button href="/jobs/create">Create Job</x-button>
                </div>
                <br>
                {{ $slot }}
            </section>
        </main>
    </div>
</body>

</html>
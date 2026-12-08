<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#111410">
        <link rel="manifest" href="/manifest.webmanifest">
        <title>Together — Sign in</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="flex min-h-screen items-center justify-center bg-page px-5 font-sans text-ink antialiased">
        <main class="w-full max-w-[400px] rounded-2xl border border-line bg-surface p-7 shadow-[0_2px_10px_rgba(34,40,30,0.025)] sm:p-8">
            <a href="{{ route('login') }}" class="text-[24px] font-semibold tracking-[-0.06em] text-brand">together</a>
            <h1 class="mt-7 text-[22px] font-semibold tracking-[-0.04em]">Sign in</h1>
            <p class="mt-2 text-[14px] leading-relaxed text-muted">Open your shared household space.</p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-[13px] font-medium text-ink-soft">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus class="mt-1.5 h-11 w-full rounded-xl border border-line-strong px-3.5 text-[14px] outline-none focus:border-brand/50 focus:ring-2 focus:ring-brand/15">
                </div>
                <div>
                    <label for="password" class="block text-[13px] font-medium text-ink-soft">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="mt-1.5 h-11 w-full rounded-xl border border-line-strong px-3.5 text-[14px] outline-none focus:border-brand/50 focus:ring-2 focus:ring-brand/15">
                </div>
                @error('email')
                    <p class="text-[13px] text-danger">{{ $message }}</p>
                @enderror
                <label class="flex items-center gap-2 text-[13px] text-muted">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line-strong accent-primary">
                    Keep me signed in on this device
                </label>
                <button type="submit" class="h-11 w-full rounded-xl bg-primary text-[14px] font-medium text-white transition hover:bg-primary-hover">Sign in</button>
            </form>
        </main>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#111410">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="push-public-key" content="{{ config('services.together.vapid_public_key') }}">
        <link rel="manifest" href="/manifest.webmanifest">

        <title>Together — Account</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-page font-sans text-ink antialiased">
        <script type="application/json" data-initial-closed-items>@json($closedItems)</script>
        <div class="mx-auto min-h-screen max-w-[1440px]">
            <header class="mx-auto flex h-[68px] max-w-[1180px] items-center justify-between border-b border-line px-5 sm:px-8 lg:px-10">
                <a href="{{ route('home') }}" class="text-[21px] font-semibold tracking-[-0.06em] text-brand" aria-label="Together home">together</a>
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-[14px] font-medium text-muted transition hover:bg-surface hover:text-brand">Back to home</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg px-3 py-2 text-[14px] font-medium text-faint transition hover:bg-surface hover:text-brand">Sign out</button>
                    </form>
                </div>
            </header>

            <main class="mx-auto max-w-[1180px] px-5 pb-10 pt-8 sm:px-8 sm:pt-10 lg:px-10">
                <div class="mb-7">
                    <h1 class="text-[30px] font-semibold tracking-[-0.05em]">Account</h1>
                    <p class="mt-1.5 text-[15px] text-muted">Your household and the things you’ve finished together.</p>
                </div>

                <nav class="flex gap-1 border-b border-line" role="tablist" aria-label="Account sections">
                    <button type="button" id="closed-items-tab" data-account-tab="closed-items" role="tab" aria-selected="true" aria-controls="closed-items-panel" class="border-b-2 border-brand px-4 py-3 text-[14px] font-medium text-brand">Closed Items</button>
                    <button type="button" id="members-tab" data-account-tab="members" role="tab" aria-selected="false" aria-controls="members-panel" class="border-b-2 border-transparent px-4 py-3 text-[14px] font-medium text-faint hover:text-brand">Members</button>
                </nav>

                <div data-closed-search-container class="relative mt-5">
                    <label for="closed-items-search" class="sr-only">Search closed items</label>
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.6"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    <input id="closed-items-search" data-closed-items-search type="search" autocomplete="off" placeholder="Search closed threads and to-dos…" class="h-11 w-full rounded-xl border border-line-strong bg-surface pl-10 pr-4 text-[14px] text-ink shadow-sm shadow-black/[0.02] outline-none placeholder:text-faint focus:border-brand/50 focus:ring-2 focus:ring-brand/15">
                </div>

                <div class="mt-5">
                    <section id="members-panel" data-account-panel="members" role="tabpanel" aria-labelledby="members-tab" hidden class="overflow-hidden rounded-2xl border border-line bg-surface shadow-[0_2px_10px_rgba(34,40,30,0.025)]">
                        <div class="border-b border-line px-5 py-4 sm:px-6">
                            <h2 class="text-[17px] font-semibold tracking-[-0.02em]">Members</h2>
                            <p class="mt-1 text-[13px] text-faint">People in your shared space</p>
                        </div>
                        <div class="flex flex-col gap-3 border-b border-line px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                            <div>
                                <p class="text-[14px] font-medium text-ink">Push notifications</p>
                                <p data-push-status class="mt-1 text-[12px] text-faint">Get an alert on this device when someone else adds or replies.</p>
                            </div>
                            <button type="button" data-push-toggle class="inline-flex h-9 shrink-0 items-center justify-center rounded-lg border border-line-strong bg-surface px-3.5 text-[13px] font-medium text-brand transition hover:bg-subtle">Enable notifications</button>
                        </div>
                        <div class="divide-y divide-line">
                            @foreach ($members as $member)
                                <div class="flex items-center gap-3.5 px-5 py-5 sm:px-6">
                                    <span @class([
                                        'flex h-10 w-10 items-center justify-center rounded-full text-[13px] font-semibold',
                                        'bg-avatar-you text-avatar-you-ink' => $member->is(auth()->user()),
                                        'bg-avatar-them text-avatar-them-ink' => ! $member->is(auth()->user()),
                                    ])>{{ $member->initials() }}</span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[14px] font-medium text-ink">{{ $member->name }}@if ($member->is(auth()->user())) <span class="text-faint">(you)</span>@endif</p>
                                        <p class="mt-0.5 text-[12px] text-faint">{{ $member->email }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section id="closed-items-panel" data-account-panel="closed-items" role="tabpanel" aria-labelledby="closed-items-tab" class="overflow-hidden rounded-2xl border border-line bg-surface shadow-[0_2px_10px_rgba(34,40,30,0.025)]">
                        <div class="border-b border-line px-5 py-4 sm:px-6">
                            <div class="flex items-center gap-2.5">
                                <h2 class="text-[17px] font-semibold tracking-[-0.02em]">Closed Threads and To-Dos</h2>
                                <span data-closed-count class="rounded-full bg-chip px-2 py-0.5 text-[12px] font-medium text-muted">{{ count($closedItems) }}</span>
                            </div>
                            <p class="mt-1 text-[13px] text-faint">Threads and to-dos you’ve closed together</p>
                        </div>
                        <div data-closed-list class="divide-y divide-line">
                            <p data-closed-empty hidden class="px-5 py-5 text-[13px] text-muted sm:px-6">No closed items match your search.</p>
                        </div>
                    </section>
                </div>

                <div data-closed-detail hidden class="fixed inset-0 z-50 items-center justify-center bg-black/50 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="closed-detail-title">
                    <section class="w-full max-w-[620px] overflow-hidden rounded-2xl border border-line bg-surface shadow-2xl">
                        <header class="flex items-start justify-between border-b border-line px-5 py-4 sm:px-6">
                            <div>
                                <p data-closed-detail-kind class="text-[12px] font-medium uppercase tracking-[0.1em] text-faint"></p>
                                <h2 id="closed-detail-title" data-closed-detail-title class="mt-1 text-[20px] font-semibold tracking-[-0.04em] text-ink"></h2>
                                <p data-closed-detail-assignee class="mt-1 text-[12px] text-faint"></p>
                            </div>
                            <button type="button" data-closed-detail-close class="flex h-8 w-8 items-center justify-center rounded-lg text-faint hover:bg-subtle" aria-label="Close item details">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            </button>
                        </header>
                        <div class="px-5 py-5 sm:px-6">
                            <div>
                                <h3 data-closed-detail-history-label class="text-[13px] font-semibold text-ink-soft">Conversation</h3>
                                <div data-closed-detail-history class="mt-3 max-h-[48vh] space-y-4 overflow-y-auto pr-1" aria-live="polite"></div>
                            </div>
                            <p data-closed-error hidden role="alert" class="mt-4 text-[12px] text-danger"></p>
                            <button type="button" data-closed-reopen class="mt-5 inline-flex h-9 items-center rounded-lg bg-primary px-4 text-[13px] font-medium text-white hover:bg-primary-hover">Re-Open</button>
                        </div>
                    </section>
                </div>
            </main>
        </div>
        <x-media-viewer />
    </body>
</html>

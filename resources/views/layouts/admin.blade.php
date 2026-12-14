<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('email-logo-icon.png') }}">
    <title>
        @hasSection('title')
        @yield('title') -
        @endif
        Admin · {{ config('app.name', 'Laravel') }}
    </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    data-admin-bundle="1"
    class="min-h-full bg-zinc-100/70 font-sans text-base leading-relaxed text-ink-900 antialiased lg:h-full lg:overflow-hidden">
    <div class="admin-layout" x-data="{ sidebarOpen: false }" @keydown.window.escape="sidebarOpen = false">
        <div x-show="sidebarOpen" x-transition.opacity
            class="fixed inset-0 z-40 bg-zinc-950/25 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false" x-cloak>
        </div>

        <aside class="admin-layout__sidebar" :class="{ 'is-open': sidebarOpen }">
            <div class="flex h-14 shrink-0 items-center gap-2 border-b border-zinc-200/80 bg-zinc-50/80 px-4 lg:h-16">
                <a href="{{ route('home') }}" @click="sidebarOpen = false" class="shrink-0">
                    <img src="{{ asset('logo.png') }}" alt="{{ config('app.name') }}" class="h-5 w-auto lg:h-6">
                </a>
                <span
                    class="rounded-md bg-accent-200/90 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-accent-800 ring-1 ring-zinc-300/50">Admin</span>
            </div>

            <div class="shrink-0 border-b border-zinc-200/80 px-3 pb-3 pt-2">
            </div>

            @php
            $navGroups = [
            [
            'label' => 'Overview',
            'items' => [
            ['route' => 'admin.dashboard', 'match' => ['admin.dashboard'], 'label' => 'Dashboard', 'path' => 'M3.75
            6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0
            1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25
            2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25a2.25
            2.25 0 0 1-2.25 2.25h-2.25A2.25 2.25 0 0 1 13.5 8.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0
            0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z'],
            ],
            ],
            [
            'label' => 'Catalog',
            'items' => [
            ['route' => 'admin.products.index', 'match' => ['admin.products.index', 'admin.products.create',
            'admin.products.store', 'admin.products.edit', 'admin.products.update', 'admin.products.destroy',
            'admin.categories.*'], 'label' =>
            'Products', 'path' => 'M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0
            1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504
            1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125
            1.125 1.125Z'],
            [
            'route' => 'admin.products.archived',
            'match' => ['admin.products.archived'],
            'label' => 'Archived',
            'path' => 'M4.5 6.75h15v10.5h-15z',
            ],
            ],
            ],
            [
            'label' => 'Sales',
            'items' => [
            ['route' => 'admin.orders.index', 'match' => ['admin.orders.index', 'admin.orders.show', 'admin.orders.update',
            'admin.orders.destroy'], 'label' => 'Orders', 'path' => 'M15.75
            10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0
            1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.25 10.5a3.75 3.75 0
            1 1 7.5 0'],
            [
            'route' => 'admin.orders.archived',
            'match' => ['admin.orders.archived'],
            'label' => 'Archived',
            'path' => 'M4.5 6.75h15v10.5h-15z',
            ],
            [
            'route' => 'admin.discount-codes.index',
            'match' => ['admin.discount-codes.index'],
            'label' => 'Discount codes',
            'path' => 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699
            1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16
            3.66A2.25 2.25 0 0 0 9.568 3Z M6 6h.008v.008H6V6Z',
            ],
            ],
            ],
            [
            'label' => 'People',
            'items' => [
            ['route' => 'admin.users.index', 'match' => ['admin.users.*'], 'label' => 'Users', 'path' => 'M15
            19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15
            19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 9.374 21c-2.331
            0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375
            3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
            ['route' => 'admin.messages.index', 'match' => ['admin.messages.*'], 'label' => 'Messages', 'path' =>
            'M21.75 7.5v9A2.25 2.25 0 0 1 19.5 18.75h-15A2.25 2.25 0 0 1 2.25 16.5v-9m19.5 0A2.25 2.25 0 0 0 19.5
            5.25h-15A2.25 2.25 0 0 0 2.25 7.5m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36
            0l-7.5-4.615a2.25 2.25 0 0 1-1.07-1.916V7.5'],
            ],
            ],
            [
            'label' => 'Content',
            'items' => [
            [
            'route' => 'admin.site-pages.index',
            'match' => ['admin.site-pages.*'],
            'label' => 'Site pages',
            'path' => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5
            7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621
            0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504
            1.125-1.125V11.25a9 9 0 0 0-9-9Z',
            ],
            ],
            ],
            ];
            @endphp

            <nav class="shrink-0 space-y-1 px-3 py-4 pb-6" aria-label="Admin">
                @foreach ($navGroups as $group)
                <p
                    class="{{ $loop->first ? '' : 'mt-6 ' }}px-3 pb-2 text-[10px] font-bold uppercase tracking-mega text-accent-700">
                    {{ $group['label'] }}</p>
                @foreach ($group['items'] as $item)
                <a href="{{ route($item['route']) }}" @click="sidebarOpen = false"
                    class="admin-sidebar-link {{ request()->routeIs(...$item['match']) ? 'admin-sidebar-link-active' : '' }}">
                    <svg class="size-5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['path'] }}" />
                    </svg>
                    {{ $item['label'] }}
                </a>
                @endforeach
                @endforeach
            </nav>
        </aside>

        <div class="admin-layout__main">
            <header
                class="sticky top-0 z-30 flex h-14 shrink-0 items-center justify-between gap-3 border-b border-zinc-200/80 bg-gradient-to-b from-zinc-50/95 to-zinc-100/70 px-4 shadow-sm backdrop-blur-md sm:px-6 lg:h-16 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button"
                        class="inline-flex size-10 items-center justify-center rounded-xl border border-zinc-200/90 bg-zinc-100/70 text-ink-700 shadow-sm lg:hidden"
                        @click="sidebarOpen = true" aria-label="Open menu">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium uppercase tracking-mega text-accent-700">Admin</p>
                        <p class="truncate font-display text-lg font-semibold text-ink-900 sm:text-xl">@yield('title',
                            'Dashboard')</p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2 sm:gap-4">
                    <a href="{{ route('shop.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200/90 bg-zinc-50/85 px-2.5 py-2 text-xs font-semibold text-ink-700 shadow-sm transition hover:border-accent-300 hover:bg-white sm:gap-2 sm:px-3"
                        title="Open the customer storefront">
                        <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                        <span class="hidden sm:inline">View storefront</span>
                        <span class="sm:hidden">Shop</span>
                    </a>
                    <div
                        class="relative"
                        x-data="adminNotifications('{{ route('admin.notifications.index') }}', '{{ route('admin.notifications.seen') }}')"
                        @click.outside="open = false"
                        @keydown.window.escape="open = false"
                    >
                        <button type="button" @click="open = !open"
                            class="relative inline-flex size-10 items-center justify-center rounded-xl border border-zinc-200/90 bg-zinc-50/85 text-ink-700 shadow-sm transition hover:border-accent-300 hover:bg-white"
                            aria-haspopup="true" :aria-expanded="open" aria-label="Notifications">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            <span
                                x-show="unreadCount > 0"
                                x-cloak
                                x-text="unreadCount > 99 ? '99+' : unreadCount"
                                class="absolute -right-1 -top-1 flex min-h-[1.15rem] min-w-[1.15rem] items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold leading-none text-white ring-2 ring-white"
                            ></span>
                        </button>
                        <div x-show="open" x-transition x-cloak
                            class="absolute right-0 z-40 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-elevated">
                            <div class="flex items-center justify-between border-b border-zinc-100 px-4 py-3">
                                <p class="text-sm font-semibold text-ink-900">Notifications</p>
                                <svg x-show="loading" x-cloak class="size-4 animate-spin text-ink-400" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                            </div>
                            <ul class="max-h-96 divide-y divide-zinc-100 overflow-y-auto">
                                <template x-for="item in items" :key="item.id">
                                    <li>
                                        <a :href="item.url" class="flex items-start gap-3 px-4 py-3 transition hover:bg-zinc-50" :class="item.unread ? 'bg-accent-50/50' : ''">
                                            <span class="mt-0.5 inline-flex size-8 shrink-0 items-center justify-center rounded-full"
                                                :class="item.type === 'order' ? 'bg-emerald-100 text-emerald-700' : 'bg-accent-100 text-accent-700'">
                                                <template x-if="item.type === 'order'">
                                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.25 10.5a3.75 3.75 0 1 1 7.5 0" /></svg>
                                                </template>
                                                <template x-if="item.type === 'message'">
                                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 7.5v9A2.25 2.25 0 0 1 19.5 18.75h-15A2.25 2.25 0 0 1 2.25 16.5v-9m19.5 0A2.25 2.25 0 0 0 19.5 5.25h-15A2.25 2.25 0 0 0 2.25 7.5m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0l-7.5-4.615a2.25 2.25 0 0 1-1.07-1.916V7.5" /></svg>
                                                </template>
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-sm font-semibold text-ink-900" x-text="item.title"></span>
                                                <span class="block truncate text-xs text-ink-500" x-text="item.subtitle"></span>
                                                <span class="mt-0.5 block text-[11px] text-ink-400" x-text="item.timestamp"></span>
                                            </span>
                                            <span x-show="item.unread" x-cloak class="mt-1.5 size-2 shrink-0 rounded-full bg-accent-600"></span>
                                        </a>
                                    </li>
                                </template>
                                <li x-show="! loading && items.length === 0" x-cloak class="px-4 py-8 text-center text-sm text-ink-500">
                                    No notifications yet.
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false"
                        @keydown.window.escape="open = false">
                        <button type="button" @click="open = !open"
                            class="flex items-center gap-2 rounded-xl border border-zinc-200/90 bg-zinc-50/85 py-1.5 pl-1.5 pr-2.5 shadow-sm transition hover:border-accent-300 hover:bg-white"
                            aria-haspopup="true" :aria-expanded="open">
                            <span
                                class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-accent-600 text-xs font-bold uppercase text-white">{{
                                strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="hidden max-w-[8rem] truncate text-sm font-medium text-ink-800 sm:inline">{{
                                auth()->user()->name }}</span>
                            <x-icons.chevron-down class="hidden size-4 shrink-0 text-ink-500 transition sm:inline"
                                ::class="{ 'rotate-180': open }" />
                        </button>
                        <div x-show="open" x-transition x-cloak
                            class="absolute right-0 z-40 mt-2 w-56 overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-elevated">
                            <div class="border-b border-zinc-100 px-4 py-3">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-ink-500" title="{{ auth()->user()->email }}">{{
                                    auth()->user()->email }}</p>
                                <x-admin.badge tone="accent" class="mt-2">{{ auth()->user()->role }}</x-admin.badge>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex w-full items-center px-4 py-2.5 text-left text-sm font-medium text-red-700 transition hover:bg-red-50">Log
                                    out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main
                class="mx-auto flex min-w-0 w-full max-w-[1600px] flex-1 flex-col px-4 py-6 sm:px-6 lg:px-10 lg:py-10">
                @php
                $flashes = [];
                if (session('success')) {
                $flashes[] = ['tone' => 'success', 'message' => session('success')];
                }
                if (session('error')) {
                $flashes[] = ['tone' => 'error', 'message' => session('error')];
                }
                @endphp
                @foreach ($flashes as $flash)
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition
                    class="mb-6 flex items-start justify-between gap-4 rounded-xl border px-4 py-3 text-sm shadow-sm {{ $flash['tone'] === 'success' ? 'border-emerald-200/80 bg-emerald-50 text-emerald-950' : 'border-red-200/80 bg-red-50 text-red-950' }}"
                    role="{{ $flash['tone'] === 'success' ? 'status' : 'alert' }}">
                    <span class="pt-0.5">{{ $flash['message'] }}</span>
                    <button type="button"
                        class="{{ $flash['tone'] === 'success' ? 'text-emerald-800 hover:text-emerald-950' : 'text-red-800' }}"
                        @click="show = false" aria-label="Dismiss">×</button>
                </div>
                @endforeach
                @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200/80 bg-red-50 px-4 py-3 text-sm text-red-950 shadow-sm"
                    role="alert">
                    <p class="text-xs font-bold uppercase tracking-wide text-red-900">Please fix the following</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <x-confirm-modal />

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</body>

</html>

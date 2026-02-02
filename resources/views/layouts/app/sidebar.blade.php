<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Platform')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            
            <!---->
            <!---->
            <!---->


            <div x-data="{ open: false }">
                <flux:sidebar.item
                    icon="shopping-cart"
                    @click="open = !open"
                >
                    {{ __('Documentos') }}
                </flux:sidebar.item>

                <div 
                    x-show="open"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 max-h-0"
                    x-transition:enter-end="opacity-100 max-h-96"
                    x-transition:leave="transition ease-in duration-400"
                    x-transition:leave-start="opacity-100 max-h-96"
                    x-transition:leave-end="opacity-0 max-h-0"
                    class="ml-6 overflow-hidden"
                >
                    <flux:sidebar.item
                        icon="shopping-cart"
                        :href="route('documento')"
                        :current="request()->routeIs('documento')"
                        wire:navigate
                    >
                        {{ __('Catálogo Documentos') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="shopping-cart"
                        :href="route('mis-documentos')"
                        :current="request()->routeIs('mis-documentos')"
                        wire:navigate
                    >
                        {{ __('Mis Documentos') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="shopping-cart"
                        :href="route('historial-pagos')"
                        :current="request()->routeIs('historial-pagos')"
                        wire:navigate
                    >
                        {{ __('Historial de Pagos') }}
                    </flux:sidebar.item>
                </div>
            </div>




            <!---->
            
            <!---->
            
            <!-- Solo para admins -->
            @if(auth()->check() && auth()->user()->hasRoles('admin'))
                <flux:sidebar.item
                    icon="shopping-cart"
                    :href="route('usuario')"
                    :current="request()->routeIs('usuario')"
                    wire:navigate
                >
                    {{ __('Usuarios Activos') }}
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="shopping-cart"
                    :href="route('vendido')"
                    :current="request()->routeIs('vendido')"
                    wire:navigate
                >
                    {{ __('Documentos Vendidos') }}
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="shopping-cart"
                    :href="route('pagopendiente')"
                    :current="request()->routeIs('pagopendiente')"
                    wire:navigate
                >
                    {{ __('Pagos Pendientes') }}
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="shopping-cart"
                    :href="route('acceso')"
                    :current="request()->routeIs('acceso')"
                    wire:navigate
                >
                    {{ __('Accesos Totales') }}
                </flux:sidebar.item>
            @endif
<!---->

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                    {{ __('Repository') }}
                </flux:sidebar.item>

                <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                    {{ __('Documentation') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>


        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>

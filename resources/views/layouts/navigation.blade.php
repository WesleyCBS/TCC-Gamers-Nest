<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('img/gamesnest.jpg') }}" alt="Logo" style="width: 160px; height: 50px;" />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center h-full">
                    {{-- CATÁLOGO --}}
                    <x-nav-link href="{{ url('/') }}" :active="request()->is('/')" 
                        class="!text-black !opacity-100 font-bold !border-none !shadow-none transition-transform duration-300 ease-in-out flex items-center gap-2 transform hover:scale-110">
                        <i class="fas fa-gamepad text-lg"></i> 
                        <span>{{ __('Catálogo') }}</span>
                    </x-nav-link>

                    {{-- BOTÃO DO CARRINHO --}}
                    <x-nav-link href="{{ route('carrinho.index') }}" :active="request()->routeIs('carrinho.index')"
                        class="flex items-center gap-2 font-bold hover:scale-105 transition-transform relative !text-gray-900 !opacity-100 !border-none">
                        <i class="fas fa-shopping-cart text-indigo-600 text-lg"></i>
                        <span class="!text-gray-900">{{ __('Meu Carrinho') }}</span>
                        
                        @if(session('carrinho') && count(session('carrinho')) > 0)
                            <span class="absolute -top-1 -right-4 bg-red-500 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full shadow-sm animate-bounce">
                                {{ count(session('carrinho')) }}
                            </span>
                        @endif
                    </x-nav-link>

                    @auth
                        {{-- BOTÃO FAVORITOS - AGORA PARA TODOS OS LOGADOS --}}
                        <x-nav-link href="{{ route('roupas.favoritos') }}" :active="request()->routeIs('roupas.favoritos')"
                            class="flex items-center gap-2 font-bold hover:scale-105 transition-transform !text-gray-900 !opacity-100 !border-none">
                            <i class="fas fa-heart text-red-500"></i>
                            <span>{{ __('Meus Favoritos') }}</span>
                        </x-nav-link>

                        {{-- BOTÕES EXCLUSIVOS DE ADMIN --}}
                        @if (Auth::user()->role === 'admin')
                            <x-nav-link :href="route('categorias.create')" :active="request()->routeIs('categorias.create')"
                                class="!text-indigo-600 font-black flex items-center gap-2 transform hover:scale-105 transition-all uppercase tracking-tighter !border-none">
                                <i class="fas fa-tags text-lg"></i>
                                {{ __('Adicionar Categoria') }}
                            </x-nav-link>

                            <x-nav-link :href="route('roupas.create')" :active="request()->routeIs('roupas.create')"
                                class="!text-green-600 font-black flex items-center gap-2 transform hover:scale-105 transition-all uppercase tracking-tighter !border-none">
                                <i class="fas fa-plus-square text-lg"></i>
                                {{ __('Adicionar Produto') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            {{-- MENU DO USUÁRIO --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Meu Perfil') }}</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Sair') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="space-x-4">
                        <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Entrar</a>
                        <a href="{{ route('register') }}" class="ml-4 text-sm text-indigo-600 font-bold underline">Cadastrar</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>
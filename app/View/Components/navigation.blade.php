<!-- Existing dashboard link -->
<x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
    {{ __('Dashboard') }}
</x-nav-link>

<!-- New links -->
<x-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.*')">
    {{ __('Categorías') }}
</x-nav-link>

<x-nav-link :href="route('cuentas.index')" :active="request()->routeIs('cuentas.*')">
    {{ __('Cuentas') }}
</x-nav-link>

<x-nav-link :href="route('transacciones.create')" :active="request()->routeIs('transacciones.*')">
    {{ __('Transacciones') }}
</x-nav-link>

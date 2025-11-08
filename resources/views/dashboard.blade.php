<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel principal') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-bold mb-4">Gestión Financiera</h3>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('categorias.index') }}" class="text-blue-600 hover:underline">
                        📂 Categorías
                    </a>
                </li>
                <li>
                    <a href="{{ route('cuentas.index') }}" class="text-blue-600 hover:underline">
                        💳 Cuentas
                    </a>
                </li>
                <li>
                    <a href="{{ route('transacciones.create') }}" class="text-blue-600 hover:underline">
                        💸 Registrar Transacción
                    </a>
                </li>
            </ul>
        </div>
    </div>
</x-app-layout>

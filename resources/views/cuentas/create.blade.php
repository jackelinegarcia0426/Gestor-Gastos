<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Crear Cuenta</h2>
    </x-slot>

    <div class="p-6 bg-white shadow rounded">
        <form action="{{ route('cuentas.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label>Nombre</label>
                <input type="text" name="nombre" class="w-full border rounded p-2">
            </div>
            <div class="mb-4">
                <label>Descripción</label>
                <textarea name="descripcion" class="w-full border rounded p-2"></textarea>
            </div>
            <div class="mb-4">
                <label>Saldo inicial</label>
                <input type="number" name="saldo" step="0.01" class="w-full border rounded p-2">
            </div>
            <div class="mb-4">
                <label>Moneda</label>
                <input type="text" name="moneda" class="w-full border rounded p-2" value="COP">
            </div>
            <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Guardar</button>
        </form>
    </div>
</x-app-layout>

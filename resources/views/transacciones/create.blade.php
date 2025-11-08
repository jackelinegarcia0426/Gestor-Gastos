<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Registrar Transacción</h2>
    </x-slot>

    <div class="p-6 bg-white shadow rounded">
        <form action="{{ route('transacciones.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label>Cuenta</label>
                <select name="cuenta_id" class="w-full border rounded p-2">
                    @foreach($cuentas as $cuenta)
                        <option value="{{ $cuenta->id }}">{{ $cuenta->nombre }} (Saldo: ${{ number_format($cuenta->saldo,2) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label>Categoría</label>
                <select name="categoria_id" class="w-full border rounded p-2">
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label>Tipo</label>
                <select name="tipo" class="w-full border rounded p-2">
                    <option value="ingreso">Ingreso</option>
                    <option value="gasto">Gasto</option>
                </select>
            </div>
            <div class="mb-4">
                <label>Monto</label>
                <input type="number" name="monto" step="0.01" class="w-full border rounded p-2">
            </div>
            <div class="mb-4">
                <label>Fecha</label>
                <input type="date" name="fecha" class="w-full border rounded p-2">
            </div>
            <div class="mb-4">
                <label>Descripción</label>
                <textarea name="descripcion" class="w-full border rounded p-2"></textarea>
            </div>
            <button class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Guardar</button>
        </form>
    </div>
</x-app-layout>

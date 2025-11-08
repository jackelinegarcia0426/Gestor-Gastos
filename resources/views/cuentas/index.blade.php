<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Cuentas</h2>
    </x-slot>

    <div class="p-6 bg-white shadow rounded">
        <a href="{{ route('cuentas.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">+ Nueva Cuenta</a>

        <table class="w-full mt-4 border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">Nombre</th>
                    <th class="border px-4 py-2">Descripción</th>
                    <th class="border px-4 py-2">Moneda</th>
                    <th class="border px-4 py-2">Saldo</th>
                    <th class="border px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cuentas as $cuenta)
                <tr>
                    <td class="border px-4 py-2">{{ $cuenta->nombre }}</td>
                    <td class="border px-4 py-2">{{ $cuenta->descripcion }}</td>
                    <td class="border px-4 py-2">{{ $cuenta->moneda }}</td>
                    <td class="border px-4 py-2 font-semibold text-green-600">${{ number_format($cuenta->saldo, 2) }}</td>
                    <td class="border px-4 py-2 flex space-x-2">
                        <a href="{{ route('cuentas.edit', $cuenta) }}" class="text-blue-500">Editar</a>
                        <form action="{{ route('cuentas.destroy', $cuenta) }}" method="POST">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('¿Eliminar cuenta?')" class="text-red-500">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>

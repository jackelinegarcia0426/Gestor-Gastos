<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Categorías</h2>
    </x-slot>

    <div class="p-6 bg-white shadow rounded">
        <a href="{{ route('categorias.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">+ Nueva Categoría</a>

        <table class="w-full mt-4 border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">Nombre</th>
                    <th class="border px-4 py-2">Tipo</th>
                    <th class="border px-4 py-2">Descripción</th>
                    <th class="border px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categorias as $categoria)
                <tr>
                    <td class="border px-4 py-2">{{ $categoria->nombre }}</td>
                    <td class="border px-4 py-2">{{ ucfirst($categoria->tipo) }}</td>
                    <td class="border px-4 py-2">{{ $categoria->descripcion }}</td>
                    <td class="border px-4 py-2 flex space-x-2">
                        <a href="{{ route('categorias.edit', $categoria) }}" class="text-blue-500">Editar</a>
                        <form action="{{ route('categorias.destroy', $categoria) }}" method="POST">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('¿Eliminar categoría?')" class="text-red-500">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>

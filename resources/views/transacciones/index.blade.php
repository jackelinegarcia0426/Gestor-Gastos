<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Auditoría de Saldos</h2>
    </x-slot>

    <div class="p-6 bg-white shadow rounded">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">Cuenta</th>
                    <th class="border px-4 py-2">Tipo Cambio</th>
                    <th class="border px-4 py-2">Monto</th>
                    <th class="border px-4 py-2">Saldo Anterior</th>
                    <th class="border px-4 py-2">Saldo Nuevo</th>
                    <th class="border px-4 py-2">Nota</th>
                    <th class="border px-4 py-2">Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($auditorias as $a)
                <tr>
                    <td class="border px-4 py-2">{{ $a->cuenta->nombre ?? 'N/A' }}</td>
                    <td class="border px-4 py-2">{{ ucfirst($a->tipo_cambio) }}</td>
                    <td class="border px-4 py-2">{{ $a->monto }}</td>
                    <td class="border px-4 py-2 text-red-500">{{ $a->saldo_anterior }}</td>
                    <td class="border px-4 py-2 text-green-600">{{ $a->saldo_nuevo }}</td>
                    <td class="border px-4 py-2">{{ $a->nota }}</td>
                    <td class="border px-4 py-2">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>

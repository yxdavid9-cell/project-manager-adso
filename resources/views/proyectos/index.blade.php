<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Proyectos formativos</h1>
            <a href="{{ route('proyectos.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">+ Nuevo</a>
        </div>
    </x-slot>

    {{-- Búsqueda por GET: la URL queda como /proyectos?q=texto --}}
    <form method="GET" action="{{ route('proyectos.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Buscar por nombre o código"
               class="w-full sm:w-80 border-gray-300 rounded-md shadow-sm">
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md">Buscar</button>
        @if ($q !== '')
            <a href="{{ route('proyectos.index') }}" class="px-4 py-2 text-gray-600">Limpiar</a>
        @endif
    </form>

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="px-4 py-3">Código</th>
                    <th class="px-4 py-3">Responsable</th>
                    <th class="px-4 py-3">Tipo</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                {{-- @forelse recorre los datos que envió el controlador; la vista no consulta la BD --}}
                @forelse ($proyectos as $proyecto)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $proyecto->id }}</td>
                        <td class="px-4 py-3">{{ $proyecto->nombre }}</td>
                        <td class="px-4 py-3">{{ $proyecto->codigo_proyecto }}</td>
                        <td class="px-4 py-3">{{ $proyecto->responsable }}</td>
                        <td class="px-4 py-3">{{ $proyecto->tipo_proyecto }}</td>
                        <td class="px-4 py-3">{{ $proyecto->estado }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('proyectos.show', $proyecto) }}" class="text-blue-600">Ver</a>
                                <a href="{{ route('proyectos.edit', $proyecto) }}" class="text-indigo-600">Editar</a>

                                {{-- Eliminar: DELETE + @csrf + confirmación en el navegador --}}
                                <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar este proyecto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    {{-- Mensaje amigable cuando no hay resultados --}}
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            @if ($q !== '')
                                No se encontraron proyectos para «{{ $q }}».
                            @else
                                Aún no hay proyectos registrados.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Enlaces de paginación; withQueryString() del controlador conserva ?q= --}}
    <div class="mt-4">
        {{ $proyectos->links() }}
    </div>
</x-app-layout>
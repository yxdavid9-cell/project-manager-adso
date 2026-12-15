<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Proyectos formativos</h1>
            <a href="{{ route('proyectos.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">+ Nuevo</a>
        </div>
    </x-slot>

    {{-- Búsqueda por GET: la URL queda como /proyectos?q=texto --}}
    <form method="GET" action="{{ route('proyectos.index') }}" class="mb-4 flex items-center gap-2">
        <label for="buscar-proyecto" class="sr-only">Buscar por nombre o código</label>
        <input id="buscar-proyecto" type="text" name="q" value="{{ $q }}"
               placeholder="Buscar por nombre o código"
               class="w-full sm:w-80 border-gray-300 rounded-md shadow-sm focus:border-gray-600 focus:ring-gray-600">
        <button type="submit"
                class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">Buscar</button>
        @if ($q !== '')
            <a href="{{ route('proyectos.index') }}"
               class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900 underline">Limpiar</a>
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
                    <tr class="border-t hover:bg-gray-50/60">
                        <td class="px-4 py-3">{{ $proyecto->id }}</td>
                        <td class="px-4 py-3">{{ $proyecto->nombre }}</td>
                        <td class="px-4 py-3">{{ $proyecto->codigo_proyecto }}</td>
                        <td class="px-4 py-3">{{ $proyecto->responsable }}</td>
                        <td class="px-4 py-3">{{ $proyecto->tipo_proyecto }}</td>
                        <td class="px-4 py-3">{{ $proyecto->estado }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('proyectos.show', $proyecto) }}"
                                   title="Ver detalle de {{ $proyecto->nombre }}"
                                   class="text-blue-600 hover:underline">Ver</a>
                                <a href="{{ route('proyectos.edit', $proyecto) }}"
                                   title="Editar {{ $proyecto->nombre }}"
                                   class="text-indigo-600 hover:underline">Editar</a>

                                {{-- Eliminar: DELETE + @csrf + confirmación en el navegador --}}
                                <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar el proyecto {{ addslashes($proyecto->nombre) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            title="Eliminar {{ $proyecto->nombre }}"
                                            class="text-red-600 hover:underline">Eliminar</button>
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
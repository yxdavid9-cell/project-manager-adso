<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold">Detalle del proyecto</h1>
    </x-slot>

    <div class="bg-white shadow rounded-lg p-6">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><dt class="text-gray-500 text-sm">ID</dt><dd>{{ $proyecto->id }}</dd></div>
            <div><dt class="text-gray-500 text-sm">Nombre</dt><dd>{{ $proyecto->nombre }}</dd></div>
            <div><dt class="text-gray-500 text-sm">Código del proyecto</dt><dd>{{ $proyecto->codigo_proyecto }}</dd></div>
            <div><dt class="text-gray-500 text-sm">Referencia de registro</dt><dd>{{ $proyecto->referencia_registro }}</dd></div>
            <div><dt class="text-gray-500 text-sm">Responsable</dt><dd>{{ $proyecto->responsable }}</dd></div>
            <div><dt class="text-gray-500 text-sm">Tipo de proyecto</dt><dd>{{ $proyecto->tipo_proyecto }}</dd></div>
            <div><dt class="text-gray-500 text-sm">Estado</dt><dd>{{ $proyecto->estado }}</dd></div>
            <div><dt class="text-gray-500 text-sm">Creado</dt><dd>{{ $proyecto->created_at->format('d/m/Y H:i') }}</dd></div>
            <div><dt class="text-gray-500 text-sm">Última actualización</dt><dd>{{ $proyecto->updated_at->format('d/m/Y H:i') }}</dd></div>
        </dl>

        <div class="mt-6 flex items-center gap-4">
            <a href="{{ route('proyectos.edit', $proyecto) }}" class="text-indigo-600">Editar</a>
            <a href="{{ route('proyectos.index') }}" class="text-gray-600">Volver al listado</a>

            <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST"
                  onsubmit="return confirm('¿Eliminar este proyecto?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600">Eliminar</button>
            </form>
        </div>
    </div>
</x-app-layout>
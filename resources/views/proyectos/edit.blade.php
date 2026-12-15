<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold">Editar proyecto: {{ $proyecto->codigo_proyecto }}</h1>
    </x-slot>

    {{-- Editar: @method('PUT') porque HTML solo envía GET/POST --}}
    @include('proyectos._form', [
        'action' => route('proyectos.update', $proyecto),
        'metodo' => 'PUT',
        'boton'  => 'Actualizar proyecto',
    ])
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold">Nuevo proyecto</h1>
    </x-slot>

    {{-- Crear: sin $metodo (POST), campos vacíos porque $proyecto es un modelo nuevo --}}
    @include('proyectos._form', [
        'action' => route('proyectos.store'),
        'boton'  => 'Guardar proyecto',
    ])
</x-app-layout>
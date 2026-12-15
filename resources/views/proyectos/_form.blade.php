{{--
  Parcial reutilizable (DRY) para crear y editar.
  Recibe: $action, $boton, $metodo (opcional, p. ej. 'PUT').
  Hereda del padre: $proyecto, $tipos, $estados.
--}}
<form method="POST" action="{{ $action }}" class="space-y-5 bg-white shadow rounded-lg p-6">
    @csrf
    @isset($metodo)
        @method($metodo)
    @endisset

    {{-- Listado general de errores de validación --}}
    @if ($errors->any())
        <div role="alert" class="rounded-md bg-red-100 border border-red-300 text-red-800 px-4 py-3">
            <strong>Corrige los siguientes errores:</strong>
            <ul class="list-disc ml-5 mt-1 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- old('campo', valor_del_modelo): en error recupera lo escrito; en edición precarga el dato --}}
    <div>
        <x-input-label for="nombre" value="Nombre" />
        <x-text-input id="nombre" name="nombre" type="text" class="block mt-1 w-full"
                      :value="old('nombre', $proyecto->nombre)" />
        <x-input-error :messages="$errors->get('nombre')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="codigo_proyecto" value="Código del proyecto" />
        <x-text-input id="codigo_proyecto" name="codigo_proyecto" type="text" class="block mt-1 w-full"
                      :value="old('codigo_proyecto', $proyecto->codigo_proyecto)" />
        <x-input-error :messages="$errors->get('codigo_proyecto')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="referencia_registro" value="Referencia de registro" />
        <x-text-input id="referencia_registro" name="referencia_registro" type="text" class="block mt-1 w-full"
                      :value="old('referencia_registro', $proyecto->referencia_registro)" />
        <x-input-error :messages="$errors->get('referencia_registro')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="responsable" value="Responsable" />
        <x-text-input id="responsable" name="responsable" type="text" class="block mt-1 w-full"
                      :value="old('responsable', $proyecto->responsable)" />
        <x-input-error :messages="$errors->get('responsable')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="tipo_proyecto" value="Tipo de proyecto" />
        <select id="tipo_proyecto" name="tipo_proyecto"
                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-gray-600 focus:ring-gray-600">
            <option value="">-- Selecciona --</option>
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo }}" @selected(old('tipo_proyecto', $proyecto->tipo_proyecto) === $tipo)>
                    {{ $tipo }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('tipo_proyecto')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="estado" value="Estado" />
        <select id="estado" name="estado"
                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-gray-600 focus:ring-gray-600">
            <option value="">-- Selecciona --</option>
            @foreach ($estados as $estado)
                <option value="{{ $estado }}" @selected(old('estado', $proyecto->estado) === $estado)>
                    {{ $estado }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('estado')" class="mt-1" />
    </div>

    <div class="flex items-center gap-4">
        <button type="submit"
                class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
            {{ $boton }}
        </button>
        <a href="{{ route('proyectos.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancelar</a>
    </div>
</form>
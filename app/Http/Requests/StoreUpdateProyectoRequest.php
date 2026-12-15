<?php

namespace App\Http\Requests;

use App\Models\Proyecto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUpdateProyectoRequest extends FormRequest
{
    /**
     * Devuelve true: no hay roles ni Policies en este proyecto.
     * El acceso ya lo controla el middleware "auth" en las rutas.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normaliza espacios extremos en campos de texto antes de validar.
     */
    protected function prepareForValidation(): void
    {
        $fields = [
            'nombre',
            'codigo_proyecto',
            'referencia_registro',
            'responsable',
            'tipo_proyecto',
            'estado',
        ];

        $normalized = [];
        foreach ($fields as $field) {
            if ($this->has($field) && is_string($this->input($field))) {
                $normalized[$field] = trim($this->input($field));
            }
        }

        if ($normalized !== []) {
            $this->merge($normalized);
        }
    }

    /**
     * Reglas de validación compartidas por store y update.
     */
    public function rules(): array
    {
        // En update, la ruta trae el modelo (Route Model Binding) y obtenemos su id.
        // En store no hay modelo en la ruta, así que $id es null y ignore(null) no ignora nada.
        $id = $this->route('proyecto')?->id;

        return [
            'nombre' => ['required', 'string', 'max:120'],

            'codigo_proyecto' => [
                'required', 'string', 'max:40',
                Rule::unique('proyectos', 'codigo_proyecto')->ignore($id),
            ],

            'referencia_registro' => [
                'required', 'string', 'max:120',
                Rule::unique('proyectos', 'referencia_registro')->ignore($id),
            ],

            'responsable' => ['required', 'string', 'max:120'],

            'tipo_proyecto' => [
                'required', 'string', 'max:80',
                Rule::in(Proyecto::TIPOS),
            ],

            'estado' => [
                'required', 'string', 'max:30',
                Rule::in(Proyecto::ESTADOS),
            ],
        ];
    }

    /**
     * Mensajes en español.
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del proyecto es obligatorio.',
            'nombre.string'   => 'El nombre debe ser texto.',
            'nombre.max'      => 'El nombre no puede superar los 120 caracteres.',

            'codigo_proyecto.required' => 'El código del proyecto es obligatorio.',
            'codigo_proyecto.string'   => 'El código del proyecto debe ser texto.',
            'codigo_proyecto.max'      => 'El código del proyecto no puede superar los 40 caracteres.',
            'codigo_proyecto.unique'   => 'Ya existe un proyecto con ese código.',

            'referencia_registro.required' => 'La referencia de registro es obligatoria.',
            'referencia_registro.string'   => 'La referencia de registro debe ser texto.',
            'referencia_registro.max'      => 'La referencia de registro no puede superar los 120 caracteres.',
            'referencia_registro.unique'   => 'Ya existe un proyecto con esa referencia de registro.',

            'responsable.required' => 'El responsable es obligatorio.',
            'responsable.string'   => 'El responsable debe ser texto.',
            'responsable.max'      => 'El responsable no puede superar los 120 caracteres.',

            'tipo_proyecto.required' => 'Debes seleccionar el tipo de proyecto.',
            'tipo_proyecto.string'   => 'El tipo de proyecto debe ser texto.',
            'tipo_proyecto.max'      => 'El tipo de proyecto no puede superar los 80 caracteres.',
            'tipo_proyecto.in'       => 'El tipo de proyecto seleccionado no es válido.',

            'estado.required' => 'Debes seleccionar el estado del proyecto.',
            'estado.string'   => 'El estado debe ser texto.',
            'estado.max'      => 'El estado no puede superar los 30 caracteres.',
            'estado.in'       => 'El estado seleccionado no es válido.',
        ];
    }
}
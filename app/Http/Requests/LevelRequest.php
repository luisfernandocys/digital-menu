<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LevelRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return auth()->check(); // Igual que en tu UserRequest
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        // 1. Detectamos si estamos editando obteniendo el ID de la ruta
        // Asumiendo que tu ruta es resource: /levels/{level}
        // $this->route('level') devuelve el objeto modelo o el ID
        $level = $this->route('level'); 
        $levelId = optional($level)->id; // Obtenemos el ID seguro, o null si es crear

        return [
            'name' => [
                'required', 
                'string', 
                'max:100',
                // Aquí aplicamos tu lógica: Único en tabla levels, ignorando si es edición
                Rule::unique('levels', 'name')->ignore($levelId)->whereNull('deleted_at')
            ],
            'sequence_order' => [
                'required', 'integer', 'min:1'
            ],
            'color' => [
                'nullable', 'string', 'max:7'
            ],
            'description' => [
                'nullable', 'string', 'max:255'
            ]
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nombre del nivel',
            'sequence_order' => 'orden',
        ];
    }
}
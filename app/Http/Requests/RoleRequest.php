<?php

namespace App\Http\Requests;

use App\Role;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => [
                'required',
                'min:3',
                // Aquí agregamos la magia para el Soft Delete
                Rule::unique((new Role)->getTable())
                    ->ignore($this->route()->role->id ?? null)
                    ->whereNull('deleted_at') // <--- AGREGA ESTA LÍNEA
            ],
            'description' => [
                'nullable',
                'min:5' // Quitamos 'required' porque ya pusiste 'nullable'
            ]
        ];
    }
}

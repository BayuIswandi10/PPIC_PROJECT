<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterialRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'material_id' => [
                Rule::unique('materials')->ignore($this->route('material')),
            ],
            'nama_material'=>['required','max:100'],
            'stok'=>['required','integer', 'min:1'],
            
        ];
    }

    public function messages()
    {
        return [
            'nama_material.required' => 'Nama material wajib diisi.',
            'nama_material.max' => 'Nama material tidak boleh melebihi :max karakter.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok harus minimal 1.',
            
        ];
    }
}
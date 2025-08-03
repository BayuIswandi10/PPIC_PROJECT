<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreProdukRequest extends FormRequest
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
            'nama_produk'=>['required','max:100'],
            'quantity'=>['required','integer', 'min:1'],
            'material_ids.*' => 'required|exists:materials,material_id',
            'jumlah_satuan.*' => 'required|integer|min:1',
            'jumlah.*' => 'required',
            
        ];
    }

    public function messages()
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max' => 'Nama produk tidak boleh melebihi :max karakter.',
            'quantity.required' => 'quantity wajib diisi.',
            'quantity.integer' => 'quantity harus berupa angka.',
            'quantity.min' => 'quantity harus minimal 1.',
            'material_ids.*.required' => 'Material wajib dipilih.',
            'material_ids.*.exists' => 'Material yang dipilih tidak valid.',
            'jumlah_satuan.*.required' => 'Jumlah wajib diisi.',
            'jumlah_satuan.*.integer' => 'Jumlah  harus berupa angka.',
            'jumlah_satuan.*.min' => 'Jumlah minimal :min.',
        ];
    }

    
}
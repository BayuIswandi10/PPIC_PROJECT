<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreAktivitasRequest extends FormRequest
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
            'nama_aktivitas'=>['required','max:100'],
            'produk_ids.*' => 'required|exists:produks,produk_id',
            'material_ids.*' => 'required|exists:materials,material_id',
            'tanggal.*' => 'required',
            'jumlah_produk.*' => 'required|integer|min:1',
            'process_type.*' => 'required|in:joining,coating,machining,casting',
            
        ];
    }

    public function messages()
    {
        return [
            'nama_aktivitas.required' => 'Nama aktivitas wajib diisi.',
            'nama_Aktivitas.max' => 'Nama aktivitas tidak boleh melebihi :max karakter.',
            'produk_ids.*.required' => 'produk wajib dipilih.',
            'produk_ids.*.exists' => 'produk yang dipilih tidak valid.',
            'material_ids.*.required' => 'material wajib dipilih.',
            'material_ids.*.exists' => 'material yang dipilih tidak valid.',
            'jumlah_produk.*.required' => 'Jumlah wajib diisi.',
            'jumlah_produk.*.integer' => 'Jumlah  harus berupa angka.',
            'jumlah_produk.*.min' => 'Jumlah minimal :min.',
            'process_type.*.required' => 'Proses wajib dipilih.',
            'process_type.*.in' => 'Proses yang dipilih tidak valid.',
        ];
    } 
}
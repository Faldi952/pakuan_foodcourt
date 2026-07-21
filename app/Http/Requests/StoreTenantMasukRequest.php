<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTenantMasukRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nama_pemilik' => 'required',
            'no_whatsapp' => 'required',
            'nama_tenant' => 'required',
            'kode_tenant' => 'required',
            'tanggal_sewa' => 'required|date',

            'ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'foto_tenant' => 'nullable|image|mimes:jpg,jpeg,png',

            'nama_menu.*' => 'nullable|string',
            'jenis_menu.*' => 'nullable|string',
            'kategori_menu.*' => 'nullable|string',
            'foto_menu.*' => 'nullable|image|mimes:jpg,jpeg,png',

            'nama_barang.*' => 'nullable|string',
            'jumlah_barang.*' => 'nullable|numeric',
            'listrik.*' => 'nullable|numeric',
        ];
    }
}

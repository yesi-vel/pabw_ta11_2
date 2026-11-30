<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lokasi_sungai' => ['required', 'string', 'max:150'],
            'waktu_laporan' => ['required', 'date'],
            'kategori_pencemaran' => ['required', 'in:Limbah Industri,Sampah Rumah Tangga,Limbah Pertanian,Lainnya'],
            'deskripsi' => ['required', 'string'],
            'status_penanganan' => ['nullable', 'in:Perlu Penanganan,Segera Ditangani,Dalam Monitoring,Selesai'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}
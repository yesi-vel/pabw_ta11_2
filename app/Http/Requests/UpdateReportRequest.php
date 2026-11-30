<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lokasi_sungai' => ['sometimes', 'required', 'string', 'max:150'],
            'waktu_laporan' => ['sometimes', 'required', 'date'],
            'kategori_pencemaran' => ['sometimes', 'required', 'in:Limbah Industri,Sampah Rumah Tangga,Limbah Pertanian,Lainnya'],
            'deskripsi' => ['sometimes', 'required', 'string'],
            'status_penanganan' => ['sometimes', 'required', 'in:Perlu Penanganan,Segera Ditangani,Dalam Monitoring,Selesai'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}
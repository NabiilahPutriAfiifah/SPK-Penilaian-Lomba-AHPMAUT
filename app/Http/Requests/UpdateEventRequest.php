<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'nama_event' => 'required|string|max:255',
            'deskripsi_event' => 'required|string',
            'tanggal_mulai_event' => 'required|date',
            'tanggal_selesai_event' => 'required|date|after_or_equal:tanggal_mulai',
            'logo_event' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'buku_panduan' => 'nullable|mimes:pdf|max:5120',
            'file_lainnya.*' => 'nullable|mimes:pdf,doc,docx|max:5120',
        ];
    }
}
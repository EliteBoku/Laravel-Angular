<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'titulo' => 'required|string|min:5|max:120',
            'descripcion' => 'required|string|min:10',
            'prioridad' => 'sometimes|in:baja,media,alta',
        ];
    }
}
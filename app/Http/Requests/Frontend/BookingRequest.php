<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
public function rules(): array
    {
        return [
            'car_id' => 'required|exists:cars,id',
            'nama_lengkap' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string|max:500',
            'nomer_wa' => 'required|string|max:20',
            'no_ktp' => 'required|string|max:20',
            'jaminan' => 'required|in:KTP,SIM A,SIM C,KK',
            'pbb_asli' => 'required|boolean'
        ];
    }
}

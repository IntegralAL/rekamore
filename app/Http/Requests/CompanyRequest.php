<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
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
            'name' => 'required|min:1|max:255',
            'email' => 'required|email|min:5',
            'logo' => [
                'mimes:jpeg,jpg,png,ico',
                'max:10000'
            ],
            'image' => [
                'mimes:jpeg,jpg,png',
                'max:10000'
            ],
            'time_mess' => 'required|numeric|min:0|max:365',
            'time_resume' => 'required|numeric|min:0|max:365',
        ];
    }

    public function messages() {
        return [
            'required' => 'Поле :attribute обязательно для ввода',
            'numeric' => 'Поле :attribute должно быть целым числом',
            'min' => [
                'string' => 'Поле «:attribute» должно быть не меньше :min символов',
                'file' => 'Файл «:attribute» должен быть не меньше :min Кбайт',
                'numeric' => 'Поле «:attribute» должно быть не меньше :min',
            ],
            'max' => [
                'string' => 'Поле «:attribute» должно быть не больше :max символов',
                'file' => 'Файл «:attribute» должен быть не больше :max Кбайт',
                'numeric' => 'Поле «:attribute» должно быть не больше :max',
            ],
            'email' => 'Это поле должно быть формата email',
        ];
    }
}

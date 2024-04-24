<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FlotRequest extends FormRequest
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
            'name' => 'required|min:3|max:255',
            'text' => 'required|min:5',
            //'image' => [
            //    'mimes:jpeg,jpg,png',
            //    'max:20000'
            //],
            'region' => 'required|min:3|max:255',
            'power' => 'required|min:3|max:255'
        ];
    }

    public function messages() {
        return [
            'required' => 'Поле :attribute обязательно для ввода',
            'min' => [
                'string' => 'Поле «:attribute» должно быть не меньше :min символов',
                'file' => 'Файл «:attribute» должен быть не меньше :min Кбайт'
            ],
            'max' => [
                'string' => 'Поле «:attribute» должно быть не больше :max символов',
                'file' => 'Файл «:attribute» должен быть не больше :max Кбайт'
            ],
            'email' => 'Введите корректный емайл'

        ];
    }
}

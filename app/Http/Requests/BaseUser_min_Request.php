<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BaseUser_min_Request extends FormRequest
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
            //'name' => 'required|min:3|max:255',
            'surname' => 'required|min:3|max:255',
            'name_man' => 'required|min:3|max:255',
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
            'email' => 'Введите корректный емайл',
            'unique' => 'Емайл должен быть уникальным',

        ];
    }
}

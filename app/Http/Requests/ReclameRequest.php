<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReclameRequest extends FormRequest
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
            'title' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'image' => [
                'mimes:jpeg,jpg,png',
                'max:15000',
            ],
            'position' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function messages() {
        return [
            'required' => 'Поле :attribute обязательно для ввода',
            'unique' => 'Поле :attribute должно быть уникальным',
            'mimes' => 'Допускаются файлы только с расширением jpeg,jpg,png',
            'numeric' => 'Поле :attribute должно быть числом',
            'min' => [
                'string' => 'Поле «:attribute» должно быть не меньше :min символов',
                'integer' => 'Поле «:attribute» должно быть :min или больше',
                'file' => 'Файл «:attribute» должен быть не меньше :min Кбайт'
            ],

            'max' => [
                'string' => 'Поле «:attribute» должно быть не больше :max символов',
                'integer' => 'Поле «:attribute» должно быть :max или меньше',
                'file' => 'Файл «:attribute» должен быть не больше :max Кбайт'
            ],

        ];
    }
}

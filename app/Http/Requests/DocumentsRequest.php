<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentsRequest extends FormRequest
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
            'job_title' => ['required', 'string', 'max:255'],
            'teplohod' => ['required', 'string', 'max:255'],
            'name_company' => ['required', 'string', 'max:255'],
            'GWT' => ['required', 'string', 'max:255'],
            'GRT' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages() {
        return [
            'job_title.required' => 'Укажите обязательное поле "Должность"',
            'teplohod.required' => 'Укажите обязательное поле "Название т/х"',
            'name_company.required' => 'Укажите обязательное поле "Название компании"',
            'GWT.required' => 'Укажите обязательное поле "Тип судна"',
            'GRT.required' => 'Укажите обязательное поле "Водоизмещение"',

            //'required' => 'Укажите обязательное поле «:attribute»',
            'min' => [
                'string' => 'Поле «:attribute» должно быть не меньше :min символов',
                'integer' => 'Поле «:attribute» должно быть :min или больше',
                'file' => 'Файл «:attribute» должен быть не меньше :min Кбайт'
            ],
            'max' => [
                'string' => 'Поле «:attribute» должно быть не больше :max символов',
                'integer' => 'Поле «:attribute» должно быть :max или меньше',
                'file' => 'Файл «:attribute» должен быть не больше :max Кбайт'
            ]];
    }
}

<?php

namespace App\Enums;

use App\Enums\EnumTraits\EnumToArray;

enum DbExportColumns: string
{
    use EnumToArray;

    case job_titles__name = 'Должность';
    case users__surname = 'Фамилия';
    case users__name_man = 'Имя';
    case users__surname2 = 'Отчетство';
    case users__email = 'Почта';
    case users__telephone = 'Телефон';
}

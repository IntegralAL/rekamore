<?php

namespace App\Enums;

use App\Enums\EnumTraits\EnumToArray;

enum DbExportColumns: string
{
    use EnumToArray;

    //case job_titles__code = 'Коды должностей';
    case users__id = 'Код пользователя';
    case users__name_man = 'Имя';
    case users__surname = 'Фамилия';
    case users__surname2 = 'Отчество';
    case users__jobs = 'Должности';
    case users__email = 'Email';
    case users__telephone = 'Телефон';

}

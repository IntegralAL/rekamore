<?php

namespace App\Enums;

use App\Enums\EnumTraits\EnumToArray;

enum MainPageCounters: string
{
    use EnumToArray;

    case ResumeMain = 'first_main';
    case VacanciesMain = 'second_main';
    case CompaniesMain = 'third_main';
}

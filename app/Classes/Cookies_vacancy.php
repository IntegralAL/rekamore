<?php


namespace App\Classes;


use DateTime;

class Cookies_vacancy
{
    public static function selected_vacancy($item) {
        if (empty($_COOKIE['favorite_vacancy']))
            return "";
        else {
            $Str = json_decode($_COOKIE['favorite_vacancy'], true);
            //$Arr =  explode(",", $Str);
            if (in_array($item, $Str))
                return " active ";
            else
                return "";
        }
    }

    // Вывод избранных вакансий
    public static function count_vacancy_fav() {
        if (empty($_COOKIE['favorite_vacancy']))
            return 0;
        else {

            $Arr = json_decode($_COOKIE['favorite_vacancy'], true);


            return count($Arr);
        }
    }

    // Удаление избранных вакансий
    public static function clear_vacancy() {
        if (!empty($_COOKIE['favorite_vacancy']))
            unset($_COOKIE['favorite_vacancy']);
    }

}

<?php


namespace App\Classes;


use DateTime;

class RusDate
{   // Русские даты
    public static function russian_date($date = null){
        $date=explode(".", date("d.m.Y"));
        $m = "";

        switch ($date[1]){
            case 1: $m = 'января'; break;
            case 2: $m = 'февраля'; break;
            case 3: $m = 'марта'; break;
            case 4: $m = 'апреля'; break;
            case 5: $m = 'мая'; break;
            case 6: $m = 'июня'; break;
            case 7: $m = 'июля'; break;
            case 8: $m = 'августа'; break;
            case 9: $m = 'сентября'; break;
            case 10: $m = 'октября'; break;
            case 11: $m = 'ноября'; break;
            case 12: $m = 'декабря'; break;
        }
        return $date[0].' '.$m.' '.$date[2];
    }
    // Русские названия
    public static function russian_month($month) {
        switch ($month){
            case 1: $m = 'января'; break;
            case 2: $m = 'февраля'; break;
            case 3: $m = 'марта'; break;
            case 4: $m = 'апреля'; break;
            case 5: $m = 'мая'; break;
            case 6: $m = 'июня'; break;
            case 7: $m = 'июля'; break;
            case 8: $m = 'августа'; break;
            case 9: $m = 'сентября'; break;
            case 10: $m = 'октября'; break;
            case 11: $m = 'ноября'; break;
            case 12: $m = 'декабря'; break;
        }
        return $m;
    }
    // Избранные работники
    public static function selected_item($item) {
        if (empty($_COOKIE['favorite_worker']))
            return "";
        else {
            $Str = json_decode($_COOKIE['favorite_worker'], true);
            //$Arr =  explode(",", $Str);
            if (in_array($item, $Str))
                return " active ";
            else
                return "";
        }
    }
    // Избранные вакансии
    public static function selected_vacancy($item) {
        if (empty($_COOKIE['favorit_vacancy']))
            return "";
        else {
            $Str = json_decode($_COOKIE['favorit_vacancy'], true);
            //$Arr =  explode(",", $Str);
            if (in_array($item, $Str))
                return " active ";
            else
                return "";
        }
    }

    // Вывод избранных работников
    public static function count_item_fav() {
        if (empty($_COOKIE['favorite_worker']))
            return 0;
        else {

            $Arr = json_decode($_COOKIE['favorite_worker'], true);

            return count($Arr);
        }
    }

    // Удаление избранных работников
    public static function clear_items() {
        if (!empty($_COOKIE['favorite_worker']))
            unset($_COOKIE['favorite_worker']);
    }

    public static function interval_month($date) {
        $now = new DateTime();
        $date = new DateTime($date); //::createFromFormat("Y-m-d H:i", $date);
        $interval = $now->diff($date);
        $y = $interval->y;
        $d = $interval->d;
        $h = $interval->h;
        $i = $interval->i;

        if ($d > 30)
            return true;
        else
            return false;
    }

    public static function interval_day($date) {
        $now = new DateTime();
        $date = new DateTime($date); //::createFromFormat("Y-m-d H:i", $date);
        $interval = $now->diff($date);
        $y = $interval->y;
        $d = $interval->d;
        $h = $interval->h;
        $i = $interval->i;

        if (($h > 24) || ($d > 0) || ($y > 0))
            return true;
        else
            return false;
    }

    public static function ip_addr_client() {
        $client  = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote  = @$_SERVER['REMOTE_ADDR'];

        if(filter_var($client, FILTER_VALIDATE_IP)) $ip = $client;
        elseif(filter_var($forward, FILTER_VALIDATE_IP)) $ip = $forward;
        else $ip = $remote;

        return $ip;
    }

    // Вывод избранных вакансий
    public static function count_vacancy_fav() {
        if (empty($_COOKIE['favorit_vacancy']))
            return 0;
        else {

            $Arr = json_decode($_COOKIE['favorit_vacancy'], true);


            return count($Arr);
        }
    }

    // Удаление избранных вакансий
    public static function clear_vacancy() {
        if (!empty($_COOKIE['favorit_vacancy']))
            unset($_COOKIE['favorit_vacancy']);
    }

}

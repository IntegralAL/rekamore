<!DOCTYPE html>
<html lang="ru">

@php
    $worker = $Query[0];
@endphp

<head>
    <meta charset="utf-8">
    <title>Резюме соискателя</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#377D87">
    <style>
        body {
            font-family:'DejaVu Sans',sans-serif;
            background:#fff;
            font-size:1.6rem;
            font-weight:400;
            color:#363A3F;
        }

        .main {
            padding: 30px 0;
        }

        .thing {
            color: #3a3b3c;
            /* background-color: #f2f5fc; */
        }

        .thing__profile {

        }

        .thing__profile-photo {
            width: 200px;
            border-radius: 8px;
            float: left;
            margin-right: 20px;
        }

        .thing__profile-body {

        }

        .thing__title {
            width: 100%;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.1;
            margin: 0;
        }

        .thing__text {
            font-size: 14px;
            line-height: 1.4;
            margin: 15px 0 0 0;
        }

        .main__spoiler {
            margin: 0px 0px 32px 0px;
        }

        .main__spoiler-body {

        }

        .main__table {
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 14px;
            width: 100%;
            background: #ffffff;
        }

        .main__table thead {
            color: #ffffff;
            font-size: 16px;
            background-color: #377d87;
        }

        .main__table th {
            padding: 8px 16px;
        }

        .main__table td {
            width: 40%;
            padding: 8px 16px;
            border: 1px solid #cecece;
        }

        .main__table td b {
            font-weight: 700;
        }

        .main__table b {
            display: block;
        }

        .main__table a {
            color: #377d87;
            text-decoration: underline;
        }

        .main__table td + td {
            width: 60%;
        }

        .main__table_three td {
            width: 25% !important;
        }

        .main__table_three td:last-child {
            width: 50% !important;
        }

        .main h2 {
            margin: 0;
            font-weight: 700;
            font-size: 30px;
        }

        .main p {
            margin: 0;
            font-size: 14px;
            line-height: 1.4;
            margin: 15px 0 0 0;
        }

        .main__resume-profile-info {
            margin: 30px 0px 0px 0px;
        }

        .main__resume-profile-info-title {
            margin-bottom: 20px !important;
            color: #3a3b3c;
        }

        .main__resume-profile-info-body-item {
            margin: 0px 0px 20px 0px;
        }

        .main__resume-profile-info-body-subtitle {
            color: #4d88d9;
            margin: 0px 0px 10px 0px;
            font-weight: 700;
            font-size: 22px;
        }

        .main__resume-profile-info-body-inner {
            margin: 0;
            padding: 0;
            font-size: 12px;
        }

        .main__resume-profile-info-body-inner li {
            list-style-type: none;
            margin: 0px 0px 20px 0px;
        }

        .main__resume-profile-info-body-inner b {
            display: block;
            margin: 0px 0px 6px 0px;
            color: #377d87;
            font-size: 14px;
        }

        .main__resume-profile-info-body-inner span {
            display: block;
        }

        .main__resume-profile-info-body-inner a {
            display: block;
            text-decoration: none;
            color: inherit;
        }

    </style>
</head>

<body id="body" class="pdf">
<section class="thing thing_pdf">
    <div class="container">
        <div class="thing__profile">
            @if (!empty($Query[0]['photo']))
                <img src="{{ asset(Storage::url($Query[0]['photo'])) }}" alt="" class="thing__profile-photo">
            @else
                <img src="{{ asset('images/default_man.jpg') }}" alt="" class="thing__profile-photo">
            @endif
            <div class="thing__profile-body">
                <h1 class="thing__title">{{ $Query[0]['users']['surname']." ".$Query[0]['users']['name_man']." ".$Query[0]['users']['surname2'] }}</h1>
                <div style="clear:both;"></div>
                <p class="thing__text">{{ $Query[0]['text'] }}</p>
            </div>
        </div>
        @if (!empty($Query[0]['users']['file']))
            <a href="{{ asset(Storage::url($Query[0]['users']['file'])) }}">Анкета-файл</a>
        @endif
    </div>
</section>
<main class="main">
    <div class="container">
        <div class="main__resume-profile">
            <div class="main__content">
                <div class="main__spoiler">
                    <div class="main__spoiler-body">
                        <table class="main__table">
                            <thead>
                            <tr>
                                <th colspan="2">Основная информация</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><b>Статус:</b></td>
                                <td>{{ $status_work[$worker->status_work] }}</td>
                            </tr>
                            <tr>
                                <td><b>ФИО:</b></td>
                                <td>{{ $worker->users->surname." ".$worker->users->name_man." ".$worker->users->surname2 }}</td>
                            </tr>
                            <tr>
                                <td><b>Возраст:</b></td>
                                <td>{{ $worker->old_year ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Желаемые вакансии:</b></td>
                                <td>
                                    @if ($Query[0]->job_titles->count())
                                    @foreach ($Query[0]->job_titles as $it)
                                    @if ($it->is_remove == 0)
                                    {{ $it->name }} /
                                    @endif
                                    @endforeach
                                    @else
                                    -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><b>Пожелания по З/П:</b></td>
                                <td>{{ $worker->salary_expectations ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Опыт работы:</b></td>
                                <td>{{ $worker->experience ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Уровень английского:</b></td>
                                <td>{{ $worker->english_level ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Дата готовности к посадке:</b></td>
                                <td>{{ $worker->ready_boart_date ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Предпочтение по типу судна:</b></td>
                                <td>{{ $worker->boart_type_preference ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Наличие визы:</b></td>
                                <td>{{ $worker->visa_available ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Наличие танкерных документов:</b></td>
                                <td>{{ $worker->tanker_documents_available ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Наличие подтверждения для работы на ВВП:</b></td>
                                <td>{{ $worker->confirmation_work_for_vvp ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Наличие военного билета / приписного свидетельства:</b></td>
                                <td>{{ $worker->military_id_available ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Город проживания:</b></td>
                                <td>{{ $worker->city ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Телефон:</b></td>
                                <td>{{ $worker->telephone ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>E-mail:</b></td>
                                <td>{{ $worker->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Контакты родственников:</b></td>
                                <td>{{ $worker->telephone2 ?? '-' }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="main__spoiler">
                    <div class="main__spoiler-body">
                        <table class="main__table">
                            <thead>
                                <tr>
                                    <th colspan="2">Сертификаты / документы</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><b>Название сертификата:</b></td>
                                    <td><b>Действителен до:</b></td>
                                </tr>
                                @if (isset($Query[0]->sertificate) && $Query[0]->sertificate->count())
                                    @foreach($Query[0]->sertificate as $it)
                                        <tr>
                                            <td>{{ $it->name }}</td>
                                            <td>{{ date('d.m.Y', strtotime($it->end_begin)) }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td> - </td>
                                        <td> - </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="main__spoiler">
                    <div class="main__spoiler-body">
                        <table class="main__table">
                            <thead>
                            <tr>
                                <th colspan="2">Дополнительные документы</th>
                            </tr>
                            </thead>
                            <tbody>
                                @if ($infoblocks->count())
                                    @foreach ($infoblocks as $info)
                                        @php $finder = false; @endphp
                                        @if (isset($Query[0]->infobloks))
                                            @if ($Query[0]->infobloks->count())

                                                @foreach($Query[0]->infobloks as $it)
                                                    @if ($info->id == $it->id)
                                                    <tr>
                                                        <td><b>{{ $it->name }}</b></td>
                                                        <td>
                                                            @if ($it->model_dop_info[0]->status == 0) Не указано
                                                            @elseif($it->model_dop_info[0]->status==1) В наличии
                                                            @else Отсутствует
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @php $finder = true; @endphp
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endif
                                        @if (!$finder)
                                        <tr>
                                            <td><b>{{ $info->name }}</b></td>
                                            <td>
                                                Не указано
                                            </td>
                                        </tr>
                                        @endif
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="main__spoiler">
                    <div class="main__spoiler-body">
                        <table class="main__table main__table_three">
                            <thead>
                            <tr>
                                <th colspan="9">Опыт работы</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><b>Должность:</b></td>
                                    <td><b>Название т/х:</b></td>
                                    <td><b>Тип судна:</b></td>
                                    <td><b>Марка ГД:</b></td>
                                    <td><b>Мощность ГД (кВТ):</b></td>
                                    <td><b>Водоизмещение (DWT):</b></td>
                                    <td><b>Название компании:</b></td>
                                    <td><b>Начало контракта:</b></td>
                                    <td><b>Окончание контракта:</b></td>
                                </tr>
                                @if (count($Query[0]->place_worker) > 0)
                                    @foreach($Query[0]->place_worker as $it)
                                    <tr>
                                        <td>{{ $it->job_title }}</td>
                                        <td>{{ $it->teplohod }}</td>
                                        <td>{{ $it->GWT }}</td>
                                        <td>{{ $it->Marka_GD }}</td>
                                        <td>{{ $it->KBT }}</td>
                                        <td>{{ $it->GRT }}</td>
                                        <td>{{ $it->name_company }}</td>
                                        <td>{{ date('d.m.Y', strtotime($it->begin_work)) }}</td>
                                        <td>{{ date('d.m.Y', strtotime($it->end_work)) }}</td>
                                    </tr>
                                    @endforeach
                                @else
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="main__spoiler">
                    <div class="main__spoiler-body">
                        <table class="main__table main__table_three">
                            <thead>
                            <tr>
                                <th colspan="4">Данные о прошлых компаниях</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><b>Название компании:</b></td>
                                <td><b>ФИО сотрудника:</b></td>
                                <td><b>Должность сотрудника:</b></td>
                                <td><b>Телефон сотрудника:</b></td>
                            </tr>
                            @if ((isset($worker->prev_company)) && ($worker->prev_company->count()))
                            @foreach ($worker->prev_company as $prev_company)
                            <tr>
                                <td>{{ $prev_company->name_company }}</td>
                                <td>{{ $prev_company->direct }}</td>
                                <td>{{ $prev_company->telephone }}</td>
                                <td>{{ $prev_company->telephone2 }}</td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>

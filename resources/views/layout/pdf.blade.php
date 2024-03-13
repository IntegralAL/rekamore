<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <title>Резюме соискателя</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#377D87">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
            <img src="{{ asset('images/face.jpg') }}" alt="" class="thing__profile-photo">
            <div class="thing__profile-body">
                <h1 class="thing__title">Назаров Платон Фёдорович</h1>
                <div style="clear:both;"></div>
                <p class="thing__text">Сложно сказать, почему ключевые особенности структуры проекта рассмотрены
                    исключительно в разрезе маркетинговых и финансовых предпосылок.</p>
                <p class="thing__text">Сложно сказать, почему ключевые особенности структуры проекта рассмотрены
                исключительно в разрезе маркетинговых и финансовых предпосылок.</p>
            </div>
        </div>
    </div>
</section>
<main class="main">
    <div class="container">
        <div class="main__resume-profile">
            <div class="main__content">
                <div class="main__spoiler">
                    <!-- <button type="button" class="main__spoiler-toper js-toggle active">Основная
                        информация</button> -->
                    <div class="main__spoiler-body">
                        <table class="main__table">
                            <thead>
                                <tr>
                                    <th colspan="2">Основная информация</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Имя:</td>
                                <td><b>Оксана</b></td>
                            </tr>
                            <tr>
                                <td>Должность:</td>
                                <td><b>Повар</b></td>
                            </tr>
                            <tr>
                                <td>Телефон:</td>
                                <td><b><a href="#">+7 (000) 123 45 67</a></b></td>
                            </tr>
                            <tr>
                                <td>E-mail:</td>
                                <td><b><a href="#">info@rekamore.su</a></b></td>
                            </tr>
                            <tr>
                                <td>Возраст:</td>
                                <td><b>30</b></td>
                            </tr>
                            <tr>
                                <td>Статус:</td>
                                <td><b>Ищу работу</b></td>
                            </tr>
                            <tr>
                                <td>Город проживания:</td>
                                <td><b>Петропавловск-камчатский</b></td>
                            </tr>
                            <tr>
                                <td>Уровень английского:</td>
                                <td><b>Не указано</b></td>
                            </tr>
                            <tr>
                                <td>Опыт работы:</td>
                                <td><b>1 год</b></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="main__spoiler">
                    <!-- <button type="button" class="main__spoiler-toper js-toggle">Сертификаты / документы</button> -->
                    <div class="main__spoiler-body">
                        <table class="main__table">
                            <thead>
                                <tr>
                                    <th colspan="2">Сертификаты / документы</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Среднее специальное образование</td>
                                <td><a href="#">Ссылка на диплом</a></td>
                            </tr>
                            <tr>
                                <td>Курсы повышения квалификации</td>
                                <td><a href="#">Ссылка на диплом</a></td>
                            </tr>
                            <tr>
                                <td>Прохождение переподготовки</td>
                                <td><a href="#">Ссылка на сертификат</a></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="main__spoiler">
                    <!-- <button type="button" class="main__spoiler-toper js-toggle">Опыт работы</button> -->
                    <div class="main__spoiler-body">
                        <table class="main__table main__table_three">
                            <thead>
                                <tr>
                                    <th colspan="3">Опыт работы</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Июнь 2019 — по настоящее время
                                    <br>4 года 10 месяцев</td>
                                <td><b>ООО "Невский мазут"</b>
                                    Санкт-Петербург</td>
                                <td><b>Вахтенный механик (танкер)</b>
                                    Переведён на т/х " SULA " в должности Вахтенный механик. Полный комплект морских документов для работы на нефтеналивных судах ( диплом без ограничений ).</td>
                            </tr>
                            <tr>
                                <td>Октябрь 2014 — по настоящее время
                                    <br>9 лет 6 месяцев</td>
                                <td><b>ООО "Невский мазут"</b>
                                    Санкт-Петербург</td>
                                <td><b>Сменный механик (танкер)</b>
                                    Ремонт и эксплуатация судовых энергетических установок . Работа с документами, топливными отчётами. Управление персоналом.</td>
                            </tr>
                            <tr>
                                <td>Январь 2012 — октябрь 2014
                                    <br>2 года 10 месяцев</td>
                                <td><b>ООО "Портовый флот"</b>
                                    Санкт-Петербург</td>
                                <td><b>Моторист-матрос-котельный машинист.</b>
                                    Эксплуатация, ремонт судовых механизмов, несение вахты.</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="main__resume-profile-about">
                <h2 class="main__resume-profile-about-title">О себе</h2>
                <p class="main__resume-profile-about-text">Привет! Меня зовут Саша, мне 41 год, женат, имею 3
                    детей.Большой опыт на Азимутальных буксирах(ВРК). Большой опыт портовых работ:
                    швартовки/отшвартовки, доставка/снятие лоцманов, доставка снабжения. Буксировка барж,
                    плавкранов.Есть опыт морской буксировки.Знание ПК, офисных програм и т.д.Коммуникабелен,
                    вредных привычек не имею, легко обучаем.</p>
                <p class="main__resume-profile-about-text">Привет! Меня зовут Саша, мне 41 год, женат, имею 3
                    детей.Большой опыт на Азимутальных буксирах(ВРК). Большой опыт портовых работ:
                    швартовки/отшвартовки, доставка/снятие лоцманов, доставка снабжения. Буксировка барж,
                    плавкранов.Есть опыт морской буксировки.Знание ПК, офисных програм и т.д.Коммуникабелен,
                    вредных привычек не имею, легко обучаем.</p>
                <!-- <div class="button main__resume-profile-about-button">Написать сообщение</div> -->
            </div>
            <div class="main__resume-profile-info">
                <h2 class="main__resume-profile-info-title">Данные о прошлых компаниях</h2>
                <div class="main__resume-profile-info-body">
                    <div class="main__resume-profile-info-body-item">
                        <h3 class="main__resume-profile-info-body-subtitle">Судоходное агентство “Транс-Флот”</h3>
                        <ul class="main__resume-profile-info-body-inner">
                            <li>
                                <b>Руководитель</b>
                                <span>Егоров Тимур Николаевич</span>
                            </li>
                            <li>
                                <b>Телефон того, кто может дать рекомендацию</b>
                                <span>
                                        <a href="#">+7 (000) 123 45 67</a>
                                        <a href="#">+7 (000) 123 45 67</a>
                                    </span>
                            </li>
                        </ul>
                    </div>
                    <div class="main__resume-profile-info-body-item">
                        <h3 class="main__resume-profile-info-body-subtitle">Аквамарин Шип Менеджмент</h3>
                        <ul class="main__resume-profile-info-body-inner">
                            <li>
                                <b>Руководитель</b>
                                <span>Федотов Артём Никитич</span>
                            </li>
                            <li>
                                <b>Телефон того, кто может дать рекомендацию</b>
                                <span>
                                        <a href="#">+7 (000) 123 45 67</a>
                                        <a href="#">+7 (000) 123 45 67</a>
                                    </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</body>

</html>

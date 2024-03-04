@extends('layout.frontend', ['title' => 'FAQ Вопросы и ответы - РекаМоре'])

@section('scripts')
    <script>
        console.log('Test system');
        $(document).on('change', '#sort_ajax', function() {
            var this_ = $(this);
            var val_ = this_.val();
            console.log('sort items '+val_);

            $.ajax({
                type: "GET",
                url: "{{ route('shipping_companies') }}",
                data: "sort="+val_+"&block=1",
                success: function (data) {
                    console.log('Выбор сортировки');
                    console.log(data);
                    $('#block_1').html(data);
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                error: function (data) {
                    data = JSON.stringify(data);
                    console.log('Error: ' + data);
                }
            });

            $.ajax({
                type: "GET",
                url: "{{ route('shipping_companies') }}",
                data: "sort="+val_+"&block=2",
                success: function (data) {
                    console.log('Выбор сортировки2');
                    console.log(data);
                    history.pushState({}, '', "{{ route('shipping_companies') }}?sort="+val_+"@if (isset($_GET['page']))&page={{ $_GET['page'] }}@endif");
                    $('#block_2').html(data);
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                error: function (data) {
                    data = JSON.stringify(data);
                    console.log('Error: ' + data);
                }
            });
        });
    </script>
@endsection

@section('content')
    <section class="cabinet">
        <div class="container">
            <ul class="breadcrumbs cabinet__breadcrumbs">
                <li><a href="{{ route('index') }}">Главная</a></li>
                <li><b>Личный кабинет</b></li>
            </ul>
            <div class="cabinet__wrapper">
                <div class="cabinet__side">
                    <div class="cabinet__side-toper">
                        @include('employers.emblema')
                    </div>

                    @include('employers.menu', ['item' => 10])

                </div>


                <div class="cabinet__body">
                    <div class="cabinet__body-item">
                        <h2 class="title cabinet__title">FAQ - Инструкция по размещению вакансии</h2>
                    </div>
                    <div class="cabinet__body-item">
                        <div class="cabinet__tabs">
                            <button type="button" class="button button_light active" data-tab="1">Работодателю</button>
                            <button type="button" class="button button_light" data-tab="2">Работнику</button>
                        </div>
                        <div class="cabinet__bodies showed" data-body="1">
                            <div class="faqs">
                                <!--<button type="button" class="faqs__button js-toggle js-parent-toggle button button_light button_more">
                                    <span>Показать ещё</span>
                                    <span>Свернуть</span>
                                </button>-->
                                <div class="faqs__body">
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle active">
                                            <span>Инструкция 1 для работодателя</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="{{ asset('images/sprite.svg#arrow') }}"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Инструкция 2 для работодателя</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 3</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 4</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 5</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 6</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 7</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 8</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 9</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 10</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="cabinet__bodies" data-body="2">
                            <div class="faqs">
                                <!--<button type="button" class="faqs__button js-toggle js-parent-toggle button button_light button_more">
                                    <span>Показать ещё</span>
                                    <span>Свернуть</span>
                                </button>-->
                                <div class="faqs__body">
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle active">
                                            <span>Инструкция для соискателя 1</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 2</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 2</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 2</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 2</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 2</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 2</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 2</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 2</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                    <div class="faqs__item">
                                        <button type="button" class="faqs__item-button js-toggle">
                                            <span>Вопрос 2</span>
                                            <i>
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#arrow"></use>
                                                </svg>
                                            </i>
                                        </button>
                                        <div class="faqs__item-body">
                                            <p>Ясность нашей позиции очевидна: выбранный нами инновационный путь обеспечивает актуальность дальнейших направлений развития.</p>
                                            <p>Высокий уровень вовлечения представителей целевой аудитории является четким доказательством простого факта: базовый вектор развития создаёт необходимость включения в производственный план целого ряда внеочередных мероприятий с учётом комплекса позиций, занимаемых участниками в отношении поставленных задач.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    </div>
    <div>
@endsection


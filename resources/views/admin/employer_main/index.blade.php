@extends('layout.admin', ['title' => 'Админка - Работодатели на главной'])

@section('script')
    <script>
        $(document).ready(function() {
            $(document).on('change', '.check_js', function () {
                var this_ = $(this);
                var id = this_.attr('id');
                var field = this_.attr('data-field');
                var value = this_.val();
                var ajax_block = $('#ajax_block');
                var str ="id=" + id + "&"+ field + "=" + value;
                console.log(str);
                $.ajax({
                    type: "GET",
                    url: "{{ url()->full()}}",
                    data: str,
                    success: function (data) {
                        console.log('Обновление таблицы пользователей ');
                        //data = JSON.parse(data);
                        //console.log(data);
                        ajax_block.html(data);
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    error: function (data) {
                        console.log('Error: ' + data);
                    }
                });
            });

        });
    </script>
@endsection

@section('search')
    <!--<div class="absolute inset-y-0 flex items-center pl-2">
        <svg
            class="w-4 h-4"
            aria-hidden="true"
            fill="currentColor"
            viewBox="0 0 20 20"
        >
            <path
                fill-rule="evenodd"
                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                clip-rule="evenodd"
            ></path>
        </svg>
    </div>
    <form action="" method="POST">
        <div style="float:left;"><input
                class="w-full pl-8 pr-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:focus:shadow-outline-gray dark:focus:placeholder-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input"
                style="width: 400px"
                type="text"
                placeholder="Искать..."
                aria-label="Search"
            /></div>
        <div style="float: left">
            <button type="submit" class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple">Искать</button>
        </div>
    </form>-->
@endsection

@section('content')
    <style>
        .col {
            width: 250px; /* Ширина блока */
            word-wrap: break-word; /* Перенос слов */
            word-break: break-all;
        }
    </style>
    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">Название пункта</th>
                    <th class="px-4 py-3">Название компании</th>
                    <th class="px-4 py-3">Сортировка</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                <? foreach($employers as $emp) {?>
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            {{$emp->id}}
                        </td>
                        <td class="px-4 py-3">
                            {{$emp->name}}
                        </td>
                        <td class="px-4 py-3">
                            <select name="employer_id{{$emp->employer_id}}" id="{{$emp->id}}" data-field="employer_id" class="form-control check_js">
                                <option value="0"
                                        @if($emp->employer_id == 0)
                                            selected
                                        @endif
                                         >Не указано</option>
                                @isset($list_employers)
                                @foreach($list_employers as $lemp)
                                    <option value="{{ $lemp->id }}"
                                        @if($lemp->id == $emp->employer_id)
                                            selected
                                        @endif
                                    >{{ $lemp->name_company }} ({{ $lemp->id }})</option>
                                @endforeach
                                @endisset
                            </select>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <select name="sort{{$emp->employer_id}}" id="{{$emp->id}}" data-field="sort" class="form-control check_js">
                                <option value="100" @if($emp->sort == '100') selected @endif>100</option>
                                <option value="110" @if($emp->sort == '110') selected @endif>110</option>
                                <option value="120" @if($emp->sort == '120') selected @endif>120</option>
                                <option value="130" @if($emp->sort == '130') selected @endif>130</option>
                                <option value="140" @if($emp->sort == '140') selected @endif>140</option>
                                <option value="150" @if($emp->sort == '150') selected @endif>150</option>
                                <option value="160" @if($emp->sort == '160') selected @endif>160</option>
                                <option value="170" @if($emp->sort == '170') selected @endif>170</option>
                                <option value="180" @if($emp->sort == '180') selected @endif>180</option>
                                <option value="190" @if($emp->sort == '190') selected @endif>190</option>
                                <option value="200" @if($emp->sort == '200') selected @endif>200</option>
                            </select>
                        </td>
                    </tr>
                <? } ?>
                </tbody>
            </table>
        </div>

        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
            <?=$employers->appends($_GET)->links('admin.pagginate'); ?>
        </div>
    </div>
@endsection

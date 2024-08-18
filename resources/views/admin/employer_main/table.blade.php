<div class="w-full overflow-x-auto">
    <table class="w-full whitespace-no-wrap">
        <thead>
        <tr
            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
        >
            <th class="px-4 py-3">Название компании</th>
            <th class="px-4 py-3">Сортировка</th>
            <th class="px-4 py-3"></th>
        </tr>
        </thead>
        <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
        @foreach($employers as $emp)
            <tr class="text-gray-700 dark:text-gray-400" data-id="{{$emp->id}}">
                <td class="px-4 py-3">
                    <select name="employer_id{{$emp->employer_id}}" data-field="employer_id" class="form-control check_js">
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
                    <select name="sort{{$emp->employer_id}}" data-field="sort" class="form-control check_js">
                        @for($i = 0; $i <= 30; $i++)
                            @php
                            $value = $i * 10 + 100;
                            @endphp

                            <option value="{{ $value }}" @if($emp->sort == $value) selected @endif>{{ $value }}</option>
                        @endfor
                    </select>
                </td>
                <td class="px-4 py-3" style="width:150px;" >
                    <button class="employers-main-remove-button flex px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-red-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        Удалить
                    </button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

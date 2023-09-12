<div class="w-full overflow-x-auto">
    <table class="w-full whitespace-no-wrap">
        <thead>
        <tr
            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
        >
            <th class="px-4 py-3">№</th>
            <th class="px-4 py-3">Название пункта</th>
            <th class="px-4 py-3">Должность</th>
            <th class="px-4 py-3">Сортировка</th>
        </tr>
        </thead>
        <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
        <? foreach($jobs as $job) {?>
        <tr class="text-gray-700 dark:text-gray-400">
            <td class="px-4 py-3">
                {{$job->id}}
            </td>
            <td class="px-4 py-3">
                {{$job->name}}
            </td>
            <td class="px-4 py-3">
                <select name="job_title_id{{$job->id}}" id="{{$job->id}}" data-field="job_title_id" class="form-control check_js">
                    <option value="0"
                            @if($job->job_title_id == 0)
                            selected
                        @endif
                    >Не указано</option>
                    @isset($list_job_titles)
                        @foreach($list_job_titles as $job_title)
                            <option value="{{ $job_title->id }}"
                                    @if($job_title->id == $job->job_title_id)
                                    selected
                                @endif
                            >{{ $job_title->name }} ({{ $job_title->id }})</option>
                        @endforeach
                    @endisset
                </select>
            </td>
            <td class="px-4 py-3 text-sm">
                <select name="sort{{$job->id}}" id="{{$job->id}}" data-field="sort" class="form-control check_js">
                    <option value="100" @if($job->sort == '100') selected @endif>100</option>
                    <option value="110" @if($job->sort == '110') selected @endif>110</option>
                    <option value="120" @if($job->sort == '120') selected @endif>120</option>
                    <option value="130" @if($job->sort == '130') selected @endif>130</option>
                    <option value="140" @if($job->sort == '140') selected @endif>140</option>
                    <option value="150" @if($job->sort == '150') selected @endif>150</option>
                    <option value="160" @if($job->sort == '160') selected @endif>160</option>
                    <option value="170" @if($job->sort == '170') selected @endif>170</option>
                    <option value="180" @if($job->sort == '180') selected @endif>180</option>
                    <option value="190" @if($job->sort == '190') selected @endif>190</option>
                    <option value="200" @if($job->sort == '200') selected @endif>200</option>
                </select>
            </td>
        </tr>
        <? } ?>
        </tbody>
    </table>
</div>

<div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
    <?=$jobs->appends($_GET)->links('admin.pagginate'); ?>
</div>

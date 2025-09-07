<div class="col-md-3 sideInfo">
    <div class="pic-info">
        <div class="image-wrapper" style="width: 100px">
            <img src="{{ url($teacher->image) }}" alt="{{ $teacher->name }}"id="teacherImageDisplay" style="border-radius:100%;height: 100%;
    object-fit: cover;" class="teacher-image w-100">
            <div class="overlay fe fe-edit" id="teacherImageEdit">{{ trans('dashboard.Edit') }}</div>
            <input type="file" id="fileInput" style="display: none;" accept="image/*">
        </div>
        <span class="d-flex align-items-baseline justify-content-center">
            @if ($teacher->status == 'active')
            <div style="width: 10px;height:10px;background:#07FFC3;border-radius:100%;margin-right:5px"></div>
            @elseif ($teacher->status == 'pending')
            <div style="width: 10px;height:10px;background:#EABB2B;border-radius:100%;margin-right:5px"></div>
            @else
            <div style="width: 10px;height:10px;background:#DA1414;border-radius:100%;margin-right:5px"></div>
            @endif
            <span>{{ $teacher->name }}</span>
        </span>

    </div>

    <hr class="my-4 mx-3 me-3">
    <div class="text-info">
        <ul class="list-unstyled d-flex flex-column align-items-start">
            <li>{{ trans('columns.gender') }}:<strong>
                    @if ($teacher->gender == 'male')
                        {{ @trans('columns.male') }}
                    @elseif($teacher->gender == 'female')
                        {{ @trans('columns.female') }}
                    @else
                        {{ @trans('columns.PreferNottosay') }}
                    @endif
                </strong></li>
            <li>{{ trans('columns.birth_date') }}:
                <strong>{{ \Carbon\Carbon::createFromFormat('Y-m-d', $teacher->birth_date)->format('d/m/Y') }}</strong>
            </li>
            <li><small>{{ trans('columns.phone_number') }}:</small><strong>
                    {{ $teacher->phone_number }}</strong></li>
            <li>{{ trans('columns.email') }}:<strong> {{ $teacher->email }}</strong></li>
            <li>{{ trans('columns.Address') }}:<strong> {{ $teacher->adderss }}</strong></li>

        </ul>
    </div>
    <hr class="my-4 mx-3 me-3">
    <div class="text-info">
        <ul class="list-unstyled d-flex flex-column align-items-start">
            <li>{{ trans('columns.class_room') }}:<strong>
                    {{ $teacher->classrooms?->pluck('name')->implode('- ') ?? trans('dashboard.nothing')  }}</strong></li>
            <li>{{ trans('columns.Group') }}:<strong>
                    {{ $teacher->groups?->pluck('name')->implode('- ')  ?? trans('dashboard.nothing') }}</strong></li>
        </ul>
    </div>
</div>

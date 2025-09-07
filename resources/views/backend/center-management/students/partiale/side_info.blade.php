<div class="col-md-3 sideInfo">
    <div class="pic-info">
        <div class="image-wrapper">
            <img src="{{ url($kid->image) }}" alt="{{ $kid->name }}"
                class="kid-image teacher-image w-100 h-100" style="border-radius:100%" id="kidImageDisplay">
            <div class="overlay fe fe-edit" id="kidImageEdit"> {{ trans('dashboard.Edit') }}</div>
            <input type="file" id="fileInput" style="display: none;" accept="image/*">
        </div>

        <span class="d-flex align-items-baseline justify-content-center">
            @if ($kid->status == 'active')
                <div style="width: 10px;height:10px;background:#07FFC3;border-radius:100%;margin-right:5px">
                </div>
            @elseif ($kid->status == 'pending')
                <div style="width: 10px;height:10px;background:#EABB2B;border-radius:100%;margin-right:5px">
                </div>
            @else
                <div style="width: 10px;height:10px;background:#DA1414;border-radius:100%;margin-right:5px">
                </div>
            @endif
            <span>{{ $kid->name }}</span>
        </span>

    </div>

    <hr class="my-4 mx-3 me-3">
    <div class="text-info">
        <ul class="list-unstyled d-flex flex-column align-items-start">
            <li>{{ trans('columns.gender') }}:<strong>
                    @if ($kid->gender == 'male')
                        {{ @trans('columns.male') }}
                    @elseif($kid->gender == 'female')
                        {{ @trans('columns.female') }}
                    @else
                        {{ @trans('columns.PreferNottosay') }}
                    @endif
                </strong></li>
            <li>{{ trans('columns.religion') }}:<strong> {{ $kid->religion }}</strong></li>
            <li>{{ trans('columns.birth_date') }}:
                <strong>{{ \Carbon\Carbon::createFromFormat('Y-m-d', $kid->birth_date)->format('d/m/Y') }}</strong>
            </li>
            <li>{{ trans('columns.class_room') }}:<strong> {{ optional($kid->classroom)->name ?? trans('dashboard.nothing') }}</strong></li>
            <li>{{trans('columns.Group')}}:<strong> {{ $kid->groups?->pluck('name')->implode(', ') ?? trans('dashboard.nothing') }}
				</strong></li> 
        </ul>
    </div>
    <hr class="my-4 mx-3 me-3">
    <div class="text-info">
        <ul class="list-unstyled d-flex flex-column align-items-start">
            <li>{{ trans('columns.Blood_Group') }}:<strong> {{ $kid->blood_type }}</strong></li>
            <li>{{ trans('columns.Allergies') }}:<strong> {{ $kid->allergies }}</strong></li>
            <li>{{ trans('columns.Medication') }}:<strong> {{ $kid->medication }}</strong></li>
        </ul>
    </div>
    <hr class="my-4 mx-3 me-3">
    <div class="text-info">
        <ul class="list-unstyled d-flex flex-column align-items-start">
            <li>{{ trans('columns.Father') }}:<strong> {{ optional($kid->parent)->father_name ?? trans('dashboard.nothing') }}</strong></li>
            <li>{{ trans('columns.Mother') }}:<strong> {{ optional($kid->parent)->mother_name ?? trans('dashboard.nothing') }}</strong></li>
        </ul>
    </div>
</div>

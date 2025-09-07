<div class="card-bodyy">
    <table class="table table-borderless table-hover">
        <thead style="background: #00b4d31a;">
            <tr>
                <th>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="all2">
                        <label class="custom-control-label" for="all2"></label>
                    </div>
                </th>
                <th class="col-2">{{ trans('document.Name') }}</th>
                <th class="col-2">{{ trans('dashboard.Activity') }}</th>
                <th class="col-2">{{ trans('dashboard.Food Management') }}</th>
                <th class="col-2">{{ trans('dashboard.Nap Time') }}</th>
                <th>{{ trans('dashboard.Toilet') }}</th>
                <th>{{ trans('dashboard.Comments') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reports as $item)
            <tr>
                <td>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="2474">
                        <label class="custom-control-label" for="2474"></label>
                    </div>
                </td>

                <td>
                    <div class="row d-flex align-items-baseline">
                        <div class="avatar avatar-sm mx-2">
                            <img src="{{ url($item->kid->image) }}"
                                alt="image" class="avatar-img rounded-circle">
                        </div>
                        <p class="mb-0 text-muted"> <a href="{{ route('kidProfile', $item->id) }}"><strong>{{$item->kid->name}}</strong>
                            </a></p>
                    </div>

                </td>
                <td>
                    <p class="mb-0 text-muted"> {{trans('dashboard.'.$item->activity)}}
                       
                     </p>
                </td>
                <td>
                    <p class="mb-0 text-muted">
                        @if (is_array($item->food_management))
                        {{ implode(
                        '-',
                        array_map(function ($food) {
                        // Remove double quotes and apply translation
                        return trans('dashboard.' . trim($food, '"'));
                        }, $item->food_management)
                        ) }}
                        @else
                        {{ trans('dashboard.Nothing') }}
                        @endif
                    </p>
                </td>
                <td>
                    <p class="mb-0 text-muted">
                        {{$item->nap_from}} - {{$item->nap_to}}
                    </p>
                </td>
                <td>
                    <p class="mb-0 text-muted">
                        {{trans('dashboard.'.$item->toilet_type)}}
                        ({{ trans('dashboard.'.$item->toilet_tool) }})
                        <span>{{$item->toilet_from}} - {{$item->toilet_to}}</span>
                    </p>
                </td>
                <td>
                    <p class="mb-0">
                        {{$item->Comments}}
                    </p>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<table class="table table-borderless table-hover">
    <thead style="background: #00b4d31a;">
        <tr>
            <th style="width: 5%;">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="selectAll">
                    <label class="custom-control-label" for="selectAll"></label>
                </div>
            </th>

            <th>{{trans('columns.name') }}</th>
            <th>{{trans('dashboard.parents') }}</th>
            <th>{{trans('columns.class_room') }}</th>
            <th>{{trans('columns.Group') }}</th>
            <th>{{trans('columns.status') }}</th>
            <th>{{trans('columns.action') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kids as $item)
        <tr>
            <td>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="checked" class="custom-control-input checkbox" id="{{$item->id}}">
                    <label class="custom-control-label" for="{{$item->id}}"></label>
                </div>
            </td>

            <td>
                <div class="row d-flex align-items-baseline">
                    <div class="avatar avatar-sm mx-2">
                        <img src="{{ url($item->image) }}" alt="image"
                            class="avatar-img rounded-circle">
                    </div>
                    <p class="mb-0"><a
                            href="{{ route('kidProfile', $item->id) }}" class="text-decoration-none"><strong style="color:#323C47;">{{ $item->name }}</strong>
                        </a></p>
                </div>
            </td>
            <td>

                <p class="mb-0 text-muted">{{ $item->parent?$item->parent->father_name . ',' . $item->parent->mother_name:'--' }}</p>

            </td>
            <td>
                <p class="mb-0"><a href="#"
                        class="text-decoration-none" style="color:#323C47;">{{ $item->classroom?$item->classroom->name:trans('dashboard.nothing') }}</a></p>
            </td>
            <td style="color:#323C47;">{{ $item->groups->pluck('name')->implode(', ') }}
            </td>
            @if ($item->status == 'pending')
                <td><span
                        class="badge badge-pill badge-warning">{{ trans('dashboard.pending') }}</span>
                </td>
            @elseif($item->status == 'inactive')
                <td><span
                        class="badge badge-pill badge-danger">{{ trans('dashboard.inactive') }}</span>
                </td>
            @else
                <td><span
                        class="badge badge-pill badge-success">{{ trans('dashboard.active') }}</span>
                </td>
            @endif

            <td>
                <div class="actions">
                    <a href="#" data-toggle="modal" data-target="#editModal{{ $item->id }}"><img
                            src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                    <a data-toggle="modal" data-target="#deleteModal{{ $item->id }}"
                        data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                            alt=""></a>
                </div>

            </td>
        </tr>
        @include('backend.center-management.students.partiale.edit_modal')

        @include('backend.center-management.students.partiale.delete_modal')


        @endforeach

    </tbody>
</table>


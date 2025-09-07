<table class="table table-borderless table-hover">
    <thead style="background: #00b4d31a;">
        <tr>
            <th style="width: 5%;">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="selectAll">
                    <label class="custom-control-label" for="selectAll"></label>
                </div>
            </th>

            <th>{{ trans('columns.name') }}</th>
            <th>{{ @trans('columns.phone_number') }}</th>
            <th>{{ @trans('columns.class_room') }}</th>
            <th>{{ @trans('columns.Group') }}</th>
            <th>{{ @trans('columns.status') }}</th>
            <th>{{ @trans('columns.action') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($teachers as $item)
            <tr>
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
                        <p class="mb-0 "><a
                                href="{{ route('teacherProfile', $item->id) }}"><strong>{{ $item->name }}</strong>
                            </a></p>
                    </div>

                </td>
                <td>
                    <p class="mb-0 ">{{ $item->phone_number }}</p>
                </td>
                <td >{{ $item->classrooms->pluck('name')->implode(', ') }}</td>
                <td >{{ $item->groups->pluck('name')->implode('- ') }}</td>
                @if ($item->status == 'pending')
                    <td><span
                            class="badge badge-pill badge-warning">{{ @trans('dashboard.pending') }}</span>
                    </td>
                @elseif($item->status == 'inactive')
                    <td><span
                            class="badge badge-pill badge-danger">{{ @trans('dashboard.inactive') }}</span>
                    </td>
                @else
                    <td><span
                            class="badge badge-pill badge-success">{{ @trans('dashboard.active') }}</span>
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
            <!-- modal Edit Teacher -->

            @include('backend.center-management.teachers.partiale.edit_modal')

            @include('backend.center-management.teachers.partiale.delete_modal')


            <!-- delete Modal  -->

        @endforeach
    </tbody>
</table>

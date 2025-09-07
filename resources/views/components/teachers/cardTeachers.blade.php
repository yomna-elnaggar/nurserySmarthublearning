<div class="card-body">
    <div class="tab-content mb-1" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-all" role="tabpanel" aria-labelledby="pills-all-tab">
            <table class="table table-borderless table-hover">
                <thead>
                    <tr>

                        <th>{{ trans('columns.name') }}</th>
                        <th>{{ @trans('columns.phone_number') }}</th>
                        <th>{{ @trans('columns.class_room') }}</th>
                        <th>{{ @trans('columns.Group') }}</th>
                        <th>{{ @trans('columns.status') }}</th>
                        <th>{{ @trans('columns.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                    <tr>
                        <tr>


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
                            <td>{{ $item->classrooms->pluck('name')->implode(', ') }}</td>
                            <td>{{ $item->groups->pluck('name')->implode('- ') }}</td>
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
                                    <a href="#" data-toggle="modal" data-target="#editModalsearch{{ $item->id }}"><img
                                            src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                                    <a data-toggle="modal" data-target="#deleteModalsearch{{ $item->id }}"
                                        data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                            alt=""></a>
                                </div>

                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach ($data as $item)
 <!-- modal Edit  -->
 <div class="modal fade" id="editModalsearch{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStudentModalLabel">
                    {{ @trans('dashboard.edit_Kid') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST"
                    action="{{ route('teacherUpdateRecord') }}" id="editKidForm"
                    enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="id" value="{{ $item->id }}"
                        id="editKidId">

                    <div class="form-group">
                        <label for="teacherName"
                            class="col-form-label teacherName">{{ @trans('columns.name') }}</label>
                        <input type="text" name="name" class="form-control"
                            id="teacherName" placeholder="{{ @trans('columns.name') }}"
                            value="{{ $item->name }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="editGender"
                            class="genderStudent">{{ @trans('columns.gender') }}</label>
                        <select class="form-control" name="gender" id="editGender">
                            <option value="{{ $item->gender }}">
                                @if ($item->gender == 'male')
                                    {{ @trans('columns.male') }}
                                @elseif($item->gender == 'female')
                                    {{ @trans('columns.female') }}
                                @else
                                    {{ @trans('columns.PreferNottosay') }}
                                @endif
                            </option>
                            <option value="male">
                                {{ @trans('columns.male') }}</option>
                            <option value="female">
                                {{ @trans('columns.female') }}</option>
                            <option value="PreferNottosay">
                                {{ @trans('columns.PreferNottosay') }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editDateStudent">{{ @trans('columns.birth_date') }}</label>
                        <div class="input-group">
                            <input type="text" name="birth_date"
                                class="form-control drgpicker" id="editDateStudent"
                                value="{{ \Carbon\Carbon::createFromFormat('Y-m-d', $item->birth_date)->format('d/m/Y') }}"
                                aria-describedby="button-addon2">
                            <div class="input-group-append">
                                <div class="input-group-text" id="button-addon-date"><span
                                        class="fe fe-calendar fe-16"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="teacherName"
                            class="col-form-label teacherName">{{ @trans('columns.phone_number') }}</label>
                        <input type="text" name="phone_number" class="form-control"
                            id="teacherName"
                            placeholder="{{ @trans('columns.phone_number') }}"
                            value="{{ $item->phone_number }}">
                    </div>
                    <div class="form-group">
                        <label for="teacherEmail"
                            class="col-form-label teacherName">{{ @trans('columns.email') }}</label>
                        <input type="email" name="email" class="form-control"
                            id="teacherEmail" placeholder="{{ @trans('columns.email') }}"
                            value="{{ $item->email }}">
                    </div>
                    <div class="form-group">
                        <label for="teacherAddress"
                            class="col-form-label teacherAddress">{{ @trans('columns.Address') }}</label>
                        <input type="text" name="adderss" class="form-control"
                            id="teacherAddress" placeholder="{{ @trans('columns.Address') }}"
                            value="{{ $item->adderss }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="editStatus"
                            class="statusStudent">{{ @trans('columns.status') }}</label>
                        <select class="form-control" name="status" id="editStatus">
                            <option value="{{ $item->status }}">
                                @if ($item->status == 'active')
                                    {{ @trans('dashboard.active') }}
                                @elseif($item->status == 'inactive')
                                    {{ @trans('dashboard.inactive') }}
                                @else
                                    {{ @trans('dashboard.pending') }}
                                @endif
                            </option>
                            <option value="active">
                                {{ @trans('dashboard.active') }}</option>
                            <option value="inactive">
                                {{ @trans('dashboard.inactive') }}</option>
                            <option value="pending">
                                {{ @trans('dashboard.pending') }}</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary"
                            data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit"
                            class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- delete Modal  -->
<div class="modal fade" id="deleteModalsearch{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="studentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="studentModalLabel">
                    {{ @trans('dashboard.delete_teacher') }}</h5>
                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST"
                    action="{{ route('teacherDeleteRecord') }}" id="addnurseryForm"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <h5 class="modal-title fs-5" id="deleteModal">
                        {{ trans('dashboard.sure_delete_teacher') }}</h5>
                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary"
                            data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit"
                            class="btn mb-2 btn-danger">{{ trans('dashboard.Delete') }}</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endforeach
<style>
    table a{
        text-decoration: none !important;
    }
    table td a, table td a strong, table td p {
        color:#323C47 !important;
    }
</style>

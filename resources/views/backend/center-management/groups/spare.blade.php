@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">{{trans('dashboard.search') }}</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="{{trans('dashboard.search') }}">
                                </div>
                                <div class="form-group col-auto my-0">
                                    <select class="form-control mx-1"
                                        style="font-weight: 600;
                                        color: #7A7A7A;"
                                        name="rooms" id="rooms">
                                        <option>{{ trans('columns.class_room') }}</option>
                                        @foreach ($classrooms as $row)
                                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-auto my-0">
                                    <select class="form-control filterStatus"
                                        style="font-weight: 600;
                                        color: #7A7A7A;"
                                        name="status" id="status">
                                        <option value="">{{trans('dashboard.all') }}</option>
                                        <option value="active">{{ trans('dashboard.active') }}</option>
                                        <option value="inactive">{{ trans('dashboard.inactive') }}</option>
                                        <option value="pending">{{ trans('dashboard.pending') }}</option>
                                    </select>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <a href="{{route('group-kid.export',$group->id)}}" class="btn"
                            style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;"><span
                                class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}</a>
                    </div>
                </div>
               
                <!-- taps -->
                <div class="card card_filter mb-5">
                    <div class="card-body card-student-filter allData">
                        <ul class="nav nav-pills nav-fill mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active d-flex flex-column align-items-baseline" id="pills-all-tab"
                                    data-toggle="pill" href="#pills-all" role="tab" aria-controls="pills-all"
                                    aria-selected="true">
                                    {{ $kids->count() }}
                                    <small>{{ @trans('dashboard.all') }}</small>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex flex-column align-items-baseline" id="pills-active-tab"
                                    data-toggle="pill" href="#pills-active" role="tab" aria-controls="pills-active"
                                    aria-selected="false">
                                    {{ $activeKids->count() }}
                                    <small>{{ @trans('dashboard.active') }}</small>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex flex-column align-items-baseline" id="pills-inactive-tab"
                                    data-toggle="pill" href="#pills-inactive" role="tab" aria-controls="pills-inactive"
                                    aria-selected="false">
                                    {{ $inactiveKids->count() }}
                                    <small>{{ @trans('dashboard.inactive') }}</small>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex flex-column align-items-baseline" id="pills-pending-tab"
                                    data-toggle="pill" href="#pills-pending" role="tab" aria-controls="pills-pending"
                                    aria-selected="false">
                                    {{ $pendingKids->count() }}
                                    <small>{{ @trans('dashboard.pending') }}</small>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- table -->
                <div class="card shadow allData">
                    <div class="card-body">
                        <div class="tab-content mb-1" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-all" role="tabpanel"
                                aria-labelledby="pills-all-tab">
                                <table class="table table-borderless table-hover">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="all2">
                                                    <label class="custom-control-label" for="all2"></label>
                                                </div>
                                            </th>

                                            <th>{{ @trans('columns.name') }}</th>
                                            <th>{{ @trans('columns.father') }}</th>
                                            <th>{{ @trans('columns.class_room') }}</th>
                                            <th>{{ @trans('columns.Group') }}</th>
                                            <th>{{ @trans('columns.status') }}</th>
                                            <th>{{ @trans('columns.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kids as $item)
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
                                                            <img src="{{ url($item->image) }}" alt="image"
                                                                class="avatar-img rounded-circle">
                                                        </div>
                                                        <p class="mb-0 text-muted"><a
                                                                href="{{ route('kidProfile', $item->id) }}"><strong>{{ $item->name }}</strong>
                                                            </a></p>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">{{ $item->father }}</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted"><a href="#"
                                                            class="text-muted">{{ $item->classroom_name }}</a></p>
                                                </td>
                                                <td class="text-muted">{{ $item->groups->pluck('name')->implode(', ') }}
                                                </td>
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
                                                        <a href="#" data-toggle="modal"
                                                            data-target="#editModal{{ $item->id }}"><img
                                                                src="{{ asset('asset/assets/images/edit-solid.png') }}"
                                                                alt=""></a>
                                                        <a data-toggle="modal"
                                                            data-target="#deleteModal{{ $item->id }}"
                                                            data-whatever="@mdo" href="javascript:void(0);"><img
                                                                src="{{ asset('asset/assets/images/delete.png') }}"
                                                                alt=""></a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!-- modal Edit Student -->
                                            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1"
                                                role="dialog" aria-labelledby="editStudentModalLabel"
                                                aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editStudentModalLabel">
                                                                {{ @trans('dashboard.edit_Kid') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form class="needs-validation" method="POST"
                                                                action="{{ route('kidUpdateRecord') }}" id="editKidForm"
                                                                enctype="multipart/form-data">
                                                                @csrf

                                                                <input type="hidden" name="id"
                                                                    value="{{ $item->id }}" id="editKidId">

                                                                <div class="form-group">
                                                                    <label for="editStudentName"
                                                                        class="col-form-label">{{ @trans('columns.name') }}</label>
                                                                    <input type="text" name="name"
                                                                        class="form-control" value="{{ $item->name }}"
                                                                        id="editStudentName"
                                                                        placeholder="{{ @trans('columns.name') }}">
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editGender"
                                                                        class="genderStudent">{{ @trans('columns.gender') }}</label>
                                                                    <select class="form-control" name="gender"
                                                                        id="editGender">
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
                                                                    <label
                                                                        for="editDateStudent">{{ @trans('columns.birth_date') }}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" name="birth_date"
                                                                            class="form-control drgpicker"
                                                                            id="editDateStudent"
                                                                            value="{{ \Carbon\Carbon::createFromFormat('Y-m-d', $item->birth_date)->format('d/m/Y') }}"
                                                                            aria-describedby="button-addon2">
                                                                        <div class="input-group-append">
                                                                            <div class="input-group-text"
                                                                                id="button-addon-date"><span
                                                                                    class="fe fe-calendar fe-16"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editReligion"
                                                                        class="religionStudent">{{ @trans('columns.religion') }}</label>
                                                                    <select class="form-control" name="religion" id="religion">
                                                                            <option value="Islam" {{ $item->religion == 'Islam' ? 'selected' : '' }}>{{ trans('dashboard.Islam') }}</option>
                                                                            <option value="Christianity" {{ $item->religion == 'Christianity' ? 'selected' : '' }}>{{ trans('dashboard.Christianity') }}</option>
                                                                        </select>
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editStatus"
                                                                        class="statusStudent">{{ @trans('columns.status') }}</label>
                                                                    <select class="form-control" name="status"
                                                                        id="editStatus">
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
                                            <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1"
                                                role="dialog" aria-labelledby="studentModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="studentModalLabel">
                                                                {{ @trans('dashboard.add_Kids') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form class="needs-validation" method="POST"
                                                                action="{{ route('kidDeleteRecord') }}"
                                                                id="addnurseryForm" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="id"
                                                                    value="{{ $item->id }}">
                                                                <h5 class="modal-title fs-5" id="deleteModal">
                                                                    {{ trans('dashboard.sure_delete_Kid') }}</h5>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn mb-2 btn-secondary"
                                                                        data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                                    <button type="submit"
                                                                        class="btn mb-2 btn-danger">{{ trans('home_dashboard.Save') }}</button>
                                                                </div>
                                                            </form>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!--========== Tab Active ==========-->
                            <div class="tab-pane fade" id="pills-active" role="tabpanel"
                                aria-labelledby="pills-active-tab">
                                <table class="table table-borderless table-hover">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="all2">
                                                    <label class="custom-control-label" for="all2"></label>
                                                </div>
                                            </th>
                                            <th>{{ @trans('columns.image') }}</th>
                                            <th>{{ @trans('columns.name') }}</th>
                                            <th>{{ @trans('columns.father') }}</th>
                                            <th>{{ @trans('columns.class_room') }}</th>
                                            <th>{{ @trans('columns.Group') }}</th>
                                            <th>{{ @trans('columns.status') }}</th>
                                            <th>{{ @trans('columns.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($activeKids as $item)
                                            <tr>
                                                <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            id="2474">
                                                        <label class="custom-control-label" for="2474"></label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="avatar avatar-sm">
                                                        <img src="{{ url($item->image) }}" alt="image"
                                                            class="avatar-img rounded-circle">
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted"><a
                                                            href="{{ route('kidProfile', $item->id) }}"><strong>{{ $item->name }}</strong>
                                                        </a></p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">{{ $item->father }}</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted"><a href="#"
                                                            class="text-muted">{{ $item->classroom_name }}</a></p>
                                                </td>
                                                <td class="text-muted">{{ $item->groups->pluck('name')->implode(', ') }}
                                                </td>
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
                                                        <a href="#" data-toggle="modal"
                                                            data-target="#editModalAcv{{ $item->id }}"><img
                                                                src="{{ asset('asset/assets/images/edit-solid.png') }}"
                                                                alt=""></a>
                                                        <a data-toggle="modal"
                                                            data-target="#deleteModalAcv{{ $item->id }}"
                                                            data-whatever="@mdo" href="javascript:void(0);"><img
                                                                src="{{ asset('asset/assets/images/delete.png') }}"
                                                                alt=""></a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!-- modal Edit Student -->
                                            <div class="modal fade" id="editModalAcv{{ $item->id }}" tabindex="-1"
                                                role="dialog" aria-labelledby="editStudentModalLabel"
                                                aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editStudentModalLabel">
                                                                {{ @trans('dashboard.edit_Kid') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form class="needs-validation" method="POST"
                                                                action="{{ route('kidUpdateRecord') }}" id="editKidForm"
                                                                enctype="multipart/form-data">
                                                                @csrf

                                                                <input type="hidden" name="id"
                                                                    value="{{ $item->id }}" id="editKidId">

                                                                <div class="form-group">
                                                                    <label for="editStudentName"
                                                                        class="col-form-label">{{ @trans('columns.name') }}</label>
                                                                    <input type="text" name="name"
                                                                        class="form-control" value="{{ $item->name }}"
                                                                        id="editStudentName"
                                                                        placeholder="{{ @trans('columns.name') }}">
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editGender"
                                                                        class="genderStudent">{{ @trans('columns.gender') }}</label>
                                                                    <select class="form-control" name="gender"
                                                                        id="editGender">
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
                                                                            {{ @trans('columns.PreferNottosay') }}
                                                                        </option>
                                                                    </select>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label
                                                                        for="editDateStudent">{{ @trans('columns.birth_date') }}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" name="birth_date"
                                                                            class="form-control drgpicker"
                                                                            id="editDateStudent"
                                                                            value="{{ \Carbon\Carbon::createFromFormat('Y-m-d', $item->birth_date)->format('d/m/Y') }}"
                                                                            aria-describedby="button-addon2">
                                                                        <div class="input-group-append">
                                                                            <div class="input-group-text"
                                                                                id="button-addon-date"><span
                                                                                    class="fe fe-calendar fe-16"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editReligion"
                                                                        class="religionStudent">{{ @trans('columns.religion') }}</label>
                                                                    <select class="form-control" name="religion" id="religion">
                                                                            <option value="Islam" {{ $item->religion == 'Islam' ? 'selected' : '' }}>{{ trans('dashboard.Islam') }}</option>
                                                                            <option value="Christianity" {{ $item->religion == 'Christianity' ? 'selected' : '' }}>{{ trans('dashboard.Christianity') }}</option>
                                                                        </select>
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editStatus"
                                                                        class="statusStudent">{{ @trans('columns.status') }}</label>
                                                                    <select class="form-control" name="status"
                                                                        id="editStatus">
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
                                            <div class="modal fade" id="deleteModalAcv{{ $item->id }}"
                                                tabindex="-1" role="dialog" aria-labelledby="studentModalLabel"
                                                aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="studentModalLabel">
                                                                {{ @trans('dashboard.add_Kids') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form class="needs-validation" method="POST"
                                                                action="{{ route('kidDeleteRecord') }}"
                                                                id="addnurseryForm" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="id"
                                                                    value="{{ $item->id }}">
                                                                <h5 class="modal-title fs-5" id="deleteModal">
                                                                    {{ trans('dashboard.sure_delete_Kid') }}</h5>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn mb-2 btn-secondary"
                                                                        data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                                    <button type="submit"
                                                                        class="btn mb-2 btn-danger">{{ trans('home_dashboard.Save') }}</button>
                                                                </div>
                                                            </form>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!--========== Tab inactive ==========-->
                            <div class="tab-pane fade" id="pills-inactive" role="tabpanel"
                                aria-labelledby="pills-inactive-tab">
                                <table class="table table-borderless table-hover">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="all2">
                                                    <label class="custom-control-label" for="all2"></label>
                                                </div>
                                            </th>
                                            <th>{{ @trans('columns.image') }}</th>
                                            <th>{{ @trans('columns.name') }}</th>
                                            <th>{{ @trans('columns.parent') }}</th>
                                            <th>{{ @trans('columns.class_room') }}</th>
                                            <th>{{ @trans('columns.Group') }}</th>
                                            <th>{{ @trans('columns.status') }}</th>
                                            <th>{{ @trans('columns.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($inactiveKids as $item)
                                            <tr>
                                                <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            id="2474">
                                                        <label class="custom-control-label" for="2474"></label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="avatar avatar-sm">
                                                        <img src="{{ url($item->image) }}" alt="image"
                                                            class="avatar-img rounded-circle">
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted"><a
                                                            href="{{ route('kidProfile', $item->id) }}"><strong>{{ $item->name }}</strong>
                                                        </a></p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">{{ $item->father }}</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted"><a href="#"
                                                            class="text-muted">{{ $item->classroom_name }}</a></p>
                                                </td>
                                                <td class="text-muted">{{ $item->groups->pluck('name')->implode(', ') }}
                                                </td>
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
                                                        <a href="#" data-toggle="modal" data-target="#editModalInAV{{ $item->id }}"><img
                                                                src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                                                        <a data-toggle="modal" data-target="#deleteModalInAV{{ $item->id }}"
                                                            data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                                                alt=""></a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!-- modal Edit Student -->
                                            <div class="modal fade" id="editModalInAV{{ $item->id }}"
                                                tabindex="-1" role="dialog" aria-labelledby="editStudentModalLabel"
                                                aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editStudentModalLabel">
                                                                {{ @trans('dashboard.edit_Kid') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form class="needs-validation" method="POST"
                                                                action="{{ route('kidUpdateRecord') }}" id="editKidForm"
                                                                enctype="multipart/form-data">
                                                                @csrf

                                                                <input type="hidden" name="id"
                                                                    value="{{ $item->id }}" id="editKidId">

                                                                <div class="form-group">
                                                                    <label for="editStudentName"
                                                                        class="col-form-label">{{ @trans('columns.name') }}</label>
                                                                    <input type="text" name="name"
                                                                        class="form-control" value="{{ $item->name }}"
                                                                        id="editStudentName"
                                                                        placeholder="{{ @trans('columns.name') }}">
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editGender"
                                                                        class="genderStudent">{{ @trans('columns.gender') }}</label>
                                                                    <select class="form-control" name="gender"
                                                                        id="editGender">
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
                                                                            {{ @trans('columns.PreferNottosay') }}
                                                                        </option>
                                                                    </select>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label
                                                                        for="editDateStudent">{{ @trans('columns.birth_date') }}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" name="birth_date"
                                                                            class="form-control drgpicker"
                                                                            id="editDateStudent"
                                                                            value="{{ \Carbon\Carbon::createFromFormat('Y-m-d', $item->birth_date)->format('d/m/Y') }}"
                                                                            aria-describedby="button-addon2">
                                                                        <div class="input-group-append">
                                                                            <div class="input-group-text"
                                                                                id="button-addon-date"><span
                                                                                    class="fe fe-calendar fe-16"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editReligion"
                                                                        class="religionStudent">{{ @trans('columns.religion') }}</label>
                                                                    <select class="form-control" name="religion" id="religion">
                                                                            <option value="Islam" {{ $item->religion == 'Islam' ? 'selected' : '' }}>{{ trans('dashboard.Islam') }}</option>
                                                                            <option value="Christianity" {{ $item->religion == 'Christianity' ? 'selected' : '' }}>{{ trans('dashboard.Christianity') }}</option>
                                                                        </select>
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editStatus"
                                                                        class="statusStudent">{{ @trans('columns.status') }}</label>
                                                                    <select class="form-control" name="status"
                                                                        id="editStatus">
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
                                            <div class="modal fade" id="deleteModalInAV{{ $item->id }}"
                                                tabindex="-1" role="dialog" aria-labelledby="studentModalLabel"
                                                aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="studentModalLabel">
                                                                {{ @trans('dashboard.add_Kids') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form class="needs-validation" method="POST"
                                                                action="{{ route('kidDeleteRecord') }}"
                                                                id="addnurseryForm" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="id"
                                                                    value="{{ $item->id }}">
                                                                <h5 class="modal-title fs-5" id="deleteModal">
                                                                    {{ trans('dashboard.sure_delete_Kid') }}</h5>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn mb-2 btn-secondary"
                                                                        data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                                    <button type="submit"
                                                                        class="btn mb-2 btn-danger">{{ trans('home_dashboard.Save') }}</button>
                                                                </div>
                                                            </form>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!--========== Tab Pending ==========-->
                            <div class="tab-pane fade" id="pills-pending" role="tabpanel"
                                aria-labelledby="pills-pending-tab">
                                <table class="table table-borderless table-hover">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="all2">
                                                    <label class="custom-control-label" for="all2"></label>
                                                </div>
                                            </th>
                                            <th>{{ @trans('columns.image') }}</th>
                                            <th>{{ @trans('columns.name') }}</th>
                                            <th>{{ @trans('columns.parent') }}</th>
                                            <th>{{ @trans('columns.class_room') }}</th>
                                            <th>{{ @trans('columns.Group') }}</th>
                                            <th>{{ @trans('columns.status') }}</th>
                                            <th>{{ @trans('columns.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pendingKids as $item)
                                            <tr>
                                                <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            id="2474">
                                                        <label class="custom-control-label" for="2474"></label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="avatar avatar-sm">
                                                        <img src="{{ url($item->image) }}" alt="image"
                                                            class="avatar-img rounded-circle">
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted"><a
                                                            href="{{ route('kidProfile', $item->id) }}"><strong>{{ $item->name }}</strong>
                                                        </a></p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">{{ $item->father }}</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted"><a href="#"
                                                            class="text-muted">{{ $item->classroom_name }}</a></p>
                                                </td>
                                                <td class="text-muted">{{ $item->groups->pluck('name')->implode(', ') }}
                                                </td>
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
                                                        <a href="#" data-toggle="modal" data-target="#editModalPdg{{ $item->id }}"><img
                                                                src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                                                        <a data-toggle="modal" data-target="#deleteModalPdg{{ $item->id }}"
                                                            data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                                                alt=""></a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!-- modal Edit Student -->
                                            <div class="modal fade" id="editModalPdg{{ $item->id }}" tabindex="-1"
                                                role="dialog" aria-labelledby="editStudentModalLabel"
                                                aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editStudentModalLabel">
                                                                {{ @trans('dashboard.edit_Kid') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form class="needs-validation" method="POST"
                                                                action="{{ route('kidUpdateRecord') }}" id="editKidForm"
                                                                enctype="multipart/form-data">
                                                                @csrf

                                                                <input type="hidden" name="id"
                                                                    value="{{ $item->id }}" id="editKidId">

                                                                <div class="form-group">
                                                                    <label for="editStudentName"
                                                                        class="col-form-label">{{ @trans('columns.name') }}</label>
                                                                    <input type="text" name="name"
                                                                        class="form-control" value="{{ $item->name }}"
                                                                        id="editStudentName"
                                                                        placeholder="{{ @trans('columns.name') }}">
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editGender"
                                                                        class="genderStudent">{{ @trans('columns.gender') }}</label>
                                                                    <select class="form-control" name="gender"
                                                                        id="editGender">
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
                                                                            {{ @trans('columns.PreferNottosay') }}
                                                                        </option>
                                                                    </select>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label
                                                                        for="editDateStudent">{{ @trans('columns.birth_date') }}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" name="birth_date"
                                                                            class="form-control drgpicker"
                                                                            id="editDateStudent"
                                                                            value="{{ \Carbon\Carbon::createFromFormat('Y-m-d', $item->birth_date)->format('d/m/Y') }}"
                                                                            aria-describedby="button-addon2">
                                                                        <div class="input-group-append">
                                                                            <div class="input-group-text"
                                                                                id="button-addon-date"><span
                                                                                    class="fe fe-calendar fe-16"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editReligion"
                                                                        class="religionStudent">{{ @trans('columns.religion') }}</label>
                                                                    <select class="form-control" name="religion" id="religion">
                                                                            <option value="Islam" {{ $item->religion == 'Islam' ? 'selected' : '' }}>{{ trans('dashboard.Islam') }}</option>
                                                                            <option value="Christianity" {{ $item->religion == 'Christianity' ? 'selected' : '' }}>{{ trans('dashboard.Christianity') }}</option>
                                                                        </select>
                                                                </div>

                                                                <div class="form-group mb-3">
                                                                    <label for="editStatus"
                                                                        class="statusStudent">{{ @trans('columns.status') }}</label>
                                                                    <select class="form-control" name="status"
                                                                        id="editStatus">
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
                                            <div class="modal fade" id="deleteModalPdg{{ $item->id }}"
                                                tabindex="-1" role="dialog" aria-labelledby="studentModalLabel"
                                                aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="studentModalLabel">
                                                                {{ @trans('dashboard.add_Kids') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form class="needs-validation" method="POST"
                                                                action="{{ route('kidDeleteRecord') }}"
                                                                id="addnurseryForm" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="id"
                                                                    value="{{ $item->id }}">
                                                                <h5 class="modal-title fs-5" id="deleteModal">
                                                                    {{ trans('dashboard.sure_delete_Kid') }}</h5>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn mb-2 btn-secondary"
                                                                        data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                                    <button type="submit"
                                                                        class="btn mb-2 btn-danger">{{ trans('home_dashboard.Save') }}</button>
                                                                </div>
                                                            </form>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="mycard" class="card shadow searchData">

                </div>
                <nav aria-label="Table Paging" class="my-3">
                    <ul class="pagination justify-content-end mb-0">
                        <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection
@section('script')
    {{-- Filter Live Search --}}
    <script type="text/javascript">
        $(document).ready(function() {
            $(window).keydown(function(event) {
                if (event.keyCode == 13) {
                    event.preventDefault();
                    return false;
                }
            });
            $('#search').on('keyup', function() {
                var value = $(this).val();
                if (value) {
                    $('.allData').hide();
                    $('.searchData').show();
                } else {
                    $('.allData').show();
                    $('.searchData').hide();
                }
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "get",
                    url: "{{ route('students.filterSearch') }}",
                    data: {
                        'q': value
                    },

                    success: function(data) {
                        console.log(data);
                        $('#mycard').html(data);
                    }
                });
            });
        });
    </script>
    {{-- Filter Status --}}
    <script type="text/javascript">
        $(document).ready(function() {
            $('#status').on('change', function() {
                var value = $(this).val();
                if (value) {
                    $('.allData').hide();
                    $('.searchData').show();
                } else {
                    $('.allData').show();
                    $('.searchData').hide();
                }
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "get",
                    url: "{{ route('students.filterStatus') }}",
                    data: {
                        'status': value
                    },

                    success: function(data) {
                        // console.log(data);
                        $('#mycard').html(data);
                    }
                });
            });
        });
    </script>
@endsection
<style>
    .card_filter {
        background-color: transparent !important;
        border: 0 !important;

    }

    #search {
        padding: 16px;
        border-radius: 12px;
        margin-left: 8px;
        color: #7A7A7A;
    }

    #status,
    #rooms {
        padding: 3px 1rem;
        border-radius: 12px;
    }
</style>

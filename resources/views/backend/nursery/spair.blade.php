@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center responTeachers my-4">
                    <div class="col cold">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">{{ trans('columns.search') }}</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="{{ trans('columns.search') }}">
                                </div>
                                <div class="form-group col-auto my-0">
                                    <select class="form-control filterStatus"
                                        style="font-weight: 600;
                                        color: #7A7A7A;"
                                        name="status" id="status">
                                        <option value="">{{trans('dashboard.all') }}</option>
                                        <option value="active">{{ trans('dashboard.active') }}</option>
                                        <option value="inactive">{{ trans('dashboard.inactive') }}</option>
                                    </select>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#teacherModal">
                            اضافة حضانة جديدة
                        </button>

                        <button type="button" id="deleteSelected" class="btn btn-danger" style="display: none; margin-left: 10px;">
                           حذف المحدد
                        </button>
                    </div>
                </div>
                <!--========= taps ==========-->
                <div class="card card_filter mb-5">
                    <div class="card-body card-student-filter allData">
                        <ul class="nav nav-pills nav-fill mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item mb-2 mt-2">
                                <a class="nav-link active d-flex flex-column align-items-baseline" id="pills-all-tab"
                                    data-toggle="pill" href="#pills-all" role="tab" aria-controls="pills-all"
                                    aria-selected="true">
                                    {{ $nurserirs->count() }}
                                    <small>{{ trans('dashboard.all') }}</small>
                                </a>
                            </li>
                            <li class="nav-item mb-2 mt-2">
                                <a class="nav-link d-flex flex-column align-items-baseline" id="pills-active-tab"
                                    data-toggle="pill" href="#pills-active" role="tab" aria-controls="pills-active"
                                    aria-selected="false">
                                    {{ $activeNurserirs->count() }}
                                    <small>{{ trans('dashboard.active') }}</small>
                                </a>
                            </li>
                            <li class="nav-item mb-2 mt-2">
                                <a class="nav-link d-flex flex-column align-items-baseline" id="pills-inactive-tab"
                                    data-toggle="pill" href="#pills-inactive" role="tab" aria-controls="pills-inactive"
                                    aria-selected="false">
                                    {{ $inactiveNurserirs->count() }}
                                    <small>{{ trans('dashboard.inactive') }}</small>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- modal Add Teacher -->
                @include('backend.nursery.modalAdd')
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
                                <input type="checkbox" class="custom-control-input" id="selectAll">
                                <label class="custom-control-label" for="selectAll"></label>
                            </div>
                        </th>

                        <th>الاسم</th>
                        <th>الاميل</th>
                        <th>كلمة المرور</th>
                        <th>رقم الهاتف</th>
                        <th>الباقة</th>
                        <th>تاريخ البداية</th>
                        <th>تاريخ النهاية</th>
                        <th>الحالة</th>
                        <th>حالة الدفع</th>
                        <th>اختيارات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($nurserirs as $item)
                        <tr>
                            <td>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                    <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                </div>
                            </td>
                            <td><a href="{{route('nursery.subscription',$item->id)}}">{{ $item->name }}</a></td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->password }}</td>
                            <td>{{ $item->phone_number }}</td>
                            <td>{{ $item->package?$item->package->name :'...'}}</td>
                            <td>{{ $item->start_date }}</td>
                            <td>{{ $item->end_date }}</td>
                            <td>
                                <a href="{{ route('updateStatus', ['id' => $item->id]) }}">
                                    <span class="{{ $item->status == 'active' ? 'badge badge-success' : 'badge badge-danger' }}">{{ $item->status == 'active' ? 'مفعل' : 'غير مفعل' }}</span>
                                </a>
                            </td>
                            <td>
                                {{--<a href="{{ route('updatepayment_status', ['id' => $item->id]) }}">--}}
                              <a href="#">
                                    <span class="{{ $item->payment_status == 'paid' ? 'badge badge-success' : 'badge badge-danger' }}">{{ $item->payment_status == 'paid' ? 'مدفوع' : 'غير مدفوع' }}</span>
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="#" data-toggle="modal" data-target="#editModal{{ $item->id }}"><img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="edit"></a>
                                    <a href="#" data-toggle="modal" data-target="#deleteModal{{ $item->id }}"><img src="{{ asset('asset/assets/images/delete.png') }}" alt="delete"></a>
                                </div>
                            </td>


                        </tr>

                        <!--edit modal table -->
                        <div class="modal fade" id="editModal{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                <h5 class="modal-title" id="varyModalLabel">تحديث بيانات الحضانة </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>
                                <div class="modal-body">
                                <form class="needs-validation" method="POST" action="{{ route('nurseryupdateRecorde') }}" id="updateNurseryForm">
                                    @csrf
                                    <input type="hidden" name="id"  value="{{$item->id}}">
                                    <div class="form">
                                        <div class="form-group">
                                            <label for="updateValidationCustom01" class="mb-1">الاسم:</label>
                                            <input class="form-control" id="updateValidationCustom01" name="name" value="{{$item->name}}" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom02" class="mb-1">الاميل:</label>
                                            <input class="form-control" id="updateValidationCustom02" name="email" value="{{$item->email}}" type="email">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom03" class="mb-1">كلمة المرور :</label>
                                            <input class="form-control" id="updateValidationCustom03" name="password" value="{{$item->password}}" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom04" class="mb-1">رقم الهاتف :</label>
                                            <input class="form-control" id="updateValidationCustom04" name="phone_number" value="{{$item->phone_number}}" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom05" class="mb-1">الباقة :</label>
                                            <select class="form-control" name="package_id" id="editRole{{ $item->id }}">
                                                @foreach ($packages as $package)
                                                    <option value="{{ $package->id }}" {{ optional($item->package)->id == $package->id ? 'selected' : '' }}>
                                                        {{ $package->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                      <div class="form-group">
                                          <label for="registration_date" class="mb-1">تاريخ البدء:</label>
                                          <input class="form-control" id="start_date" name="start_date" type="date" value="{{$item->start_date}}">
                                      </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                                        <button class="btn btn-primary" type="submit">تحديث</button>

                                    </div>
                                </form>
                                </div>

                            </div>
                            </div>
                        </div>
                        <!--delete modal table -->
                        <div class="modal fade" id="deleteModal{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                <h5 class="modal-title" id="varyModalLabel">حذف  الحضانة </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>
                                <div class="modal-body">
                                <p>هل أنت متأكد أنك تريد حذف حضانة {{$item->name}}؟</p>
                            </div>
                            <div class="modal-footer">
                                <form action="{{ route('nurseryDeleteRecorde') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id"  value="{{$item->id}}">
                                    <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
                                </form>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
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
                        {{-- <th>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="all2">
                                <label class="custom-control-label" for="all2"></label>
                            </div>
                        </th> --}}

                        <th>الاسم</th>
                        <th>الاميل</th>
                        <th>كلمة المرور</th>
                        <th>رقم الهاتف</th>
                        <th>الباقة</th>
                        <th>تاريخ البداية</th>
                        <th>تاريخ النهاية</th>
                        <th>الحالة</th>
                        <th>حالة الدفع</th>
                        <th>اختيارات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($activeNurserirs as $item)
                        <tr>
                            <td>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                    <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                </div>
                            </td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->password }}</td>
                            <td>{{ $item->phone_number }}</td>
                            <td>{{ $item->package?$item->package->name :'...'}}</td>
                            <td>{{ $item->start_date }}</td>
                            <td>{{ $item->end_date }}</td>
                            <td>
                                <a href="{{ route('updateStatus', ['id' => $item->id]) }}">
                                    <span class="{{ $item->status == 'active' ? 'badge badge-success' : 'badge badge-danger' }}">{{ $item->status == 'active' ? 'مفعل' : 'غير مفعل' }}</span>
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('updatepayment_status', ['id' => $item->id]) }}">
                                    <span class="{{ $item->payment_status == 'paid' ? 'badge badge-success' : 'badge badge-danger' }}">{{ $item->payment_status == 'paid' ? 'مدفوع' : 'غير مدفوع' }}</span>
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="#" data-toggle="modal" data-target="#editModalAC{{ $item->id }}"><img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="edit"></a>
                                    <a href="#" data-toggle="modal" data-target="#deleteModalAC{{ $item->id }}"><img src="{{ asset('asset/assets/images/delete.png') }}" alt="delete"></a>
                                </div>
                            </td>


                        </tr>

                        <!--edit modal table -->
                        <div class="modal fade" id="editModalAC{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                <h5 class="modal-title" id="varyModalLabel">تحديث بيانات الحضانة </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>
                                <div class="modal-body">
                                <form class="needs-validation" method="POST" action="{{ route('nurseryupdateRecorde') }}" id="updateNurseryForm">
                                    @csrf
                                    <input type="hidden" name="id"  value="{{$item->id}}">
                                    <div class="form">
                                        <div class="form-group">
                                            <label for="updateValidationCustom01" class="mb-1">الاسم:</label>
                                            <input class="form-control" id="updateValidationCustom01" name="name" value="{{$item->name}}" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom02" class="mb-1">الاميل:</label>
                                            <input class="form-control" id="updateValidationCustom02" name="email" value="{{$item->email}}" type="email">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom03" class="mb-1">كلمة المرور :</label>
                                            <input class="form-control" id="updateValidationCustom03" name="password" value="{{$item->password}}" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom04" class="mb-1">رقم الهاتف :</label>
                                            <input class="form-control" id="updateValidationCustom04" name="phone_number" value="{{$item->phone_number}}" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom05" class="mb-1">الباقة :</label>
                                            <select class="form-control" name="package_id" id="editRole{{ $item->id }}">
                                                @foreach ($packages as $package)
                                                    <option value="{{ $package->id }}" {{ optional($item->package)->id == $package->id ? 'selected' : '' }}>
                                                        {{ $package->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                      <div class="form-group">
                                          <label for="registration_date" class="mb-1">تاريخ البدء:</label>
                                          <input class="form-control" id="start_date" name="start_date" type="date" value="{{$item->start_date}}">
                                      </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                                        <button class="btn btn-primary" type="submit">تحديث</button>

                                    </div>
                                </form>
                                </div>

                            </div>
                            </div>
                        </div>
                        <!--delete modal table -->
                        <div class="modal fade" id="deleteModalAC{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                <h5 class="modal-title" id="varyModalLabel">حذف  الحضانة </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>
                                <div class="modal-body">
                                <p>هل أنت متأكد أنك تريد حذف حضانة {{$item->name}}؟</p>
                            </div>
                            <div class="modal-footer">
                                <form action="{{ route('nurseryDeleteRecorde') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id"  value="{{$item->id}}">
                                    <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
                                </form>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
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
                        {{-- <th>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="all2">
                                <label class="custom-control-label" for="all2"></label>
                            </div>
                        </th> --}}

                        <th>الاسم</th>
                        <th>الاميل</th>
                        <th>كلمة المرور</th>
                        <th>رقم الهاتف</th>
                        <th>الباقة</th>
                        <th>تاريخ البداية</th>
                        <th>تاريخ النهاية</th>
                        <th>الحالة</th>
                        <th>حالة الدفع</th>
                        <th>اختيارات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inactiveNurserirs as $item)
                        <tr>
                            <td>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                    <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                </div>
                            </td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->password }}</td>
                            <td>{{ $item->phone_number }}</td>
                            <td>{{ $item->package?$item->package->name :'...'}}</td>
                            <td>{{ $item->start_date }}</td>
                            <td>{{ $item->end_date }}</td>
                            <td>
                                <a href="{{ route('updateStatus', ['id' => $item->id]) }}">
                                    <span class="{{ $item->status == 'active' ? 'badge badge-success' : 'badge badge-danger' }}">{{ $item->status == 'active' ? 'مفعل' : 'غير مفعل' }}</span>
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('updatepayment_status', ['id' => $item->id]) }}">
                                    <span class="{{ $item->payment_status == 'paid' ? 'badge badge-success' : 'badge badge-danger' }}">{{ $item->payment_status == 'paid' ? 'مدفوع' : 'غير مدفوع' }}</span>
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="#" data-toggle="modal" data-target="#editModalInC{{ $item->id }}"><img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="edit"></a>
                                    <a href="#" data-toggle="modal" data-target="#deleteModalInC{{ $item->id }}"><img src="{{ asset('asset/assets/images/delete.png') }}" alt="delete"></a>
                                </div>
                            </td>


                        </tr>

                        <!--edit modal table -->
                        <div class="modal fade" id="editModalInC{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                <h5 class="modal-title" id="varyModalLabel">تحديث بيانات الحضانة </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>
                                <div class="modal-body">
                                <form class="needs-validation" method="POST" action="{{ route('nurseryupdateRecorde') }}" id="updateNurseryForm">
                                    @csrf
                                    <input type="hidden" name="id"  value="{{$item->id}}">
                                    <div class="form">
                                        <div class="form-group">
                                            <label for="updateValidationCustom01" class="mb-1">الاسم:</label>
                                            <input class="form-control" id="updateValidationCustom01" name="name" value="{{$item->name}}" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom02" class="mb-1">الاميل:</label>
                                            <input class="form-control" id="updateValidationCustom02" name="email" value="{{$item->email}}" type="email">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom03" class="mb-1">كلمة المرور :</label>
                                            <input class="form-control" id="updateValidationCustom03" name="password" value="{{$item->password}}" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom04" class="mb-1">رقم الهاتف :</label>
                                            <input class="form-control" id="updateValidationCustom04" name="phone_number" value="{{$item->phone_number}}" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label for="updateValidationCustom05" class="mb-1">الباقة :</label>
                                            <select class="form-control" name="package_id" id="editRole{{ $item->id }}">
                                                @foreach ($packages as $package)
                                                    <option value="{{ $package->id }}" {{ optional($item->package)->id == $package->id ? 'selected' : '' }}>
                                                        {{ $package->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                      <div class="form-group">
                                          <label for="registration_date" class="mb-1">تاريخ البدء:</label>
                                          <input class="form-control" id="start_date" name="start_date" type="date" value="{{$item->start_date}}">
                                      </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                                        <button class="btn btn-primary" type="submit">تحديث</button>

                                    </div>
                                </form>
                                </div>

                            </div>
                            </div>
                        </div>
                        <!--delete modal table -->
                        <div class="modal fade" id="deleteModalInC{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                <h5 class="modal-title" id="varyModalLabel">حذف  الحضانة </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>
                                <div class="modal-body">
                                <p>هل أنت متأكد أنك تريد حذف حضانة {{$item->name}}؟</p>
                            </div>
                            <div class="modal-footer">
                                <form action="{{ route('nurseryDeleteRecorde') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id"  value="{{$item->id}}">
                                    <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
                                </form>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                            </div>

                            </div>
                            </div>
                        </div>

                        <!-- Modal for show package -->
                        <div class="modal fade" id="showModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">

                                    <div class="modal-body">
                                        {!!$item->description!!}
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>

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
                <div id="mycard" class="card shadow searchData"></div>
                {{ $nurserirs->links('backend.center-management.pagination') }}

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
                    url: '{{ route('nursery.filterSearch') }}',
                    data: {
                        'q': value
                    },

                    success: function(data) {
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
                    url: "{{ route('nursery.filterStatus') }}",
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

    <script>
        const selectAllCheckbox = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.checkbox');
        const deleteButton = document.getElementById('deleteSelected');

        selectAllCheckbox.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
            });
            toggleDeleteButton();
        });

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', toggleDeleteButton);
        });

        function toggleDeleteButton() {
            const anyChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);
            deleteButton.style.display = anyChecked ? 'inline-block' : 'none';
        }

        deleteButton.addEventListener('click', function() {
            const checkedIds = Array.from(checkboxes)
                .filter(checkbox => checkbox.checked)
                .map(checkbox => checkbox.id.replace('i_', ''));

            if (checkedIds.length === 0) {
                alert('No invoices selected.');
                return;
            }

            // Confirmation alert
            const confirmation = confirm(' هل انت متأكد من الحذف؟}');
            if (confirmation) {
                deleteInvoices(checkedIds);
            }
        });

        function deleteInvoices(ids) {
            // AJAX request to delete the invoices
            $.ajax({
                url: '{{ route("nursery.deleteSelected") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    ids: ids
                },
                success: function(response) {

                    location.reload();
                },
                error: function(xhr) {
                    console.error('Error:', xhr);
                    alert('An error occurred while deleting the invoices.');
                }
            });
        }
    </script>
@endsection
<style>
    table a {
        text-decoration: none !important;
    }
    table td a, table td a strong, table td p {
        color:#323C47 !important;
    }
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

    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url('{{asset('asset/assets/images/arrow-circle-right.png')}}');
        background-repeat: no-repeat;
        background-position: right center;
        padding-right: 20px;
    }
    #status,
    #rooms {
        padding: 3px 34px 3px 16px;
        border-radius: 12px;
    }
    @media (max-width: 768px) {
        .responTeachers {
            flex-direction: column;
        }
        .responTeachers .cold{
            margin-bottom: 1rem;
        }
    }
</style>

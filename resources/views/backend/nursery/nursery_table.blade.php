<div class="table-responsive">
<table class="table table-hover table-borderless text-center align-middle">
    <thead style="background: #00b4d31a;">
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
          	 <th>عدد الطلاب المسموح </th>
            <th> سجل الاشتراكات</th>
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
            <td>{{ $item->name }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->password }}</td>
            <td>{{ $item->phone_number }}</td>
            <td>{{ $item->package?$item->package->name :'...'}}</td>
          	<td><span style="display: inline-block;width: max-content;">{{ $item->start_date }}</span></td>
            <td><span style="display: inline-block;width: max-content;">{{ $item->end_date }}</span></td>
          	<td>{{ $item->students_number??'--' }}</td>
            <td><a href="{{route('nursery.subscription',$item->id)}}">السجل</a></td>
            <td>
                <a href="{{ route('updateStatus', ['id' => $item->id]) }}">
                    <span class="{{ $item->status == 'active' ? 'badge badge-success' : 'badge badge-danger' }}">{{
                        $item->status == 'active' ? 'مفعل' : 'غير مفعل' }}</span>
                </a>
            </td>
            <td>
                {{--<a href="{{ route('updatepayment_status', ['id' => $item->id]) }}">--}}
                    <a href="#">
                        <span
                            class="{{ $item->payment_status == 'paid' ? 'btn mb-2 btn-outline-success' : 'btn mb-2 btn-outline-danger' }}" style="width: max-content;">
                          {{$item->payment_status == 'paid' ? 'مدفوع' : 'غير مدفوع' }}</span>
                    </a>
            </td>
            <td>
                <div class="actions">
                    <a href="#" data-toggle="modal" data-target="#editModal{{ $item->id }}"><img
                            src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="edit"></a>
                    <a href="#" data-toggle="modal" data-target="#deleteModal{{ $item->id }}"><img
                            src="{{ asset('asset/assets/images/delete.png') }}" alt="delete"></a>
                </div>
            </td>


        </tr>

        <!--edit modal table -->
        <div class="modal fade" id="editModal{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="varyModalLabel">تحديث بيانات الحضانة </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="needs-validation" method="POST" action="{{ route('nurseryupdateRecorde') }}"
                            id="updateNurseryForm">
                            @csrf
                            <input type="hidden" name="id" value="{{$item->id}}">
                            <div class="form">
                                <div class="form-group">
                                    <label for="updateValidationCustom01" class="mb-1">الاسم:</label>
                                    <input class="form-control" id="updateValidationCustom01" name="name"
                                        value="{{$item->name}}" type="text">
                                </div>
                                <div class="form-group">
                                    <label for="updateValidationCustom02" class="mb-1">الاميل:</label>
                                    <input class="form-control" id="updateValidationCustom02" name="email"
                                        value="{{$item->email}}" type="email">
                                </div>
                                <div class="form-group">
                                    <label for="updateValidationCustom03" class="mb-1">كلمة المرور :</label>
                                    <input class="form-control" id="updateValidationCustom03" name="password"
                                        value="{{$item->password}}" type="text">
                                </div>
                                <div class="form-group">
                                    <label for="updateValidationCustom04" class="mb-1">رقم الهاتف :</label>
                                    <input class="form-control" id="updateValidationCustom04" name="phone_number"
                                        value="{{$item->phone_number}}" type="text">
                                </div>
                                <div class="form-group">
                                    <label for="updateValidationCustom05" class="mb-1">الباقة :</label>
                                    <select class="form-control" name="package_id" id="editRole{{ $item->id }}">
                                        @foreach ($packages as $package)
                                        <option value="{{ $package->id }}" {{ optional($item->package)->id ==
                                            $package->id ? 'selected' : '' }}>
                                            {{ $package->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="registration_date" class="mb-1">تاريخ البدء:</label>
                                    <input class="form-control" id="start_date" name="start_date" type="date"
                                        value="{{$item->start_date}}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="students_number" class="mb-1">عدد الطلاب اذا كان متاح  :</label>
                                <input class="form-control" id="students_number" name="students_number" type="number"
                                       value="{{$item->students_number}}">
                            </div>
                          
                          	<div class="form-group">
                                <label for="inactive_students_number" class="mb-1">عدد الطلاب غير النشط اذا كان متاح  :</label>
                                <input class="form-control" id="inactive_students_number" name="inactive_students_number" type="number"
                                       value="{{$item->inactive_students_number}}">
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
        <div class="modal fade" id="deleteModal{{$item->id}}" tabindex="-1" role="dialog"
            aria-labelledby="varyModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="varyModalLabel">حذف الحضانة </h5>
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
                            <input type="hidden" name="id" value="{{$item->id}}">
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
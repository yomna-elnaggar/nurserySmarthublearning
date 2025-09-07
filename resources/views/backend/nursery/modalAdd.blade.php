  <!-- Modal for add nurserirs -->
  <div class="modal fade" id="teacherModal" tabindex="-1" role="dialog" aria-labelledby="teacherModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="teacherModalLabel">اضافة حضانة</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('nurserySeveRecorde') }}" id="addNurseryForm">
                    @csrf
                    <div class="form-group">
                        <label for="nurseryName" class="mb-1">اسم الحضانة:</label>
                        <input class="form-control" id="nurseryName" name="name" type="text" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="mb-1">الاميل:</label>
                        <input class="form-control" id="email" name="email" type="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password" class="mb-1">كلمة المرور :</label>
                        <input class="form-control" id="password" name="password" type="password" required>
                    </div>
                    <div class="form-group">
                        <label for="phoneNumber" class="mb-1">رقم الهاتف :</label>
                        <input class="form-control" id="phoneNumber" name="phone_number" type="text" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="editGender" class="col-form-label">الباقات</label>
                        <select class="form-control" name="package_id" id="editGender" required>
                            @foreach ($packages as $item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="registration_date" class="mb-1">تاريخ البدء:</label>
                        <input class="form-control" id="start_date" name="start_date" type="date" >
                    </div>
                  	<div class="form-group">
                        <label for="students_number" class="mb-1">عدد الطلاب اذا كان متاح  :</label>
                        <input class="form-control" id="students_number" name="students_number" type="number">
                    </div>
                  	<div class="form-group">
                        <label for="inactive_students_number" class="mb-1">عدد الطلاب غير النشط اذا كان متاح  :</label>
                        <input class="form-control" id="inactive_students_number" name="inactive_students_number" type="number">
                    </div>
                    <div class="form-group">
                        <label class="col-md-12">الحالة(مفعل / غير مفعل)</label>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="active" name="status" class="custom-control-input" value="active">
                            <label class="custom-control-label" for="active">مفعل</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="inactive" name="status" class="custom-control-input" value="inactive">
                            <label class="custom-control-label" for="inactive">غير مفعل</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>حالة الدفع</label>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="paid" name="payment_status" class="custom-control-input" value="paid">
                            <label class="custom-control-label" for="paid">مدفوع</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="unpaid" name="payment_status" class="custom-control-input" value="unpaid">
                            <label class="custom-control-label" for="unpaid">غير مدفوع</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">حفظ</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

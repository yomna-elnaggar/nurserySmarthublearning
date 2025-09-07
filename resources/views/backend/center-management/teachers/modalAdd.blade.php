<!-- modal Add Teacher -->
<div class="modal fade" id="teacherModal" tabindex="-1" role="dialog" aria-labelledby="teacherModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="teacherModalLabel">
                    {{ trans('dashboard.add_teachers') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('teacherSaveRecord') }}" enctype="multipart/form-data" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="teacherName" class="col-form-label teacherName">{{ @trans('columns.name') }}</label>
                        <input type="text" name="name" class="form-control" id="teacherName"
                            placeholder="{{ @trans('columns.name') }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="gender" class="genderStudent">{{ @trans('columns.gender') }}</label>
                        <select class="form-control" name="gender" id="gender">
                            <option>--</option>
                            <option value="male">{{ @trans('columns.male') }}</option>
                            <option value="female">{{ @trans('columns.female') }}</option>
                            <option value="PreferNottosay">{{ @trans('columns.PreferNottosay') }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="date-student">{{ @trans('columns.birth_date') }}</label>
                        <div class="input-group">
                            <input type="text" name="birth_date" class="form-control drgpicker" id="date-student"
                                value="" aria-describedby="button-addon2">
                            <div class="input-group-append">
                                <div class="input-group-text" id="button-addon-date"><span
                                        class="fe fe-calendar fe-16"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="teacherName"
                            class="col-form-label teacherName">{{ @trans('columns.phone_number') }}</label>
                        <input type="text" name="phone_number" class="form-control" id="teacherName"
                            placeholder="{{ @trans('columns.phone_number') }}">
                    </div>
                  
                  	<div class="form-group">
                        <label for="teacherName"
                            class="col-form-label teacherName">{{ @trans('columns.base_salary') }}</label>
                        <input type="number" name="base_salary" class="form-control" id="base_salary"
                            placeholder="{{ @trans('columns.base_salary') }}">
                    </div>
                  
                    <div class="form-group">
                        <label for="teacherEmail"
                            class="col-form-label teacherName">{{ @trans('columns.email') }}</label>
                        <input type="email" name="email" class="form-control" id="teacherEmail"
                            placeholder="{{ @trans('columns.email') }}">
                    </div>
                    <div class="form-group">
                        <label for="teacherAddress"
                            class="col-form-label teacherAddress">{{ @trans('columns.Address') }}</label>
                        <input type="text" name="adderss" class="form-control" id="teacherAddress"
                            placeholder="{{ @trans('columns.Address') }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="status" class="statusStudent">{{ @trans('columns.status') }}</label>
                        <select class="form-control" name="status" id="status">
                            <option value="active">{{ @trans('dashboard.active') }}</option>
                            <option value="inactive">{{ @trans('dashboard.inactive') }}</option>
                            <option value="pending">{{ @trans('dashboard.pending') }}</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary"
                            data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

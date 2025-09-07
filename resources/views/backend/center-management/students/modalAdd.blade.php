<!-- modal Add Student -->
<div class="modal fade" id="studentModal" tabindex="-1" role="dialog" aria-labelledby="studentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="studentModalLabel">
                    {{ trans('dashboard.add_Kids') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{ route('kidSaveRecord') }}" id="addnurseryForm"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="studentName" class="col-form-label studentName">{{ trans('columns.name') }}</label>
                        <input type="text" name="name" class="form-control" id="studentName"
                            placeholder="{{ trans('columns.name') }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="gender" class="genderStudent">{{ trans('columns.gender') }}</label>
                        <select class="form-control" name="gender" id="gender">
                            <option>--</option>
                            <option value="male">{{ trans('columns.male') }}</option>
                            <option value="female">{{ trans('columns.female') }}</option>
                            <option value="PreferNottosay">{{ trans('columns.PreferNottosay') }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="date-student">{{ trans('columns.birth_date') }}</label>
                        <div class="input-group">
                            <input type="text" name="birth_date" class="form-control drgpicker" id="date-student"
                                value="" aria-describedby="button-addon2">
                            <div class="input-group-append">
                                <div class="input-group-text" id="button-addon-date"><span
                                        class="fe fe-calendar fe-16"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="religion" class="religionStudent">{{ @trans('columns.religion') }}</label>
                        <select class="form-control" name="religion" id="religion">
                            <option value="Islam">{{ trans('dashboard.Islam') }}</option>
                            <option value="Christianity">{{ trans('dashboard.Christianity') }}</option>
                        </select>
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

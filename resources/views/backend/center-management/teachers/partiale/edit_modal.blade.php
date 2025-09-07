<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1"
    role="dialog" aria-labelledby="editStudentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStudentModalLabel">
                    {{ trans('dashboard.Edit') }}</h5>
                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST"
                    action="{{ route('teacherUpdateRecord') }}"
                    id="editKidForm" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="id"
                        value="{{ $item->id }}" id="editKidId">

                    <div class="form-group">
                        <label for="teacherName"
                            class="col-form-label teacherName">{{ @trans('columns.name') }}</label>
                        <input type="text" name="name"
                            class="form-control" id="teacherName"
                            placeholder="{{ @trans('columns.name') }}"
                            value="{{ $item->name }}">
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
                               value="{{ \Carbon\Carbon::createFromFormat('Y-m-d', $item->birth_date)->format('m/d/Y') }}"
                                aria-describedby="button-addon2">
                            <div class="input-group-append">
                                <div class="input-group-text"
                                    id="button-addon-date"><span
                                        class="fe fe-calendar fe-16"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="teacherName"
                            class="col-form-label teacherName">{{ @trans('columns.phone_number') }}</label>
                        <input type="text" name="phone_number"
                            class="form-control" id="teacherName"
                            placeholder="{{ @trans('columns.phone_number') }}"
                            value="{{ $item->phone_number }}">
                    </div>
                  	<div class="form-group">
                        <label for="teacherName"
                            class="col-form-label teacherName">{{ @trans('columns.base_salary') }}</label>
                        <input type="number" name="base_salary" class="form-control" id="base_salary"
                            value="{{ $item->base_salary }}">
                    </div>
                    <div class="form-group">
                        <label for="teacherEmail"
                            class="col-form-label teacherName">{{ @trans('columns.email') }}</label>
                        <input type="email" name="email"
                            class="form-control" id="teacherEmail"
                            placeholder="{{ @trans('columns.email') }}"
                            value="{{ $item->email }}">
                    </div>
                    <div class="form-group">
                        <label for="teacherAddress"
                            class="col-form-label teacherAddress">{{ @trans('columns.Address') }}</label>
                        <input type="text" name="adderss"
                            class="form-control" id="teacherAddress"
                            placeholder="{{ @trans('columns.Address') }}"
                            value="{{ $item->adderss }}">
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

 <!-- modal Edit Student -->
 <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1"
    role="dialog" aria-labelledby="editStudentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStudentModalLabel">
                    {{ trans('dashboard.edit_Kid') }}</h5>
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
                            class="col-form-label">{{ trans('columns.name') }}</label>
                        <input type="text" name="name"
                            class="form-control" value="{{ $item->name }}"
                            id="editStudentName"
                            placeholder="{{ trans('columns.name') }}">
                    </div>

                    <div class="form-group mb-3">
                        <label for="editGender"
                            class="genderStudent">{{ trans('columns.gender') }}</label>
                        <select class="form-control" name="gender"
                            id="editGender">
                            <option value="{{ $item->gender }}">
                                @if ($item->gender == 'male')
                                    {{ trans('columns.male') }}
                                @elseif($item->gender == 'female')
                                    {{ trans('columns.female') }}
                                @else
                                    {{ trans('columns.PreferNottosay') }}
                                @endif
                            </option>
                            <option value="male">
                                {{ trans('columns.male') }}</option>
                            <option value="female">
                                {{ trans('columns.female') }}</option>
                            <option value="PreferNottosay">
                                {{ trans('columns.PreferNottosay') }}</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label
                            for="editDateStudent">{{ trans('columns.birth_date') }}</label>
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

                    <div class="form-group mb-3">
                        <label for="editReligion"
                            class="religionStudent">{{ trans('columns.religion') }}</label>
                            <select class="form-control" name="religion" id="religion">
                                <option value="Islam" {{ $item->religion == 'Islam' ? 'selected' : '' }}>{{ trans('dashboard.Islam') }}</option>
                                <option value="Christianity" {{ $item->religion == 'Christianity' ? 'selected' : '' }}>{{ trans('dashboard.Christianity') }}</option>
                            </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="editStatus"
                            class="statusStudent">{{ trans('columns.status') }}</label>
                        <select class="form-control" name="status"
                            id="editStatus">
                            <option value="{{ $item->status }}">
                                @if ($item->status == 'active')
                                    {{ trans('dashboard.active') }}
                                @elseif($item->status == 'inactive')
                                    {{ trans('dashboard.inactive') }}
                                @else
                                    {{ trans('dashboard.pending') }}
                                @endif
                            </option>
                            <option value="active">
                                {{ trans('dashboard.active') }}</option>
                            <option value="inactive">
                                {{ trans('dashboard.inactive') }}</option>
                            <option value="pending">
                                {{ trans('dashboard.pending') }}</option>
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

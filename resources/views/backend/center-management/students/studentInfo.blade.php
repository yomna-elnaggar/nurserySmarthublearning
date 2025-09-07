<div class="tab-pane fade active show" id="pills-stud-info" role="tabpanel" aria-labelledby="pills-stud-info-tab">
    <div class="accordion w-100" id="accordion1">
        <!--================= Collapse1 ================-->
        <div class="card shadow">
            <div class="card-header" id="heading1">
                <a role="button" href="#collapse1" data-toggle="collapse" data-target="#collapse1" aria-expanded="false"
                    aria-controls="collapse1" class="collapsed d-flex justify-content-between text-decoration-none">
                    <strong>{{ trans('columns.Basic_Information') }}</strong> <i class="fe fe-chevron-down"></i>
                </a>
            </div>
            <div id="collapse1" class="collapse show" aria-labelledby="heading1" data-parent="#accordion1"
                style="">
                <div class="card-body">
                    <div class="editbtn d-flex justify-content-end">
                        <button type="button" class="btn stylebtn" data-toggle="modal" data-target="#studentModal"
                            data-whatever="@mdo"><img src="{{ asset('asset/assets/images/edit.png') }}"
                                alt="{{ @trans('dashboard.Edit') }}"> {{ @trans('dashboard.Edit') }}</button>
                    </div>

                    <div class="formed">
                        <div class="form-group">
                            <label for="studentName"
                                class="col-form-label studentName">{{ @trans('columns.name') }}</label>
                            <input type="text" name="name" class="form-control" value="{{ $kid->name }}"
                                id="studentName" placeholder="{{ @trans('columns.name') }}" disabled>
                        </div>
                        <div class="form-group mb-3">
                            <label for="gender" class="genderStudent">{{ @trans('columns.gender') }}</label>
                            <select class="form-control" name="gender" id="gender" disabled>
                                <option value="{{ $kid->gender }}">
                                    @if ($kid->gender == 'male')
                                        {{ @trans('columns.male') }}
                                    @elseif($kid->gender == 'female')
                                        {{ @trans('columns.female') }}
                                    @else
                                        {{ @trans('columns.PreferNottosay') }}
                                    @endif
                                </option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="date-student">{{ @trans('columns.birth_date') }}</label>
                                <div class="input-group">
                                    <input type="text" name="date_of_birth" class="form-control drgpicker"
                                        id="date-student"
                                        value="{{ \Carbon\Carbon::createFromFormat('Y-m-d', $kid->birth_date)->format('m/d/Y') }}"
                                        aria-describedby="button-addon2" disabled>
                                    <div class="input-group-append">
                                        <div class="input-group-text" id="button-addon-date"><span
                                                class="fe fe-calendar fe-16"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="status" class="statusStudent">{{ @trans('columns.status') }}</label>
                                <select class="form-control" name="status" id="status" disabled>
                                    <option value="{{ $kid->status }}">
                                        @if ($kid->status == 'active')
                                            {{ @trans('dashboard.active') }}
                                        @elseif($kid->status == 'inactive')
                                            {{ @trans('dashboard.inactive') }}
                                        @else
                                            {{ @trans('dashboard.pending') }}
                                        @endif

                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="religion" class="religionStudent">{{ @trans('columns.religion') }}</label>
                            <input type="text" name="religion" class="form-control" id="editReligion"
                                value="{{ $kid->religion == 'Islam' ?  trans('dashboard.Islam') :trans('dashboard.Christianity') }}" placeholder="{{ @trans('columns.religion') }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="AddressStudent"
                                class="col-form-label AddressStudent">{{ @trans('columns.Address') }}</label>
                            <input type="text" class="form-control" name="address" id="AddressStudent"
                                value="{{ $kid->address }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="Classroom" class="classroom">{{ @trans('columns.class_room') }}</label>
                            <select class="form-control" name="classroom_id" id="Classroom" disabled>
                                <option>{{ $kid->classroom_name }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="Group">{{ trans('columns.Group') }}</label>
                            <input type="text" value="{{ $kid->groups->pluck('name')->implode(', ') }}"
                                class="form-control" id="Group" disabled>
                        </div>
                    </div>
                </div>
                <!-- modal Edit Basic in  Student Info -->
                <div class="modal fade" id="studentModal" tabindex="-1" role="dialog"
                    aria-labelledby="studentModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="studentModalLabel">
                                    {{ trans('dashboard.Edit') }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" method="POST"
                                    action="{{ route('updateBasicInformation') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $kid->id }}">
                                    <div class="form-group">
                                        <label for="studentName" class="col-form-label studentName">
                                            {{ trans('columns.name') }}</label>
                                        <input type="text" name="name" class="form-control" id="studentName"
                                            value="{{ $kid->name }}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="gender"
                                            class="genderStudent">{{ @trans('columns.gender') }}</label>
                                        <select class="form-control" name="gender" id="gender">
                                            <option value="{{ $kid->gender }}">
                                                @if ($kid->gender == 'male')
                                                    {{ @trans('columns.male') }}
                                                @elseif($kid->gender == 'female')
                                                    {{ @trans('columns.female') }}
                                                @else
                                                    {{ @trans('columns.PreferNottosay') }}
                                                @endif
                                            </option>
                                            <option value="male">{{ @trans('columns.male') }}</option>
                                            <option value="female">{{ @trans('columns.female') }}</option>
                                            <option value="PreferNottosay">{{ @trans('columns.PreferNottosay') }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="date-student">{{ @trans('columns.birth_date') }}</label>
                                            <div class="input-group">
                                                <input type="text" name="birth_date"
                                                    class="form-control drgpicker" id="date-student"
                                                    value="{{ \Carbon\Carbon::createFromFormat('Y-m-d', $kid->birth_date)->format('m/d/Y') }}"
                                                    aria-describedby="button-addon2">
                                                <div class="input-group-append">
                                                    <div class="input-group-text" id="button-addon-date"><span
                                                            class="fe fe-calendar fe-16"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="status"
                                                class="statusStudent">{{ @trans('columns.status') }}</label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="{{ $kid->status }}">
                                                    @if ($kid->status == 'active')
                                                        {{ trans('dashboard.active') }}
                                                    @elseif($kid->status == 'inactive')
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
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="religion"
                                            class="religionStudent">{{ trans('columns.religion') }}</label>
                                        {{-- <input type="text" name="religion" class="form-control" id="editReligion"
                                            value="{{ $kid->religion }}"
                                            placeholder="{{ @trans('columns.religion') }}"> --}}
                                            <select class="form-control" name="religion" id="religion">
                                                <option value="Islam" {{ $kid->religion == 'Islam' ? 'selected' : '' }}>{{ trans('dashboard.Islam') }}</option>
                                                <option value="Christianity" {{ $kid->religion == 'Christianity' ? 'selected' : '' }}>{{ trans('dashboard.Christianity') }}</option>
                                            </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="AddressStudent"
                                            class="col-form-label AddressStudent">{{ trans('columns.Address') }}</label>
                                        <input type="text" class="form-control" name="address"
                                            id="AddressStudent" value="{{ $kid->address }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="Classroom"
                                            class="classroom">{{ trans('columns.class_room') }}</label>
                                        <select class="form-control" name="classroom_id" id="Classroom">
                                            @foreach ($classrooms as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == $kid->classroom_id ? 'selected' : '' }}>
                                                    {{ $item->name }} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="Group" class="group">{{ @trans('columns.Group') }}</label>

                                        <div class="card shadow accordion" id="accordion11">
                                            <div class="card-header" id="heading2">
                                                <a role="button" href="#collapse11" data-toggle="collapse" data-target="#collapse11" aria-controls="collapse11" aria-expanded="false"
                                                    class="collapsed d-flex justify-content-between text-decoration-none">
                                                    <strong>{{ $kid->groups->pluck('name')->implode(', ') }}</strong><i
                                                        class="fe fe-chevron-down"></i>
                                                </a>
                                            </div>
                                            <div id="collapse11" class="collapse show" aria-labelledby="heading12" data-parent="#accordion11" data-parent="#accordion1" style="">
                                                <div class="card-body">
                                                    <div class="row">
                                                        @foreach ($groups as $group)
                                                            <div class="col-md-3">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" name="group[]"
                                                                        class="custom-control-input"
                                                                        id="group{{ $group->id }}"
                                                                        value="{{ $group->id }}"
                                                                        {{ $kid->groups->contains($group->id) ? 'checked' : '' }}>
                                                                    <label class="custom-control-label"
                                                                        for="group{{ $group->id }}">{{ $group->name }}</label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
            </div>
        </div>
        <!--================= Collapse2 ================-->
        <div class="card shadow">
            <div class="card-header" id="heading1">
                <a role="button" href="#collapse2" data-toggle="collapse" data-target="#collapse2"
                    aria-expanded="false" aria-controls="collapse2"
                    class="d-flex justify-content-between text-decoration-none">
                    <strong>{{ trans('columns.MedicEmInf') }}</strong> <i class="fe fe-chevron-down"></i>
                </a>
            </div>
            <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordion1">
                <div class="card-body">
                    <div class="editbtn d-flex justify-content-end">
                        <button type="button" class="btn stylebtn" data-toggle="modal"
                            data-target="#medicationModal" data-whatever="@mdo"><img
                                src="{{ asset('asset/assets/images/edit.png') }}"
                                alt="{{ @trans('dashboard.Edit') }}"> {{ @trans('dashboard.Edit') }}</button>
                    </div>

                    <div class="formed">
                        <div class="form-group mb-3">
                            <label for="blood_type" class="blood_type">
                                {{ trans('columns.Blood_Group') }}</label>
                            <select class="form-control" name="blood_type" id="blood_type" disabled>

                                <option>{{ $kid->blood_type }}</option>

                            </select>
                        </div>
                        <div class="form-group">
                            <label for="allergies"
                                class="col-form-label allergies">{{ trans('columns.Allergies') }}</label>
                            <input type="text" class="form-control" name="allergies" id="allergies"
                                value="{{ $kid->allergies }}" placeholder="---" disabled>
                        </div>
                        <div class="form-group">
                            <label for="medication"
                                class="col-form-label allergies">{{ trans('columns.Medication') }}</label>
                            <input type="text" class="form-control" name="medication" id="medication"
                                value="{{ $kid->medication }}" placeholder="---" disabled>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="emcontact"
                                    class="col-form-label emcontact">{{ trans('columns.EmergencyContact') }}</label>
                                <input type="text" class="form-control" name="name_of_emergency" id="emcontact"
                                    value="{{ $kid->name_of_emergency }}" placeholder="---" disabled>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="emcontact"
                                    class="col-form-label emcontact">{{ trans('columns.EmergencyContact') }}</label>
                                <input type="text" class="form-control" name="number_of_emergency" id="emcontact"
                                    value="{{ $kid->number_of_emergency }}" placeholder="---" disabled>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- modal Edit Medication And Emergency in  Student Info -->
                <div class="modal fade" id="medicationModal" tabindex="-1" role="dialog"
                    aria-labelledby="medicationModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="medicationModalLabel">
                                    {{ @trans('dashboard.Edit') }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" method="POST"
                                    action="{{ route('updateMedication') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $kid->id }}">
                                    <div class="form-group mb-3">
                                        <label for="blood_type" class="blood_group">
                                            {{ trans('columns.Blood_Group') }}</label>
                                        <select class="form-control" name="blood_type" id="blood_type">
                                            <option>{{ $kid->blood_type }}</option>
                                            <option>A+</option>
                                            <option>A-</option>
                                            <option>B+</option>
                                            <option>B-</option>
                                            <option>O+</option>
                                            <option>O-</option>
                                            <option>AB+</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="allergies"
                                            class="col-form-label allergies">{{ trans('columns.Allergies') }}</label>
                                        <input type="text" class="form-control" name="allergies" id="allergies"
                                            placeholder="---" value="{{ $kid->name_of_emergency }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="medication"
                                            class="col-form-label allergies">{{ trans('columns.Medication') }}</label>
                                        <input type="text" class="form-control" name="medication" id="medication"
                                            placeholder="---" value="{{ $kid->medication }}">
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="emcontact"
                                                class="col-form-label emcontact">{{ trans('columns.EmergencyContact') }}</label>
                                            <input type="text" class="form-control" name="name_of_emergency"
                                                id="emcontact" value="{{ $kid->name_of_emergency }}"
                                                placeholder="---">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="emcontact"
                                                class="col-form-label emcontact">{{ trans('columns.EmergencyContact') }}</label>
                                            <input type="text" class="form-control" name="number_of_emergency"
                                                id="emcontact" value="{{ $kid->number_of_emergency }}"
                                                placeholder="---">
                                        </div>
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
            </div>
        </div>
        <!--================= Collapse3 ================-->
        <div class="card shadow">
            <div class="card-header" id="heading1">
                <a role="button" href="#collapse3" data-toggle="collapse" data-target="#collapse3"
                    aria-expanded="false" aria-controls="collapse3"
                    class="d-flex justify-content-between text-decoration-none">
                    <strong>{{ trans('columns.ParentsInformation') }}</strong> <i class="fe fe-chevron-down"></i>
                </a>
            </div>
            <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordion1">
                <div class="card-body">
                    <div class="editbtn d-flex justify-content-end">
                        <button type="button" class="btn stylebtn" data-toggle="modal" data-target="#parentsModal"
                            data-whatever="@mdo"><img src="{{ asset('asset/assets/images/edit.png') }}"
                                alt="{{ @trans('dashboard.Edit') }}"> {{ @trans('dashboard.Edit') }}</button>
                    </div>

                    <div class="formed">
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="father_name"
                                    class="col-form-label father_name">{{ trans('columns.father') }}</label>
                                <input type="text" class="form-control" name="father_name" id="father_name"
                                    value="{{ $kid->parent ? $kid->parent->father_name : trans('columns.father') }}"
                                    disabled>
                            </div>


                            <div class="form-group col-md-6">
                                <input type="text" class="form-control" name="father_phone_number"
                                    id="phone_father" placeholder="{{ trans('columns.father_phone_number') }}"
                                    value="{{ $kid->parent ? $kid->parent->father_phone_number : trans('columns.father_phone_number') }}"
                                    disabled>
                            </div>
                            <div class="form-group col-md-6">
                                <input type="email" class="form-control" name="father_email" id="email_father"
                                    placeholder="{{ trans('columns.father_email') }}"
                                    value="{{ $kid->parent ? $kid->parent->father_email : trans('columns.father_email') }}"
                                    disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="mother_name"
                                    class="col-form-label mother_name">{{ trans('columns.mother') }}</label>
                                <input type="text" class="form-control" name="mother_name"
                                    value="{{ $kid->parent ? $kid->parent->mother_name : trans('columns.mother') }}"
                                    id="mother_name" placeholder="{{ trans('columns.mother') }}" disabled>
                            </div>
                            <div class="form-group col-md-6">
                                <input type="text" class="form-control" name="mother_phone_number"
                                    value="{{ $kid->parent ? $kid->parent->mother_phone_number : trans('columns.mother_phone_number') }}"
                                    id="mother_phone_number"
                                    placeholder="{{ trans('columns.mother_phone_number') }}" disabled>
                            </div>
                            <div class="form-group col-md-6">
                                <input type="email" class="form-control" name="mother_email"
                                    value="{{ $kid->parent ? $kid->parent->mother_email : trans('columns.mother_email') }}"
                                    id="email_mother" placeholder="{{ trans('columns.mother_email') }}" disabled>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <label for="pickup_name"
                                    class="col-form-label pickup_name">{{ trans('columns.pickup_name') }}</label>
                            </div>
                            <div class="form-group col-md-6">
                                <input type="text" class="form-control" name="pickup_name" id="pickup_name"
                                    value="{{ $kid->parent ? $kid->parent->pickup_name : trans('columns.pickup_name') }}"
                                    placeholder="{{ trans('columns.pickup_name') }}" disabled>
                            </div>
                            <div class="form-group col-md-6">
                                <input type="text" class="form-control" name="pickup_relation"
                                    id="pickup_relation"
                                    value="{{ $kid->parent ? $kid->parent->pickup_relation : trans('columns.pickup_relation') }}"
                                    placeholder="{{ trans('columns.pickup_relation') }}" disabled>
                            </div>

                            <div class="form-group col-md-6">
                                <input type="text" class="form-control" name="pickup_phone_number"
                                    id="pickup_phone_number"
                                    value="{{ $kid->parent ? $kid->parent->pickup_phone_number : trans('columns.pickup_phone_number') }}"
                                    placeholder="{{ trans('columns.pickup_phone_number') }}" disabled>
                            </div>
                            <div class="form-group col-md-6">
                                <input type="email" class="form-control" name="pickup_email" id="pickup_email"
                                    value="{{ $kid->parent ? $kid->parent->pickup_email : trans('columns.pickup_email') }}"
                                    placeholder="{{ trans('columns.pickup_email') }}" disabled>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- modal Edit Parents Info in  Student Info -->
                <div class="modal fade" id="parentsModal" tabindex="-1" role="dialog"
                    aria-labelledby="parentsModal" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="parentsModal">
                                    {{ @trans('dashboard.Edit') }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" method="POST"
                                    action="{{ route('updateParentinfo') }}">
                                    @csrf

                                    <input type="hidden" name="kid_id" value="{{$kid->id}}">

                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label for="father_name"
                                                class="col-form-label father_name">{{ trans('columns.father') }}</label>
                                            <input type="text" class="form-control" name="father_name"
                                                id="father_name" placeholder="{{ trans('columns.father') }}"
                                                value="{{ $kid->parent ? $kid->parent->father_name : null }}">
                                        </div>


                                        <div class="form-group col-md-6">
                                            <input type="text" class="form-control" name="father_phone_number"
                                                id="phone_father"
                                                placeholder="{{ trans('columns.father_phone_number') }}"
                                                value="{{ $kid->parent ? $kid->parent->father_phone_number : null }}">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input type="email" class="form-control" name="father_email"
                                                id="email_father" placeholder="{{ trans('columns.father_email') }}"
                                                value="{{ $kid->parent ? $kid->parent->father_email : null }}">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label for="mother_name"
                                                class="col-form-label mother_name">{{ trans('columns.mother') }}</label>
                                            <input type="text" class="form-control" name="mother_name"
                                                value="{{ $kid->parent ? $kid->parent->mother_name : null }}"
                                                id="mother_name" placeholder="{{ trans('columns.mother') }}">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input type="text" class="form-control" name="mother_phone_number"
                                                value="{{ $kid->parent ? $kid->parent->mother_phone_number : null }}"
                                                id="mother_phone_number"
                                                placeholder="{{ trans('columns.mother_phone_number') }}">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input type="email" class="form-control" name="mother_email"
                                                value="{{ $kid->parent ? $kid->parent->mother_email : null }}"
                                                id="email_mother" placeholder="{{ trans('columns.mother_email') }}">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="pickup_name"
                                                class="col-form-label pickup_name">{{ trans('columns.pickup_name') }}</label>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input type="text" class="form-control" name="pickup_name"
                                                id="pickup_name"
                                                value="{{ $kid->parent ? $kid->parent->pickup_name : null }}"
                                                placeholder="{{ trans('columns.pickup_name') }}">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input type="text" class="form-control" name="pickup_relation"
                                                id="pickup_relation"
                                                value="{{ $kid->parent ? $kid->parent->pickup_relation : null }}"
                                                placeholder="{{ trans('columns.pickup_relation') }}">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <input type="text" class="form-control" name="pickup_phone_number"
                                                id="pickup_phone_number"
                                                value="{{ $kid->parent ? $kid->parent->pickup_phone_number : null }}"
                                                placeholder="{{ trans('columns.pickup_phone_number') }}">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input type="email" class="form-control" name="pickup_email"
                                                id="pickup_email"
                                                value="{{ $kid->parent ? $kid->parent->pickup_email : null }}"
                                                placeholder="{{ trans('columns.pickup_email') }}">
                                        </div>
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
            </div>
        </div>
    </div>
</div>

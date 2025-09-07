<div class="tab-pane fade active show" id="pills-stud-info" role="tabpanel"
    aria-labelledby="pills-stud-info-tab">
    <div class="accordion w-100" id="accordion1">
        <!--================= Collapse1 ================-->
        <div class="card shadow border-0">
            <div class="card-body">
                <div class="editbtn d-flex justify-content-end">
                    <button type="button" class="btn stylebtn" data-toggle="modal"
                        data-target="#teacherModal" data-whatever="@mdo"><img
                            src="{{ asset('asset/assets/images/edit.png') }}"
                            alt="{{@trans('dashboard.Edit')}}"> {{@trans('dashboard.Edit')}}</button>
                </div>

                <div class="formed">
                    <div class="form-group">
                        <label for="teacherName" class="col-form-label">{{@trans('columns.name')}}</label>
                        <input type="text" value="{{$teacher->name}}" class="form-control"
                            id="teacherName" disabled>
                    </div>
                    <div class="form-group mb-3">
                        <label for="gender" class="genderStudent">{{@trans('columns.gender')}}</label>
                        <select class="form-control" name="gender" id="gender" disabled>
                            <option value="{{$teacher->gender}}">
                                @if ($teacher->gender == 'male')
                                {{@trans('columns.male')}}
                                @elseif($teacher->gender == 'female')
                                {{@trans('columns.female')}}
                                @else
                                {{@trans('columns.PreferNottosay')}}
                                @endif</option>

                        </select>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="date-student">{{@trans('columns.birth_date')}}</label>
                            <div class="input-group">
                                <input type="text" name="date_of_birth"
                                    class="form-control drgpicker" id="date-student"
                                    value="{{ \Carbon\Carbon::createFromFormat('Y-m-d', $teacher->birth_date)->format('m/d/Y') }}"
                                    aria-describedby="button-addon2" disabled>
                                <div class="input-group-append">
                                    <div class="input-group-text"
                                        id="button-addon-date"><span
                                            class="fe fe-calendar fe-16"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="status" class="statusStudent">{{@trans('columns.status')}}</label>
                            <select class="form-control" name="status"
                                id="status" disabled>
                                <option value="{{$teacher->status}}">
                                    @if ($teacher->status == 'active')
                                    {{@trans('dashboard.active')}}
                                    @elseif($teacher->status == 'inactive')
                                    {{@trans('dashboard.inactive')}}
                                    @else
                                    {{@trans('dashboard.pending')}}
                                    @endif

                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="teacherName" class="col-form-label">{{ @trans('columns.phone_number') }}</label>
                        <input type="text"  value="{{ $teacher->phone_number}}" class="form-control"
                            id="teacherName" disabled>
                    </div>
                  	<div class="form-group">
                        <label for="teacherName"
                            class="col-form-label teacherName">{{ @trans('columns.base_salary') }}</label>
                        <input type="number" name="base_salary" class="form-control" id="base_salary"
                        value="{{ $teacher->salaries->last()->net_salary ?? '' }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="teacherEmail" class="col-form-label">{{ @trans('columns.email') }}</label>
                        <input type="email" value="{{ $teacher->email}}"
                            class="form-control" id="teacherEmail" disabled>
                    </div>
                    <div class="form-group">
                        <label for="teacherAddress" class="col-form-label">{{ @trans('columns.Address') }}</label>
                        <input type="text" value="{{ $teacher->adderss}}"
                            class="form-control" id="teacherAddress" disabled>
                    </div>
                    <div class="form-group">
                        <label for="Classroom">{{ @trans('columns.class_room') }}</label>
                        <input type="text" value="{{ $teacher->classrooms->pluck('name')->implode(', ') }}" class="form-control"
                                id="Classroom" disabled>
                    </div>
                    <div class="form-group">
                        <label for="Group">{{ @trans('columns.Group') }}</label>
                        <input type="text" value="{{ $teacher->groups->pluck('name')->implode(', ') }}"
                        class="form-control" id="Group" disabled>
                    </div>
                    <div class="form-group">
                        <label for="Subjects">{{ @trans('columns.Subjects') }}</label>
                        <input type="text" value="{{ $teacher->subjects->pluck('name')->implode(', ') }}"
                                class="form-control" id="Subjects" disabled>
                    </div>
                </div>
            </div>

            <!-- modal Edit Basic in  teacher Info -->
            <div class="modal fade fadeTeacher" id="teacherModal" tabindex="-1" role="dialog"
                aria-labelledby="teacherModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="teacherModalLabel">
                                {{@trans('dashboard.Edit')}}</h5>
                            <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('teacherInfo.update', $teacher->id) }}"  method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="teacherName" class="col-form-label">{{@trans('columns.name')}}</label>
                                    <input type="text" value="{{$teacher->name}}"  name="name" class="form-control"
                                        id="teacherName">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="gender"
                                        class="genderStudent">{{@trans('columns.gender')}}</label>
                                    <select class="form-control" name="gender"
                                        id="gender">
                                        <option value="{{$teacher->gender}}">
                                            @if ($teacher->gender == 'male')
                                            {{@trans('columns.male')}}
                                            @elseif($teacher->gender == 'female')
                                            {{@trans('columns.female')}}
                                            @else
                                            {{@trans('columns.PreferNottosay')}}
                                            @endif</option>
                                        <option value="male">{{@trans('columns.male')}}</option>
                                        <option value="female">{{@trans('columns.female')}}</option>
                                        <option value="PreferNottosay">{{@trans('columns.PreferNottosay')}}</option>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="date-student">{{@trans('columns.birth_date')}}</label>
                                        <div class="input-group">
                                            <input type="text" name="birth_date"
                                                class="form-control drgpicker"
                                                id="date-student" value="{{ \Carbon\Carbon::createFromFormat('Y-m-d', $teacher->birth_date)->format('m/d/Y') }}"
                                                aria-describedby="button-addon2">
                                            <div class="input-group-append">
                                                <div class="input-group-text"
                                                    id="button-addon-date"><span
                                                        class="fe fe-calendar fe-16"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="status"
                                            class="statusStudent">{{@trans('columns.status')}}</label>
                                        <select class="form-control" name="status"
                                            id="status">
                                            <option value="{{$teacher->status}}">
                                                @if ($teacher->status == 'active')
                                                {{@trans('dashboard.active')}}
                                                @elseif($teacher->status == 'inactive')
                                                {{@trans('dashboard.inactive')}}
                                                @else
                                                {{@trans('dashboard.pending')}}
                                                @endif
                                            </option>
                                            <option value="active">{{@trans('dashboard.active')}}</option>
                                            <option value="inactive">{{@trans('dashboard.inactive')}}</option>
                                            <option value="pending">{{@trans('dashboard.pending')}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="teacherName" class="col-form-label">{{ @trans('columns.phone_number') }}</label>
                                    <input type="text" name="phone_number" value="{{ $teacher->phone_number}}" class="form-control"
                                        id="teacherName" >
                                </div>
                              	<div class="form-group">
                                    <label for="teacherName"
                                        class="col-form-label teacherName">{{ @trans('columns.base_salary') }}</label>
                                    <input type="number" name="base_salary" class="form-control" id="base_salary"
                                    value="{{ $teacher->salaries->last()->net_salary ?? '' }}">
                                </div>
                                <div class="form-group">
                                    <label for="teacherEmail" class="col-form-label">{{ @trans('columns.email') }}</label>
                                    <input type="email" name="email" value="{{ $teacher->email}}"
                                        class="form-control" id="teacherEmail" >
                                </div>
                                <div class="form-group">
                                    <label for="teacherAddress" class="col-form-label">{{ @trans('columns.Address') }}</label>
                                    <input type="text" value="{{ $teacher->adderss}}"
                                        class="form-control" id="teacherAddress" name="adderss" >
                                </div>
                                <div class="form-group">
                                    <label for="Classroom"
                                        class="classroom">{{ @trans('columns.class_room') }}</label>
                                    <!--================ collaps class room ===================-->
                                    <div class="card shadow">
                                        <div class="card-header" id="heading1">
                                            <a role="button" href="#collapse1" data-toggle="collapse" data-target="#collapse1" aria-expanded="false" aria-controls="collapse1" class="collapsed d-flex justify-content-between text-decoration-none">
                                                <strong>{{ $teacher->classrooms->pluck('name')->implode(', ') }}</strong><i class="fe fe-chevron-down"></i>
                                            </a>
                                        </div>
                                        <div id="collapse1" class="collapse" aria-labelledby="heading1"
                                            data-parent="#accordion1" style="">
                                            <div class="card-body">
                                                <div class="row">
                                                    @foreach($classrooms as $classroom)
                                                    <div class="col-md-3">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" name="class_room[]"
                                                                class="custom-control-input"
                                                                id="classRoom{{ $classroom->id }}"
                                                                value="{{ $classroom->id }}"
                                                                {{ $teacher->classrooms->contains($classroom->id) ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="classRoom{{ $classroom->id }}">{{ $classroom->name }}</label>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="Group" class="group">{{ @trans('columns.Group') }}</label>
                                    <!--================ collaps Group ===================-->
                                    <div class="card shadow">
                                        <div class="card-header" id="heading1">
                                            <a role="button" href="#collapse2" data-toggle="collapse" data-target="#collapse2" aria-expanded="false" aria-controls="collapse2" class="collapsed d-flex justify-content-between text-decoration-none">
                                                <strong>{{ $teacher->groups->pluck('name')->implode(', ') }}</strong><i class="fe fe-chevron-down"></i>
                                            </a>
                                        </div>
                                        <div id="collapse2" class="collapse" aria-labelledby="heading1"
                                            data-parent="#accordion1" style="">
                                            <div class="card-body">
                                                <div class="row">
                                                    @foreach($groups as $group)
                                                    <div class="col-md-3">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" name="group[]"
                                                                class="custom-control-input"
                                                                id="group{{ $group->id }}"
                                                                value="{{ $group->id }}"
                                                                {{ $teacher->groups->contains($group->id) ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="group{{ $group->id }}">{{ $group->name }}</label>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="Group" class="subjects">{{ @trans('columns.Subjects') }}</label>
                                    <!--================ collaps Subjects ===================-->
                                    <div class="card shadow">
                                        <div class="card-header" id="heading1">
                                            <a role="button" href="#collapse3" data-toggle="collapse" data-target="#collapse3" aria-expanded="false" aria-controls="collapse3" class="collapsed d-flex justify-content-between text-decoration-none">
                                                <strong>{{ $teacher->subjects->pluck('name')->implode(', ') }}</strong><i class="fe fe-chevron-down"></i>
                                            </a>
                                        </div>
                                        <div id="collapse3" class="collapse" aria-labelledby="heading1"
                                            data-parent="#accordion1" style="">
                                            <div class="card-body">
                                                <div class="row">
                                                    @foreach($subjects as $subject)
                                                    <div class="col-md-3">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" name="subjects[]"
                                                                class="custom-control-input"
                                                                id="subjects{{ $subject->id }}"
                                                                value="{{ $subject->id }}"
                                                                {{ $teacher->subjects->contains($subject->id) ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="subjects{{ $subject->id }}">{{ $subject->name }}</label>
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
</div>

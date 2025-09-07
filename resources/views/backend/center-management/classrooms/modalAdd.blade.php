<!-- modal Add Classrooms -->
<div class="modal fade" id="classroomModal" tabindex="-1" role="dialog" aria-labelledby="classroomModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="classroomModalLabel">
                    {{trans('dashboard.Add Classroom')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('classrooms.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="classroomName" class="col-form-label classroomName"> {{trans('dashboard.Classroom_name')}}
                            </label>
                        <input type="text" name="name" class="form-control" id="classroomName"
                            placeholder="{{trans('dashboard.Classroom_name')}}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="customFile"> {{trans('columns.image')}}</label>
                        <div class="col-md-12 p-0">
                            <input type="file" class="form-control dropify" data-height="100" name="image"
                                id="image">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="multi-select2">{{trans('columns.Subjects')}}</label>
                        <select class="form-control select2-multi" name="subjects_id[]" id="multi-select2" multiple
                            required>
                            @foreach ($subjects as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if (empty($subjects))
                        <div class="form-group" style="text-align: end;">
                            <a href="{{ route('subjects.home') }}" class="text-decoration-none btnSubjects">{{trans('dashboard.Add Subjects')}}</a>
                        </div>
                    @endif

                    <div class="form-group mb-3">
                        <label for="status" class="statusTeacher">{{trans('columns.status') }}</label>
                        <select class="form-control" name="status" id="status">
                            <option value="active">{{trans('dashboard.active') }}</option>
                            <option value="inactive">{{trans('dashboard.inactive') }}</option>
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



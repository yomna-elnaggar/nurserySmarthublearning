<!-- modal Add Subjects -->
<div class="modal fade" id="subjectsModal" tabindex="-1" role="dialog" aria-labelledby="subjectsModalLabel"
aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="subjectsModalLabel">
                {{trans('dashboard.Add Subjects') }}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="{{route('subjects.store')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="classroomName" class="col-form-label classroomName"> {{trans('dashboard.Subjects Name') }}</label>
                    <input type="text" name="name" class="form-control" id="classroomName"
                        placeholder="{{trans('dashboard.Subjects Name') }}" required>
                </div>
                {{-- <div class="form-group mb-3">
                    <label for="customFile">{{ trans('columns.image') }}</label>
                    <div class="col-md-12 p-0">
                        <input type="file" class="form-control dropify" data-height="100" name="image" id="image">
                    </div>
                </div> --}}
                <div class="form-group mb-3">
                    <label for="status" class="statusGroup">{{trans('columns.status') }}</label>
                        <select class="form-control" name="status" id="status">
                            <option value="active" @if (old('status') === 'active') selected @endif>{{trans('dashboard.active') }}
                            </option>
                            <option value="inactive" @if (old('status') === 'inactive') selected @endif>
                                {{trans('dashboard.inactive') }}</option>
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

<!-- modal Edit Subjects -->
<div class="modal fade" id="editsubjectsModal{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="editsubjectsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editsubjectsModalLabel">
                    {{trans('dashboard.Edit Subject')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{route('subjects.update', $item->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="classroomName" class="col-form-label classroomName">{{trans('dashboard.Subjects Name') }}</label>
                        <input type="text" name="name" class="form-control" id="classroomName"
                            value="{{ $item->name }}">
                    </div>
                    {{-- <div class="form-group mb-3">
                        <label for="customFile">{{ trans('columns.image') }}</label>
                        <div class="col-md-12 p-0">
                            <input type="file" class="form-control dropify" data-height="100" name="image" id="image">
                            @if(isset($item->image))
                            <img src="{{asset('storage/'. $item->image)}}" class="mt-3" width="100px"  alt="{{ $item->name }}">
                            @else
                            <img src="{{asset('upload/subject/subject.png')}}" class="mt-3" width="100px"  alt="{{ $item->name }}">
                            @endisset
                        </div>
                    </div> --}}
                    <div class="form-group mb-3">
                        <label for="status" class="statusGroup">{{trans('columns.status') }}</label>
                        <select class="form-control" name="status" id="status">
                            <option value="active" {{$item->status == 'active' ? 'selected': ''}}>{{trans('dashboard.active') }}</option>
                            <option value="inactive" {{$item->status == 'inactive' ? 'selected': ''}}> {{trans('dashboard.inactive') }}</option>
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

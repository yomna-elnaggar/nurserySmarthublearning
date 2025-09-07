<!-- modal Edit Subjects -->
<div class="modal fade" id="editCategoryModal{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCategoryModalLabel">
                    {{trans('dashboard.Edit Assessment Categoryt')}}</h5>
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
                <form action="{{route('assessments-categories.update', $item->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="classroomName" class="col-form-label classroomName">{{trans('dashboard.Category Name') }}</label>
                        <input type="text" name="name" class="form-control" id="classroomName"
                            value="{{ $item->name }}">
                    </div>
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

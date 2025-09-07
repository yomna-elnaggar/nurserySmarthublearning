@foreach ($classrooms as $key => $item)
<div class="col-md-4 mb-4">
    <div class="card shadow markE">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col">

                    <span class="h5 mb-1 d-flex justify-content-between align-items-baseline">
                        <div style="color:#2A2A2A; font-weight:600">{{$item->name}}</div>
                        <div class="actions">
                            <a href="#" data-toggle="modal" data-target="#editclassroomModalsearch{{$item->id}}"><img
                                    src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                            <a data-toggle="modal" data-target="#deleteModalsearch{{ $item->id }}"
                                data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                    alt=""></a>
                        </div>
                    </span>
                    <p class="small mb-2 textC">
                        <a href="{{route('classrooms.showKid', $item->id)}}" class="text-decoration-none">
                            {{ $item->kids?$item->kids->count():0 }} {{trans('dashboard.kids')}} </a>

                        <a href="{{route('classrooms.showTeacher', $item->id)}}" class="text-decoration-none mx-2">
                            {{ $item->teachers?$item->teachers->count():0 }} {{trans('dashboard.teachers')}} </a>
                    </p>
                    @if ($item->status == 'active')
                    <span class="badge badge-pill badge-success">{{trans('dashboard.active') }}</span>
                    @else
                    <span class="badge badge-pill badge-danger">{{trans('dashboard.inactive') }}</span>
                    @endif

                </div>

            </div>
        </div>
    </div>
</div>
@endforeach
@foreach ($classrooms as $key => $item)
<!-- modal Edit Class Room -->
<div class="modal fade" id="editclassroomModalsearch{{$item->id}}" tabindex="-1" role="dialog"
    aria-labelledby="editclassroomModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editclassroomModalLabel">
                    {{trans('dashboard.Edit Classroom')}} </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('classrooms.update', $item->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="classroomName" class="col-form-label classroomName">{{trans('dashboard.Classroom_name')}}</label>
                        <input type="text" name="name" class="form-control" id="classroomName"
                            value="{{$item->name}}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="customFile">{{trans('columns.image')}}</label>
                        <div class="col-md-12 p-0">
                            <input type="file" class="form-control dropify" data-height="100" name="image"
                                id="image">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Classroom Image" style="max-height: 100px;">
                            @endif
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="multi-select2">{{trans('columns.Subjects')}}</label>
                        <select name="subjects_id[]" id="multi-select22{{$item->id}}" class="form-control select22-multi" multiple required>
                            @foreach ($subjects as $items)
                                <option value="{{ $items->id }}" {{ in_array($items->id, $item->subjects->pluck('id')->toArray()) ? 'selected' : '' }}>
                                    {{ $items->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @if (empty($subjects) )
                        <div class="form-group" style="text-align: end;">
                            <a href="{{route('subjects.home')}}" class="text-decoration-none btnSubjects">{{trans('dashboard.Add Subjects')}}</a>
                        </div>
                    @endif

                    <div class="form-group mb-3">
                        <label for="status" class="statusTeacher">{{trans('columns.status') }}</label>
                        <select class="form-control" name="status" id="status">
                            <option value="active" {{$item->status == 'active' ? 'selected': ''}}>{{trans('dashboard.active') }}</option>
                            <option value="inactive" {{$item->status == 'inactive' ? 'selected': ''}}>{{trans('dashboard.inactive') }}</option>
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
<!--delete modal table -->
<div class="modal fade" id="deleteModalsearch{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="varyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="varyModalLabel">{{ trans('home_dashboard.Delete') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>{{trans('dashboard.sure_delete')}}</p>
            </div>
            <div class="modal-body">
                <form action="{{ route('classrooms.destroy', $item->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary"
                            data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit"
                            class="btn mb-2 btn-danger">{{ trans('home_dashboard.Delete') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Initialize Select2 after the modal -->
<script>
    $(document).ready(function() {
    $('#multi-select22{{$item->id}}').select2();
});
</script>
<style>
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        padding-left: 20px;
        color: #6c757d;
        border: 1px solid #00b4d31a;
        background-color: #00b4d31a;
        border-radius: 0.2rem;
        padding-right: 5px;
        cursor: pointer;
        float: left;
        margin-top: 3px;
        margin-left: 5px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove{
        border-right:none;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover,
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:focus{
        background-color:#00b4d31a;
    }
</style>
@endforeach

@section('links')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.1.0/dist/js/multi-select-tag.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection



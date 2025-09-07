<!-- modal Edit Class Room -->
<div class="modal fade" id="editclassroomModal{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="editclassroomModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editclassroomModalLabel">
                    {{ trans('dashboard.Edit Classroom') }} </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('classrooms.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="classroomName"
                            class="col-form-label classroomName">{{ trans('dashboard.Classroom_name') }}</label>
                        <input type="text" name="name" class="form-control" id="classroomName"
                            value="{{ $item->name }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="customFile">{{ trans('columns.image') }}</label>
                        <div class="col-md-12 p-0">
                            <input type="file" class="form-control dropify" data-height="100" name="image"
                                id="image">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Classroom Image"
                                    style="max-height: 100px;">
                            @endif
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="multi-select2">{{ trans('columns.Subjects') }}</label>
                        <select class="js-example-basic-multiple" name="subjects_id[]" multiple="multiple" required>
                            @foreach ($subjects as $items)
                                <option value="{{ $items->id }}"
                                    {{ in_array($items->id, $item->subjects->pluck('id')->toArray()) ? 'selected' : '' }}>
                                    {{ $items->name }}
                                </option>
                            @endforeach
                        </select>

                        {{-- <label for="multi-select2">{{trans('columns.Subjects')}}</label>
                    <select name="subjects_id[]" id="multi-select22" class="form-control select22-multi" multiple required>
                        @foreach ($subjects as $items)
                            <option value="{{ $items->id }}" {{ in_array($items->id, $item->subjects->pluck('id')->toArray()) ? 'selected' : '' }}>
                                {{ $items->name }}
                            </option>
                        @endforeach
                    </select> --}}
                    </div>
                    @if (empty($subjects))
                        <div class="form-group" style="text-align: end;">
                            <a href="{{ route('subjects.home') }}"
                                class="text-decoration-none btnSubjects">{{ trans('dashboard.Add Subjects') }}</a>
                        </div>
                    @endif

                    <div class="form-group mb-3">
                        <label for="status" class="statusTeacher">{{ trans('columns.status') }}</label>
                        <select class="form-control" name="status" id="status">
                            <option value="active" {{ $item->status == 'active' ? 'selected' : '' }}>
                                {{ trans('dashboard.active') }}</option>
                            <option value="inactive" {{ $item->status == 'inactive' ? 'selected' : '' }}>
                                {{ trans('dashboard.inactive') }}</option>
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
<style>
  	.select2-container .select2-selection--multiple .select2-selection__rendered{
  		display:inline-block;
  	}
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

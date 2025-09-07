<!-- modal Edit Class Room -->
<div class="modal fade" id="editgalleryModal{{$item->id}}" tabindex="-1" role="dialog"
aria-labelledby="editgalleryModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="editgalleryModalLabel">
                {{trans('dashboard.Edit')}} </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="{{route('gallery.update', $item->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group  mb-3">
                    <label for="name" class="col-form-label name">{{trans('dashboard.Gallary Name')}}</label>
                    <input type="text" name="name" class="form-control" id="name"
                        value="{{$item->name}}">
                </div>
                <div class="form-group mb-3">
                    <label for="Classroom" class="classroom">{{ @trans('columns.class_room') }}</label>
                    <select class="form-control" name="classroom_id" id="Classroom" >
                        @foreach ($classrooms as $classroom)
                            <option value="{{ $classroom->id }}"
                                {{ $classroom->id == $item->classroom_id ? 'selected' : '' }}>
                                {{ $classroom->name }} </option>
                        @endforeach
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

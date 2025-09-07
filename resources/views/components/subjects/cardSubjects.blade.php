<div class="col-md-3 mb-4 modifySubjects">
    <div class="card shadow markE">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col">
                    <span class="h5 mb-1 d-flex justify-content-between align-items-baseline">
                        <div style="color:#2A2A2A; font-weight:600">{{$item->name}}</div>
                        <div class="actions">
                            <a href="#" data-toggle="modal" data-target="#editsubjectsModalsearch{{ $item->id }}"><img
                                    src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                            <a data-toggle="modal" data-target="#deleteModalsearch{{ $item->id }}"
                                data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                    alt=""></a>
                        </div>
                    </span>

                    <p class="small text-muted mb-0 mt-2">
                        @if ($item->status == 'active')
                            <span class="badge badge-pill badge-success">{{ trans('dashboard.active') }}</span>
                        @else
                            <span class="badge badge-pill badge-danger">{{ trans('dashboard.inactive') }}</span>
                        @endif
                    </p>
                </div>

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
                <form action="{{ route('subjects.destroy', $item->id) }}" method="POST">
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


<!-- modal Edit Subjects -->
<div class="modal fade" id="editsubjectsModalsearch{{ $item->id }}" tabindex="-1" role="dialog"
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
                <form action="{{route('subjects.update', $item->id)}}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="subject" class="col-form-label subject">{{trans('dashboard.Subjects Name') }}</label>
                        <input type="text" name="name" class="form-control" id="subject"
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
                            @endif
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

@foreach ($group as $key => $item)
<div class="col-md-4 mb-4">
    <div class="card shadow markE">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col">
                    <span class="h5 mb-1 d-flex justify-content-between align-items-baseline">
                        <div style="color:#2A2A2A; font-weight:600">{{$item->name}}</div>
                        <div class="actions">
                            <a href="javascript:void(0);" data-toggle="modal"
                        data-target="#editgroupModalsearch{{ $item->id }}"><img
                            src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                    <a href="javascript:void(0);" data-toggle="modal" data-target="#deleteModalsearch{{ $item->id }}"
                        data-whatever="@mdo"><img
                            src="{{ asset('asset/assets/images/delete.png') }}" alt=""></a>
                        </div>
                    </span>
                    <p class="small mb-2 textC">
                        <a href="#" class="text-decoration-none">{{ $item->kids?$item->kids->count():0 }} {{trans('dashboard.kids')}}</a>
                    </p>
                    @if ($item->status == 'active')
                    <span class="badge badge-pill badge-success">{{trans('dashboard.active') }}</span>
                    @else
                    <span class="badge badge-pill badge-danger">{{trans('dashboard.inactive') }}</span>
                    @endif

                </div>

                <div class="col-md-12">
                    <button type="button" class="btn btn-primary editBtnGroup w-100 mt-4"
                        data-toggle="modal" data-target="#AddStudentIntoGroupModalsearch{{$item->id}}"
                        data-whatever="@mdo">{{trans('dashboard.add_Kids') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
@foreach ($group as $key => $item)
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
                <form action="{{ route('group.destroy', $item->id) }}" method="POST">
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

<!-- modal Edit Group -->
<div class="modal fade" id="editgroupModalsearch{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="editgroupModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editgroupModalLabel">
                    Edit Group</h5>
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
                <form action="{{ route('group.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="groupName" class="col-form-label groupName">{{trans('dashboard.Group Name')}}</label>
                        <input type="text" name="name" class="form-control" id="groupName"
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
                        <button type="submit"
                            class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- modal Add Student into group -->
<div class="modal fade" id="AddStudentIntoGroupModalsearch{{$item->id}}" tabindex="-1" role="dialog"
    aria-labelledby="AddStudentIntoGroupModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddStudentIntoGroupModalLabel">
                    {{ @trans('dashboard.add_Kids') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('group-kid.store', ['group_id' => $item->id]) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <select class="form-control" name="status" id="status">
                                <option>All Classrooms</option>
                            </select>
                        </div>
                        <div class="form-group col-auto">
                            <label for="searchKids" class="sr-only">Search Kids</label>
                            <input type="text" class="form-control" id="searchKids" value="" placeholder="Search Kids">
                        </div>

                    </div>
                    <div  class="row p-4">
                        @foreach ($Kids as $kid)
                        <div class="col-md-3 mb-3 custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" name="kids[]" value="{{ $kid->id }}"
                                id="customCheck{{ $item->id }}{{ $kid->id }}" {{ $item->kids->contains($kid->id) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="customCheck{{ $item->id }}{{ $kid->id }}">{{ $kid->name }}</label>
                        </div>
                        @endforeach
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
@endforeach
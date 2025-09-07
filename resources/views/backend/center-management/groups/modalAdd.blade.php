<!-- modal Add Group -->
<div class="modal fade" id="groupModal" tabindex="-1" role="dialog" aria-labelledby="groupModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="groupModalLabel">
                    {{trans('dashboard.Add Group')}}</h5>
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
                <form action="{{ route('group.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="groupName" class="col-form-label groupName">{{trans('dashboard.Group Name')}}</label>
                        <input type="text" name="name" class="form-control" id="groupName"
                            placeholder="{{trans('dashboard.Group Name')}}" required>
                    </div>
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
                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

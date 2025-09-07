@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col">
                        <!-- Title can go here if needed -->
                    </div>
                    <div class="col-md-12">
                        <h5>
                            {{ trans('dashboard.edit_role') }}
                        </h5>
                    </div>
                </div>

                <form id="edit-role-form" autocomplete="off" class="needs-validation" method="POST" action="{{ route('roles.update', $role->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="container my-4">
                        <div class="row my-4">
                            <div class="col-lg-6">
                                <div class="form-input d-flex flex-column">
                                    <label class="mb-2" for="name">{{ trans('columns.name') }} <span style="color: red;">*</span></label>
                                    <input name="name" class="form-control" type="text" placeholder="{{ trans('columns.name') }}" value="{{ old('name', $role->name) }}" required />
                                </div>
                            </div>
                        </div>

                        <div class="row my-4">
                            @foreach ($filteredPermissions as $category => $actions)
                            <div class="col-lg-3">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5>{{ $category }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="list-group">
                                            @foreach ($actions as $action)
                                            <div class="form-check mb-2">
                                                <input type="checkbox" id="{{ $category }}-{{ $action }}" name="permissions[]" value="{{ $action }}" class="form-check-input" {{ $role->hasPermissionTo($action) ? 'checked' : '' }}>
                                                <label for="{{ $category }}-{{ $action }}" class="form-check-label">
                                                    {{ ucfirst(str_replace('_', ' ', $action)) }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-end my-2">
                        <button class="cancel-btn btn btn-secondary mx-3" type="button">{{ trans('home_dashboard.Cancel') }}</button>
                        <button class="add-user-btn loader-btn btn btn-primary" type="submit">{{ trans('home_dashboard.Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

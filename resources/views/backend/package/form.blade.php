@extends('backend.layout.layout')

@section('content')
<div class="container-fluid">
    <form action="{{ isset($package) ? route('package.update', $package->id) : route('package.store') }}"
          method="POST" id="roles-form">
        @csrf
        @if(isset($package))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="editTeacherName" class="col-form-label">الاسم</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="editTeacherName"
                   value="{{ isset($package) ? $package->name : '' }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="no_day" class="col-form-label">عدد الايام</label>
            <input type="number" name="no_day" class="form-control @error('no_day') is-invalid @enderror" id="no_day"
                   value="{{ isset($package) ? $package->no_day : '' }}">
            @error('no_day')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="price" class="col-form-label">السعر</label>
            <input type="text" name="price" class="form-control @error('price') is-invalid @enderror" id="price"
                   value="{{ isset($package) ? $package->price : '' }}">
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description" class="col-form-label">الوصف</label>
            <textarea name="description" class="form-control summernote" id="description">{{ isset($package) ? $package->description : '' }}</textarea>
        </div>

        <div class="form-group my-3">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="selectAllGlobal">
                <label class="form-check-label" for="selectAllGlobal">تحديد الكل</label>
            </div>
        </div>

        {{-- Validation Error for Permissions --}}
        @if ($errors->has('permissions'))
            <div class="text-danger mb-2">
                {{ $errors->first('permissions') }}
            </div>
        @endif

        <div class="row my-4">
            @foreach ($permissions as $category => $actions)
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">{{ $category }}</h5>
                        <div>
                            <input type="checkbox" id="selectAll-{{ $category }}" class="form-check-input select-all-category" data-category="{{ $category }}">
                            <label for="selectAll-{{ $category }}" class="form-check-label"></label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            @foreach ($actions as $action)
                            <div class="form-check mb-2">
                                <input type="checkbox" id="{{ $category }}-{{ $action }}" name="permissions[]"
                                       value="{{ $action }}"
                                       class="form-check-input permission-checkbox"
                                       data-category="{{ $category }}"
                                       {{ isset($package) && $package->permissions->pluck('name')->contains($action) ? 'checked' : '' }}>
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

        <div class="d-flex align-items-center justify-content-end my-2">
            <a class="cancel-btn btn btn-secondary mx-3" href="{{ route('package.index') }}">{{ trans('home_dashboard.Cancel') }}</a>
            <button class="add-user-btn loader-btn btn btn-primary" type="submit">{{ trans('home_dashboard.Save') }}</button>
        </div>
    </form>
</div>
@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const categoryCheckboxes = document.querySelectorAll('.select-all-category');
        const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');
        const globalCheckbox = document.getElementById('selectAllGlobal');

        // Per category select all
        categoryCheckboxes.forEach(categoryCheckbox => {
            categoryCheckbox.addEventListener('change', function () {
                const category = this.getAttribute('data-category');
                const relatedPermissions = document.querySelectorAll(`.permission-checkbox[data-category="${category}"]`);
                relatedPermissions.forEach(permission => {
                    permission.checked = this.checked;
                });
                updateGlobalCheckbox();
            });
        });

        // Individual permissions logic
        permissionCheckboxes.forEach(permissionCheckbox => {
            permissionCheckbox.addEventListener('change', function () {
                const category = this.getAttribute('data-category');
                const categoryCheckbox = document.querySelector(`#selectAll-${category}`);
                const relatedPermissions = document.querySelectorAll(`.permission-checkbox[data-category="${category}"]`);
                const allChecked = Array.from(relatedPermissions).every(p => p.checked);
                categoryCheckbox.checked = allChecked;
                updateGlobalCheckbox();
            });
        });

        // Global select all
        globalCheckbox.addEventListener('change', function () {
            const allPermissions = document.querySelectorAll('.permission-checkbox');
            allPermissions.forEach(p => p.checked = this.checked);

            document.querySelectorAll('.select-all-category').forEach(c => c.checked = this.checked);
        });

        function updateGlobalCheckbox() {
            const allPermissions = document.querySelectorAll('.permission-checkbox');
            const allChecked = Array.from(allPermissions).every(p => p.checked);
            globalCheckbox.checked = allChecked;
        }
    });
</script>
@endsection

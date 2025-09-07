@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col">

                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#teacherModal">
                            {{ trans('dashboard.add_supplier') }}
                        </button>

                        <button type="button" id="deleteSelected" class="btn btn-danger" style="display: none; margin-left: 10px;">
                            {{ trans('invoice.DeleteSelected') }}
                        </button>

                    </div>
                </div>


                 <!-- Modal for add supplier -->
                <div class="modal fade" id="teacherModal" tabindex="-1" role="dialog" aria-labelledby="teacherModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="teacherModalLabel">{{ trans('dashboard.add_supplier') }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="{{ route('supplier.store') }}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="form-group">
                                        <label for="editTeacherName" class="col-form-label">{{ trans('columns.name') }}</label>
                                        <input type="text" name="name" class="form-control" id="editTeacherName" value="" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="editPhoneNumber" class="col-form-label">{{ trans('columns.phone_number') }}</label>
                                        <input type="text" name="phone" class="form-control" id="editPhoneNumber" value="">
                                    </div>

                                    <div class="form-group">
                                        <label for="editTeacherEmail" class="col-form-label">{{ trans('columns.address') }}</label>
                                        <input type="text" name="address" class="form-control" id="editTeacherEmail" value="">
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                        <button type="submit" class="btn btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- supplier Table -->
                <div class="card shadow allData">
                    <div class="card-bodyy">
                        <div class="tab-content mb-1" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-all" role="tabpanel" aria-labelledby="pills-all-tab">
                                <table class="table table-borderless table-hover">
                                    <thead style="background: #00b4d31a;">
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="selectAll">
                                                    <label class="custom-control-label" for="selectAll"></label>
                                                </div>
                                            </th>
                                            <th>{{ trans('columns.name') }}</th>
                                            <th>{{ trans('columns.phone_number') }}</th>
                                            <th>{{ trans('columns.address') }}</th>
                                            <th>{{ trans('columns.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($suppliers as $item)
                                            <tr>
                                                <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                                        <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="row d-flex align-items-baseline">
                                                        <p class="mb-0 text-muted"><strong>{{ $item->name }}</strong></p>
                                                    </div>
                                                </td>
                                                <td>{{ $item->phone }}</td>
                                                <td>{{ $item->address }}</td>
                                                <td>
                                                    <div class="actions">
                                                        <a href="#" data-toggle="modal" data-target="#editModal{{ $item->id }}"><img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                                                        <a href="#" data-toggle="modal" data-target="#deleteModal{{ $item->id }}"><img src="{{ asset('asset/assets/images/delete.png') }}" alt=""></a>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Modal for Editing supplier -->
                                            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel">{{ trans('dashboard.edit_supplier') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form method="POST" action="{{ route('supplier.update', $item->id) }}" enctype="multipart/form-data">
                                                                @csrf
                                                                @method('PUT')

                                                                <div class="form-group">
                                                                    <label for="editName{{ $item->id }}" class="col-form-label">{{ trans('columns.name') }}</label>
                                                                    <input type="text" name="name" class="form-control" id="editName{{ $item->id }}" value="{{ $item->name }}" required>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="editPhoneNumber{{ $item->id }}" class="col-form-label">{{ trans('columns.phone_number') }}</label>
                                                                    <input type="text" name="phone" class="form-control" id="editPhoneNumber{{ $item->id }}" value="{{ $item->phone }}">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="editEmail{{ $item->id }}" class="col-form-label">{{ trans('columns.address') }}</label>
                                                                    <input type="text" name="address" class="form-control" id="editEmail{{ $item->id }}" value="{{ $item->address }}">
                                                                </div>

                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                                    <button type="submit" class="btn btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Modal for Deleting supplier -->
                                            <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="deleteModalLabel">{{trans('dashboard.sure_delete')}}</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>{{trans('dashboard.sure_delete')}}</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                            <form method="POST" action="{{ route('supplier.destroy', $item->id) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">{{ trans('home_dashboard.Delete') }}</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                {{ $suppliers->links('backend.center-management.pagination') }}
            </div>
        </div>
    </div>
@endsection
@section('script')
<script>
    const selectAllCheckbox = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.checkbox');
    const deleteButton = document.getElementById('deleteSelected');

    selectAllCheckbox.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
        toggleDeleteButton();
    });

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', toggleDeleteButton);
    });

    function toggleDeleteButton() {
        const anyChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);
        deleteButton.style.display = anyChecked ? 'inline-block' : 'none';
    }

    deleteButton.addEventListener('click', function() {
        const checkedIds = Array.from(checkboxes)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.id.replace('i_', ''));

        if (checkedIds.length === 0) {
            alert('No invoices selected.');
            return;
        }

        // Confirmation alert
        const confirmation = confirm('{{ __("dashboard.sure_delete") }}');
        if (confirmation) {
            deleteInvoices(checkedIds);
        }
    });

    function deleteInvoices(ids) {
        // AJAX request to delete the invoices
        $.ajax({
            url: '{{ route("supplier.deleteSelected") }}', // Update with the correct route
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}', // CSRF token
                ids: ids
            },
            success: function(response) {
                // Reload the page or remove the deleted rows from the table
                location.reload();
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                alert('An error occurred while deleting the invoices.');
            }
        });
    }
</script>
@endsection

@extends('backend.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 p-0">
                <div class="row align-items-center my-4">
                    <div class="col"></div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#leavesType"
                            data-whatever="@mdo">{{ trans('columns.addleavesType') }}
                        </button>
                        <button type="button" id="deleteSelected" class="btn btn-danger" style="display: none; margin-left: 10px;">
                            {{ trans('invoice.DeleteSelected') }}
                        </button>

                    </div>
                </div>

                <!-- modal Add Leave Type-->
                <div class="modal fade" id="leavesType" tabindex="-1" role="dialog" aria-labelledby="leavesTypeLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="leavesTypeLabel">{{ trans('columns.addleavesType') }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" method="POST" action="{{route('leaveType.store')}}" id="addLeaveTypeForm"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group">
                                        <label for="name" class="col-form-label name">{{ trans('columns.name') }}</label>
                                        <input type="text" name="name" class="form-control" id="name" placeholder="{{ trans('columns.name') }}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="type" class="itemInvoice">{{ trans('columns.status') }}</label>
                                        <select class="form-control" name="type" id="type">
                                            <option value="Free">{{ trans('columns.Free') }}</option>
                                            <option value="NotFree">{{ trans('columns.NotFree') }}</option>
                                        </select>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="card shadow allData">
                    <div class="card-bodyy">
                        <table class="table table-borderless table-hover">
                            <thead style="background: #00b4d31a;">
                                <tr>
                                    <th>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="selectAll">
                                            <label class="custom-control-label" for="selectAll"></label>
                                        </div>
                                    </th>
                                    <th>{{ trans('invoice.name') }}</th>
                                    <th>{{ trans('columns.status') }}</th>
                                    <th>{{ trans('invoice.Date') }}</th>
                                    <th>{{ trans('columns.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($leaves as $item)
                                    <tr>
                                        <td> 
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                                <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="mb-0 text-muted"><strong>{{ $item->name }}</strong></p>
                                        </td>
                                        <td>{{ trans('columns.'.$item->type) }}</td>
                                        <td>{{ $item->created_at }}</td>
                                        <td>
                                            <div class="actions">
                                                <a href="#" data-toggle="modal" data-target="#editModal{{ $item->id }}">
                                                    <img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="">
                                                </a>
                                                <a data-toggle="modal" data-target="#deleteModal{{ $item->id }}" href="javascript:void(0);">
                                                    <img src="{{ asset('asset/assets/images/delete.png') }}" alt="">
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel{{ $item->id }}">{{ trans('columns.editleavesType') }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form method="POST" action="{{ route('leaveType.update', $item->id) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="form-group">
                                                            <label for="name_{{ $item->id }}" class="col-form-label">{{ trans('columns.name') }}</label>
                                                            <input type="text" name="name" class="form-control" id="name_{{ $item->id }}" value="{{ $item->name }}">
                                                        </div>
                                                        <div class="form-group mb-3">
                                                            <label for="type_{{ $item->id }}" class="itemInvoice">{{ trans('columns.status') }}</label>
                                                            <select class="form-control" name="type" id="type_{{ $item->id }}">
                                                                <option value="Free" @if($item->type == 'Free') selected @endif>{{ trans('columns.Free') }}</option>
                                                                <option value="NotFree" @if($item->type == 'NotFree') selected @endif>{{ trans('columns.NotFree') }}</option>
                                                            </select>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                            <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteModalLabel{{ $item->id }}">{{trans('dashboard.sure_delete')}}</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>{{trans('dashboard.sure_delete')}}</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                    <form method="POST" action="{{ route('leaveType.destroy', $item->id) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn mb-2 btn-danger">{{ trans('home_dashboard.Delete') }}</button>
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
                {{ $leaves->links('backend.center-management.pagination') }}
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
            url: '{{ route("leaveType.deleteSelected") }}', // Update with the correct route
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

@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col">

                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary"
                        {{-- data-toggle="modal" data-target="#teacherModal" --}}
                        >
                          <a href="{{ route('package.create') }}" style="color:#fff;text-decoration:none"> اضافة باقة
                          </a>
                        </button>

                        <button type="button" id="deleteSelected" class="btn btn-danger" style="display: none; margin-left: 10px;">
                           حذف المحدد
                        </button>

                    </div>
                </div>

                <!-- package Table -->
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
                                            <th>الاسم</th>
                                            <th>عدد الايام</th>
                                            <th>السعر</th>
                                            <th>الوصف</th>
                                         <!--   <th>الأذونات</th> -->
                                            <th>اجراء</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($packages as $item)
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
                                                <td>{{ $item->no_day }}</td>
                                                <td>{{ $item->price }}</td>
                                           
                                                <td><a href="#" data-toggle="modal" data-target="#showModal{{ $item->id }}">عرض</a></td>
                                                  <!-- <td><a href="{{route('package.permissions',$item->id) }}">الأذونات</a></td>
 													-->
                                                <td>
                                                    <div class="actions">
                                                        <a href="{{ route('package.edit', $item->id) }}"><img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="edit"></a>
                                                        <a href="#" data-toggle="modal" data-target="#deleteModal{{ $item->id }}"><img src="{{ asset('asset/assets/images/delete.png') }}" alt="delete"></a>
                                                    </div>
                                                </td>


                                            </tr>

                                            <!-- Modal for Editing package -->
                                            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel{{ $item->id }}">Edit Package</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form method="POST" action="{{ route('package.update', $item->id) }}">
                                                                @csrf
                                                                @method('PUT')

                                                                <div class="form-group">
                                                                    <label for="editName{{ $item->id }}" class="col-form-label">الاسم</label>
                                                                    <input type="text" name="name" class="form-control" id="editName{{ $item->id }}" value="{{ $item->name }}">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="editNoDay{{ $item->id }}" class="col-form-label">عدد الايام</label>
                                                                    <input type="number" name="no_day" class="form-control" id="editNoDay{{ $item->id }}" value="{{ $item->no_day }}">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="editPrice{{ $item->id }}" class="col-form-label">السعر</label>
                                                                    <input type="text" name="price" class="form-control" id="editPrice{{ $item->id }}" value="{{ $item->price }}">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="price" class="col-form-label">الوصف</label>
                                                                    <textarea name="description" class="form-control summernote" id="description">{!!$item->description!!}</textarea>
                                                                </div>

                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                                                                    <button type="submit" class="btn btn-primary">حفظ</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Modal for Deleting package -->
                                            <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="deleteModalLabel{{ $item->id }}">Are you sure?</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            هل انت متأكد من الحذف؟
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                                                            <form method="POST" action="{{ route('package.destroy', $item->id) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">حذف</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Modal for show package -->
                                            <div class="modal fade" id="showModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">

                                                        <div class="modal-body">
                                                            {!!$item->description  ??' لا يوجد وصف' !!} 
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>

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
        const confirmation = confirm(' هل انت متأكد من الحذف؟}');
        if (confirmation) {
            deleteInvoices(checkedIds);
        }
    });

    function deleteInvoices(ids) {
        // AJAX request to delete the invoices
        $.ajax({
            url: '{{ route("package.deleteSelected") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                ids: ids
            },
            success: function(response) {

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

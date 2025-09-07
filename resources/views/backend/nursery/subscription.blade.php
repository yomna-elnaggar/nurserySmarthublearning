@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col">

                    </div>
                    @if (Auth::guard('superAdmin')->check())
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#teacherModal">
                           تجديد الاشتراك
                        </button>

                        <button type="button" id="deleteSelected" class="btn btn-danger" style="display: none; margin-left: 10px;">
                           حذف المحدد
                        </button>

                    </div>
                    @endif
                </div>

                <!-- Modal for add subsc -->
                <div class="modal fade" id="teacherModal" tabindex="-1" role="dialog" aria-labelledby="teacherModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="teacherModalLabel">تجديد الاشتراك </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="{{ route('nursery.addSubscription') }}" id="addNurseryForm">
                                    @csrf
                                    <input type="hidden" name="nursery_id"  value="{{$nursery->id}}">
                                    <div class="form-group mb-3">
                                        <label for="editGender" class="col-form-label">الباقات</label>
                                        <select class="form-control" name="package_id" id="editGender">
                                            @foreach ($packages as $item)
                                            <option value="{{$item->id}}">{{$item->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>حالة الدفع</label>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="paid" name="payment_status" class="custom-control-input" value="paid">
                                            <label class="custom-control-label" for="paid">مدفوع</label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="unpaid" name="payment_status" class="custom-control-input" value="unpaid">
                                            <label class="custom-control-label" for="unpaid">غير مدفوع</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="price" class="col-form-label">ملاحظات</label>
                                        <textarea name="description" class="form-control summernote" id="description">{!!$item->description!!}</textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">حفظ</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- nurserirs Table -->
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
                                            <th>{{trans('dashboard.package')}}</th>
                                            <th>{{trans('dashboard.start_date')}}</th>
                                            <th>{{trans('dashboard.end_date')}}</th>
                                            <th>{{trans('dashboard.notes')}}</th>
                                            <th>{{trans('dashboard.status')}}</th>
                                            <th>{{trans('dashboard.contract')}}</th>
                                          	@if (Auth::guard('admin')->check())
                                          	<th>{{trans('dashboard.download_contract')}}</th>
                                          	@endif
                                            @if (Auth::guard('superAdmin')->check())
                                            <th>اختيارات</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($subscriptions as $item)
                                            <tr>
                                                <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                                        <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                                    </div>
                                                </td>
                                                <td>{{ $item->package->name }}</td>
                                                <td>{{ $item->S_Date }}</td>
                                                <td>{{ $item->E_Date }}</td>
                                                <td>{!! $item->description !!}</td>
                                                <td>{{ $item->status }}</td>
                                                <td>
                                                    <a href="{{ Auth::guard('superAdmin')->check() ? route('nursery.sub.contract', $item->id) : route('subscription.contract', $item->id) }}" target="_blank">عرض العقد</a>
                                                </td>
                                              	@if (Auth::guard('admin')->check())
                                              	<td>
                                              		@if($item->contract)
                                                        
                                                        <a href="{{ route('nursery.downloadContractPdf', $item->id) }}" class="btn" style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;">
                                                            
                                                          <span class="fe fe-download fe-16 mr-2"></span>{{trans('dashboard.download')}}
                                                  		</a>
                                                  		
                                                    @endif
                                              	</td>
												@endif

                                                @if (Auth::guard('superAdmin')->check())
                                                <td>
                                                    @if($item->status == 'notFinished')
                                                    <div class="actions">
                                                        <a href="#" data-toggle="modal" data-target="#deleteModal{{ $item->id }}">انهاءالاشتراك</a>
                                                    </div>
                                                    @endif
                                                </td>
                                                @endif



                                            </tr>

                                            <!--delete modal table -->
                                            <div class="modal fade" id="deleteModal{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                    <h5 class="modal-title" id="varyModalLabel">انهاءاشتراك الحضانة </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                    </div>
                                                    <div class="modal-body">
                                                    <p>هل أنت متأكد من انهاءاشتراك الحضانة ؟</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <form action="{{ route('nursery.subFinish') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="id"  value="{{$item->id}}">
                                                        <input type="hidden" name="nursery_id"  value="{{$nursery->id}}">
                                                        <button type="submit" class="btn btn-danger"> انهاء</button>
                                                    </form>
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
{{-- <script>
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
            url: '{{ route("nursery.deleteSelected") }}',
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
</script> --}}
@endsection

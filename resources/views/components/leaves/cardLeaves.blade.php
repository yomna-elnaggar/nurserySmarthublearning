<div class="card-body">
    <div class="tab-content mb-1" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-all" role="tabpanel"
            aria-labelledby="pills-all-tab">
            <table class="table table-borderless table-hover">
                <thead>
                    <tr>
                        <th>{{ @trans('dashboard.teachers') }}</th>
                        <th>{{ @trans('dashboard.Permission details') }}</th>
                        <th>{{ @trans('dashboard.date_from') }}</th>
                        <th>{{ @trans('dashboard.date_to') }}</th>
                        <th>{{ @trans('columns.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td>
                                <div class="avatar avatar-sm">
                                    <img src="{{ url($item->teacher_image) }}" alt="image"
                                        class="avatar-img rounded-circle">
                                    <a href="{{ route('kidProfile', $item->teacher_id) }}"><strong>{{ $item->teacher_name }}</strong>
                                    </a>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 text-muted">{{ $item->leave_name }}</p>
                            </td>
                            <td>
                                <p class="mb-0 text-muted"><a href="#"
                                        class="text-muted">{{ $item->date_from }}</a></p>
                            </td>
                            <td>
                                <p class="mb-0 text-muted"><a href="#"
                                        class="text-muted">{{ $item->date_to }}</a></p>
                            </td>

                            @if ($item->action == 'Approved')
                                <td class="DataApp">
                                    <div class="d-flex justify-content-start pr-0">
                                        <p class="small parag present mb-0">
                                            <a class="text-decoration-none">{{trans('dashboard.Approved')}}</a>
                                        </p>
                                    </div>
                                </td>
                            @elseif($item->action == 'Rejected')
                                <td class="DataRej">
                                    <div class="d-flex justify-content-start pr-0">
                                        <p class="small parag rejec mb-0">
                                            <a class="text-decoration-none">{{trans('dashboard.Rejected')}}</a>
                                        </p>
                                    </div>
                                </td>
                            @else
                                <td class="DataTd">
                                    <div class="d-flex justify-content-start pr-0">
                                        <p class="small parag appr mb-0 mr-2">
                                            <a href="javascript:void(0);"
                                                class="text-decoration-none approve-link"
                                                data-id="{{ $item->id }}">{{trans('dashboard.Approve')}}</a>
                                        </p>
                                        <p class="small parag appr cancell mb-0">
                                            <a href="javascript:void(0);"
                                                class="text-decoration-none rejected-link"
                                                data-id="{{ $item->id }}"><i
                                                    class="fe fe-x"></i></a>
                                        </p>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>


 <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('.approve-link').on('click', function() {
                var leaveId = $(this).data('id');
                console.log(leaveId);

                $.ajax({
                    url: '{{ route('approveLeave') }}',
                    type: 'POST',
                    data: {
                        id: leaveId
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            var row = $('a[data-id="' + leaveId + '"]').closest('tr');
                            row.find('.DataTd').hide();
                            row.find('.DataApp').show();
                            window.location.reload();
                            toastr.success('Leave approved successfully!');
                        } else {
                            alert('Error approving leave.');
                            toastr.error('Error approving leave.');
                        }
                    }
                });
            });
            $('.rejected-link').on('click', function() {
                var rejId = $(this).data('id');
                console.log(rejId);
                $.ajax({
                    url: '{{ route('rejectLeave') }}',
                    type: 'POST',
                    data: {
                        id: rejId
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            var row = $('a[data-id="' + rejId + '"]').closest('tr');
                            row.find('.DataTd').hide();
                            row.find('.DataRej').show();
                            window.location.reload();
                            toastr.success('Leave approved successfully!');
                        } else {
                            alert('Error approving leave.');
                        }
                    }
                });
            });
        });
    </script>

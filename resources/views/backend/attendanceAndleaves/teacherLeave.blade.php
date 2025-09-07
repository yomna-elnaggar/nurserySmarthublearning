@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col mx-2">
                        <form class="form">
                            <div class="form-row row">
                                <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">Search</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="Search">
                                </div>

                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <a href="{{route('teachersLeave.export')}}" class="btn"
                            style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;"><span
                            class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}
                        </a>
                    </div>
                </div>

                <!-- table -->
                <div class="card shadow allData">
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
                                        @foreach ($teacherLeaves as $item)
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
                </div>
                <div id="mycard" class="card shadow searchData"></div>
                 {{ $teacherLeaves->links('backend.center-management.pagination') }}
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection

@section('script')
    {{-- Filter Live Search --}}
    <script type="text/javascript">
        $(document).ready(function() {
            $(window).keydown(function(event) {
                if (event.keyCode == 13) {
                    event.preventDefault();
                    return false;
                }
            });
            $('#search').on('keyup', function() {
                var value = $(this).val();
                if (value) {
                    $('.allData').hide();
                    $('.searchData').show();
                } else {
                    $('.allData').show();
                    $('.searchData').hide();
                }
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "get",
                    url: "{{ route('search.leave') }}",
                    data: {
                        'q': value
                    },

                    success: function(data) {
                        console.log(data);
                        $('#mycard').html(data);
                    }
                });
            });
        });
    </script>


    {{-- Approve And Rejected by using Ajax --}}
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
@endsection
<style>
    .card_filter {
        background-color: transparent !important;
        border: 0 !important;

    }

    table .appr {
        border: 1px solid #DCDCDC;
        color: #2A2A2A;
    }

    table .cancell {
        width: 32px !important;
        height: 32px;
        display: flex;
        justify-content: center;
    }

    table .cancell i {
        font-size: 19px
    }

    table .present {
        background: #31d0aa21;
        color: #31D0AA;
    }

    table .rejec {
        background: #ffe1e1;
        color: #DA1414 !important;
    }

    table .parag {
        font-weight: 500;
        text-align: center;
        border-radius: 31px;
        width: fit-content;
        padding: 4px 10px 4px 10px;
    }
    #search {
    padding: 16px;
    border-radius: 12px;
    margin-left: 8px;
    color: #7A7A7A;
}
</style>

@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4 responTop">
                    <div class="col">
                        <form method="GET" class="form">
                            <div class="form-row row mx-2">
                                <div class="form-group col-auto my-0 pl-0">
                                    <label for="search" class="sr-only">{{ trans('columns.search') }}</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="{{ trans('columns.search') }}">
                                </div>
                                <div class="form-group col-auto my-0">
                                    <select class="form-control mx-1"
                                        style="font-weight: 600;
                                        color: #7A7A7A;"
                                        name="rooms" id="rooms">
                                        <option value="">{{ trans('columns.class_room') }}</option>
                                        @foreach ($classrooms as $row)
                                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group mx-3">
                                    <input class="form-control" style="border-radius: 12px;" id="date" type="date"
                                        value="{{ $now }}" name="date">
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto pr-0">
                        <a href="#" id="exportBtn" class="btn"
                           style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF;">
                           <span class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}
                        </a>
                      <button type="button" id="deleteSelected" class="btn btn-danger" style="display: none; margin-left: 10px;">
                            {{ trans('invoice.DeleteSelected') }}
                        </button>
                    </div>
                </div>
                <div class="row rowData">
                    <div class="col-md-3 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <small class=" mb-1 d-flex align-items-center">
                                            <img src="{{ asset('asset/assets/images/group.png') }}" class="mr-2"
                                                alt="{{ trans('dashboard.kids') }}">
                                            {{ trans('dashboard.Students') }}
                                        </small>
                                        <div class="mt-3">
                                            <h3 class="card-title mb-0">{{ $kids }}</h3>

                                        </div>
                                    </div>
                                    <div class="col-4 text-right">
                                        <span class="sparkline inlineline"></span>
                                    </div>
                                </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div> <!-- /. card -->
                    </div> <!-- /. col -->
                    <div class="col-md-3 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <small class=" mb-1 d-flex align-items-center">
                                            <img src="{{ asset('asset/assets/images/book.png') }}" class="mr-2"
                                                alt="Teachers">
                                            {{ trans('dashboard.Teachers') }}
                                        </small>
                                        <div class="mt-3">
                                            <h3 class="card-title mb-0">{{ $teachers }}</h3>
                                        </div>
                                    </div>
                                    <div class="col-4 text-right">
                                        <span class="sparkline inlineline"></span>
                                    </div>
                                </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div> <!-- /. card -->
                    </div> <!-- /. col -->
                    <div class="col-md-3 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <small class=" mb-1 d-flex align-items-center">
                                            <img src="{{ asset('asset/assets/images/all-student.png') }}" class="mr-2"
                                                alt="Students">
                                            {{ trans('dashboard.Att.Students') }}
                                        </small>
                                        <div class="mt-3">
                                            <h3 class="card-title mb-0">{{ $kidAttendanceCount }}</h3>
                                        </div>
                                    </div>
                                    <div class="col-4 text-right">
                                        <span class="sparkline inlineline"></span>
                                    </div>
                                </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div> <!-- /. card -->
                    </div> <!-- /. col -->
                    <div class="col-md-3 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <small class=" mb-1 d-flex align-items-center">
                                            <img src="{{ asset('asset/assets/images/all-student.png') }}" class="mr-2"
                                                alt="Teachers">
                                            {{ trans('dashboard.Att.Teachers') }}
                                        </small>
                                        <div class="mt-3">
                                            <h3 class="card-title mb-0">{{ $teacherAttendanceCount }}</h3>
                                        </div>
                                    </div>
                                    <div class="col-4 text-right">
                                        <span class="sparkline inlineline"></span>
                                    </div>
                                </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div> <!-- /. card -->
                    </div> <!-- /. col -->
                </div>
                <div class="row rowDataSearch"></div>
                <!----- table ------>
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
                                    <th class="col-2">{{ trans('document.Name') }}</th>
                                    <th class="col-2">{{ trans('dashboard.Activity') }}</th>
                                    <th class="col-2">{{ trans('dashboard.Food Management') }}</th>
                                    <th class="col-2">{{ trans('dashboard.Nap Time') }}</th>
                                    <th>{{ trans('dashboard.Toilet') }}</th>
                                    <th>{{ trans('dashboard.Comments') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reports as $item)
                                    <tr>
                                        <td>
                                            
                                         <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                            <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                        </div>
                                        </td>

                                        <td>
                                            <div class="row d-flex align-items-baseline">
                                                <div class="avatar avatar-sm mx-2">
                                                    <img src="{{ url($item->kid->image) }}" alt="image"
                                                        class="avatar-img rounded-circle">
                                                </div>
                                                <p class="mb-0 text-muted"> <a
                                                        href="{{ route('kidProfile', $item->id) }}"><strong>{{ $item->kid->name }}</strong>
                                                    </a></p>
                                            </div>

                                        </td>
                                        <td>
                                            <p class="mb-0 text-muted"> {{ trans('dashboard.' . $item->activity) }}

                                            </p>
                                        </td>
                                        <td>
                                            <p class="mb-0 text-muted">
                                                @if (is_array($item->food_management))
                                                    {{ implode(
                                                        '-',
                                                        array_map(function ($food) {
                                                            
                                                            return trans('dashboard.' . trim($food, '"'));
                                                        }, $item->food_management)
                                                    ) }}
                                                @else
                                                    {{ trans('dashboard.Nothing') }}
                                                @endif
                                            </p>

                                        </td>
                                        <td>
                                            <p class="mb-0 text-muted">
                                                {{ $item->nap_from }} - {{ $item->nap_to }}
                                            </p>
                                        </td>
                                        <td>
                                            <p class="mb-0 text-muted">
                                                {{ trans('dashboard.' .$item->toilet_type) }}
                                                ({{ trans('dashboard.' .$item->toilet_tool) }})
                                                <span>{{ $item->toilet_from }} - {{ $item->toilet_to }}</span>
                                            </p>
                                        </td>
                                        <td>
                                            <p class="mb-0">
                                                {{ $item->Comments }}
                                            </p>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card shadow searchResults"></div>
                {{ $reports->links('backend.center-management.pagination') }}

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
            url: '{{ route("report.deleteSelected") }}', // Update with the correct route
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
   <script>
$(document).ready(function() {

    // الكود الخاص بالبحث الأول
    function performSearch() {
        var query = $('#search').val();
        var date = $('#date').val();

        $.ajax({
            url: "{{ route('report.search') }}",
            type: "GET",
            data: { 'q': query, 'date': date },
            success: function(data) {
                $('.allData').hide();
                $('.rowData').hide();
                $('.searchResults').show().html(data.reports);
                $('.rowDataSearch').show().html(data.count);
            },
            error: function(xhr) { console.log('Error:', xhr); }
        });
    }
    $('#search, #date').on('input change', performSearch);


    // الكود الخاص بتصفية الغرف
    function performRoomFilter() {
        var query = $('#rooms').val();
        var date = $('#date').val();

        $.ajax({
            url: "{{ route('report.filterRooms') }}",
            type: "GET",
            data: { 'q': query, 'date': date },
            success: function(data) {
                $('.allData').hide();
                $('.rowData').hide();
                $('.searchResults').show().html(data.reports);
                $('.rowDataSearch').show().html(data.count);
            },
            error: function(xhr) { console.log('Error:', xhr); }
        });
    }
    $('#rooms, #date').on('input change', performRoomFilter);


    // كود زر التصدير
    $('#exportBtn').on('click', function(e) {
        e.preventDefault();
        const q = $('#search').val();
        const rooms = $('#rooms').val();
        const date = $('#date').val();
        const params = new URLSearchParams({ q, rooms, date });
        window.location.href = `{{ route('report.export') }}?${params.toString()}`;
    });

});
</script>

@endsection

<style>
    .rowData small {
        color: #7A7A7A;
        font-weight: 500;
    }

    #search {
        padding: 16px;
        border-radius: 12px;
        /* margin-left: 8px; */
        color: #7A7A7A;
    }

    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url('{{ asset('asset/assets/images/arrow-circle-right.png') }}');
        background-repeat: no-repeat;
        background-position: right center;
        padding-right: 20px;
    }

    #status,
    #rooms {
        padding: 3px 34px 3px 16px;
        border-radius: 12px;
    }

    .card-body {
        padding: 0
    }

    .rowData .card {
        width: 245px;
        border-radius: 20px;
    }

    @media (min-width:1750px) {
        .rowData .card {
            width: 100%;
        }
    }

    @media (max-width:768px) {
        .responTop {
            flex-direction: column;
        }

        .responTop .form-group {
            width: 100%;
            margin-bottom: 5px !important;
        }

        .rowData .card {
            width: 100%;
        }
    }
</style>

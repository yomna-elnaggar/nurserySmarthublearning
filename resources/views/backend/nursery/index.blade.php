@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center responTeachers my-4">
                    <div class="col cold">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">{{ trans('columns.search') }}</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="{{ trans('columns.search') }}">
                                </div>

                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#teacherModal">
                            اضافة حضانة جديدة
                        </button>

                        <button type="button" id="deleteSelected" class="btn btn-danger" style="display: none; margin-left: 10px;">
                           حذف المحدد
                        </button>
                    </div>
                </div>
                <!--========= taps ==========-->
                <div class="card card_filter mb-5">
                    <div class="card-body card-student-filter allData">
                        <ul class="nav nav-pills nav-fill mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item mb-2 mt-2">
                                <a class="nav-link {{ !request()->status ? 'active' : '' }} d-flex flex-column align-items-baseline"
                                   href="{{ route('nursery') }}" role="tab" aria-controls="pills-all" aria-selected="true">
                                    {{ $allCount }}
                                    <small>{{ trans('dashboard.all') }}</small>
                                </a>
                            </li>
                            <li class="nav-item mb-2 mt-2">
                                <a class="nav-link {{ request()->status == 'active' ? 'active' : '' }} d-flex flex-column align-items-baseline"
                                   href="{{ route('nursery', ['status' => 'active']) }}" role="tab" aria-controls="pills-active" aria-selected="false">
                                    {{ $activeCount }}
                                    <small>{{ trans('dashboard.active') }}</small>
                                </a>
                            </li>
                            <li class="nav-item mb-2 mt-2">
                                <a class="nav-link {{ request()->status == 'inactive' ? 'active' : '' }} d-flex flex-column align-items-baseline"
                                   href="{{ route('nursery', ['status' => 'inactive']) }}" role="tab" aria-controls="pills-inactive" aria-selected="false">
                                    {{ $inactiveCount }}
                                    <small>{{ trans('dashboard.inactive') }}</small>
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>
                <!-- modal Add Teacher -->
                @include('backend.nursery.modalAdd')
                <!-- table -->
                <div class="card shadow allData">
                    <div class="card-bodyy">
                        <div class="tab-content mb-1" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-all" role="tabpanel"
                                aria-labelledby="pills-all-tab">
                                @include('backend.nursery.nursery_table')
                            </div>
                        </div>
                    </div>
                </div>
                {{ $nurserirs->links('backend.center-management.pagination') }}

            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            $(window).keydown(function(event) {
                if (event.keyCode == 13) {
                    event.preventDefault();
                    return false;
                }
            });
            $('#search').on('change keyup', function() {
                applyFilters();
            });

            reattachCheckboxListeners();

            function applyFilters() {
                var search = $('#search').val();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "get",
                    url: '{{ route('nursery.filterSearch') }}',
                    data: {
                        'q': search,
                    },
                    success: function(data) {
                        if (data.success) {
                            $('table').html(data.html);
                            reattachCheckboxListeners();
                          toggleDeleteButton();
                        }
                    }
                });
            }


        });
    </script>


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
    </script>
@endsection
<style>
    table a {
        text-decoration: none !important;
    }
    table td a, table td a strong, table td p {
        color:#323C47 !important;
    }
    .card_filter {
        background-color: transparent !important;
        border: 0 !important;

    }

    #search {
        padding: 16px;
        border-radius: 12px;
        margin-left: 8px;
        color: #7A7A7A;
    }

    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url('{{asset('asset/assets/images/arrow-circle-right.png')}}');
        background-repeat: no-repeat;
        background-position: right center;
        padding-right: 20px;
    }
    #status,
    #rooms {
        padding: 3px 34px 3px 16px;
        border-radius: 12px;
    }
    @media (max-width: 768px) {
        .responTeachers {
            flex-direction: column;
        }
        .responTeachers .cold{
            margin-bottom: 1rem;
        }
    }
</style>

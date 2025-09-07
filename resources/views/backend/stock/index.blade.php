@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4 responStudents">
                    <div class="col cold">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">{{ trans('columns.search') }}</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="{{ trans('columns.search') }}">
                                </div>
                                <div class="form-group col-auto my-0">
                                    <select class="form-control mx-1"
                                        style="font-weight: 600;
                                        color: #7A7A7A;"
                                        name="suppliers" id="suppliers">
                                        <option value="">{{ trans('sidebar.suppliers') }}</option>
                                        @foreach ($suppliers as $row)
                                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <a href="{{route('stock.export')}}" class="btn"
                            style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;"><span
                                class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}</a>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#studentModal"
                            data-whatever="@mdo">{{ trans('dashboard.add_stock') }}</button>
                        <button type="button" id="deleteSelected" class="btn btn-danger" style="display: none; margin-left: 10px;">
                            {{ trans('invoice.DeleteSelected') }}
                        </button>
                    </div>
                </div>

                <!-- modal Add Student -->
                @include('backend.stock.modalAdd')
                <!-- table -->
                <div class="card shadow">
                    <div class="card-bodyy">
                        <div class="tab-content mb-1" id="pills-tabContent">
                            <div class="tab-pane fade show active"  role="tabpanel" aria-labelledby="pills-all-tab">

                                @include('backend.stock.partiale.tr')

                            </div>


                        </div>
                    </div>
                </div>
                {{ $stocks->links('backend.center-management.pagination') }}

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
            $('#search, #suppliers').on('change keyup', function() {
                applyFilters();
            });

            reattachCheckboxListeners();

            function applyFilters() {
                var search = $('#search').val();
                var suppliers = $('#suppliers').val();
             
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "get",
                    url: "{{ route('stock.filterSearch') }}",
                    data: {
                        'q': search,
                        'suppliers': suppliers,
                    },
                    success: function(data) {
                        if (data.success) {
                            $('table').html(data.html);
                            reattachCheckboxListeners();
                        }
                    }
                });
            }

            function reattachCheckboxListeners() {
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
                        alert('No kids selected.');
                        return;
                    }

                    const confirmation = confirm('{{ __("dashboard.sure_delete") }}');
                    if (confirmation) {
                        deleteInvoices(checkedIds);
                    }
                });

                // AJAX request to delete selected kids
                function deleteInvoices(ids) {
                    $.ajax({
                        url: '{{ route("stock.deleteSelected") }}',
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
                            alert('An error occurred while deleting the kids.');
                        }
                    });
                }
            }
        });
    </script>
@endsection
<style>
    table td a, table td a strong, table td p {
        color:#323C47 !important;
    }
    .card_filter {
        background-color: transparent !important;
        border: 0 !important;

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
    #suppliers {
        padding: 3px 34px 3px 16px;
        border-radius: 12px;
    }

    @media (max-width: 768px) {
        .responStudents {
            flex-direction: column;
        }
        .responStudents .cold{
            margin-bottom: 1rem;
        }

    }
</style>

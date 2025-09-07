@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4 responStudents">
                    <div class="col cold">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                {{-- <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">{{ trans('columns.search') }}</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="{{ trans('columns.search') }}">
                                </div> --}}
                                <div class="form-group col-auto my-0">
                                    <select class="form-control mx-1"
                                        style="font-weight: 600;
                                        color: #7A7A7A;"
                                        name="stocks" id="stocks">
                                        <option value="">{{ trans('sidebar.stock') }}</option>
                                        @foreach ($stocks as $row)
                                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-auto mx-2">
                                    <input class="form-control" style="border-radius: 12px;" id="from-date" type="date" name="from_date">
                                </div>
                                <div class="form-group col-auto">
                                    <input class="form-control" style="border-radius: 12px;" id="to-date" type="date" name="to_date">
                                </div>

                            </div>
                        </form>
                    </div>
                    <div class="col-auto">
                        <a href="{{route('exchange.export')}}" class="btn"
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
                @include('backend.exchange.modalAdd')
                <!-- table -->
                <div class="card shadow">
                    <div class="card-bodyy">
                        <div class="tab-content mb-1" id="pills-tabContent">
                            <div class="tab-pane fade show active"  role="tabpanel" aria-labelledby="pills-all-tab">

                                @include('backend.exchange.partiale.tr')

                            </div>


                        </div>
                    </div>
                </div>
                {{ $exchanges->links('backend.center-management.pagination') }}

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
            $('#stocks, #from-date,#to-date').on('change keyup', function() {
                applyFilters();
            });

            reattachCheckboxListeners();

            function applyFilters() {
                 var stocks = $('#stocks').val();
                var from_date = $('#from-date').val();
                var to_date = $('#to-date').val();
              

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "get",
                    url: "{{ route('exchange.filterSearch') }}",
                    data: {
                        'stocks': stocks,
                        'from_date': from_date,
                      	'to_date': to_date,
                      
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
                        url: '{{ route("exchange.deleteSelected") }}',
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
	<script>
  // Function to update the max quantity when stock is selected
function updateStockMax(selectElement, id) {
    let selectedOption = selectElement.options[selectElement.selectedIndex];
    let maxQuantity = selectedOption.getAttribute('data-rest') || 0;
    
    // Find the input field and error message dynamically
    let quantityInput = document.getElementById(`quantity_${id}`);
    let errorElement = document.getElementById(`quantity_error_${id}`);

    // Set a max attribute for the input field
    quantityInput.setAttribute('max', maxQuantity);
    errorElement.innerText = ''; // Clear error on stock change
}

// Function to validate quantity input
function validateQuantity(inputElement, id) {
    let max = parseInt(inputElement.getAttribute('max')) || 0;
    let entered = parseInt(inputElement.value) || 0;
    let errorElement = document.getElementById(`quantity_error_${id}`);

    if (entered > max) {
        errorElement.innerText = 'الكمية المدخلة لا يمكن أن تتجاوز الكمية المتاحة (' + max + ').';
        errorElement.style.display = 'block';
        inputElement.value = max; // Restrict input to max value
    } else {
        errorElement.style.display = 'none'; // Hide error message if valid
    }
}

// Attach validation to inputs in Add and Edit modals
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('quantity_add').addEventListener('input', function () {
        validateQuantity(this, 'add');
    });

    // Attach event listeners dynamically for edit modals
    document.querySelectorAll('[id^="quantity_"]').forEach(input => {
        let id = input.id.replace('quantity_', '');
        input.addEventListener('input', function () {
            validateQuantity(this, id);
        });
    });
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

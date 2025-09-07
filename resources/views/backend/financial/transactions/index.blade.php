@extends('backend.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 p-0">
                <div class="row align-items-center my-4">
                    <div class="col">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">Search</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="Search">
                                </div>
                                <div class="form-group col-auto my-0">
                                    <select class="form-control filterStatus"
                                        style="font-weight: 600;
                                        color: #7A7A7A;"
                                        name="status" id="status">
                                        <option value="">All</option>
                                        <option value="bonus">Bonus</option>
                                        <option value="deduction">Deduction</option>
                                    </select>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <a href="{{route('transactions.export')}}" class="btn"
                            style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;"><span
                                class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}</a>
                        <button type="button" class="btn btn-primary" style="width: 13rem" data-toggle="modal"
                            data-target="#transModal" data-whatever="@mdo">Add deduction / Bonus</button>
                    </div>
                </div>

                <div class="card shadow">
                    <div class="card-bodyy allData">
                        <div class="col-auto">
                            <a href="#" class="btn removeSelected"
                                style="display: none;width: fit-content;align-items: center;float: inline-end;"><span
                                    class="fe fe-trash-2 fe-16"
                                    style="border: 1px solid #DA1414;color: #DA1414; padding: 7px; border-radius: 20px;"></span></a>
                        </div>
                        <!-- modal Add Transaction -->
                        @include('backend.financial.transactions.addModelTransaction')
                        <table class="table table-borderless table-hover">
                            <thead style="background: #00b4d31a;">
                                <tr>
                                    <th style="width:5px;">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="selectAllSalary">
                                            <label class="custom-control-label" for="selectAllSalary"></label>
                                        </div>
                                    </th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Reason</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @isset($transactions)
                                    @foreach ($transactions as $transaction)
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="checked" class="custom-control-input checkbox"
                                                        id="item_{{ $transaction->id }}">
                                                    <label class="custom-control-label"
                                                        for="item_{{ $transaction->id }}"></label>
                                                </div>
                                            </td>


                                            <td>{{ $transaction->model ? $transaction->model->name : 'N/A' }}</td>


                                            <td>{{ ucfirst($transaction->type) }}</td>


                                            <td>{{ number_format($transaction->amount, 2) }}</td>


                                            <td>{{ $transaction->reason ?? 'No Reason' }}</td>

                                            <td>{{ $transaction->date }}</td>

                                            <td>
                                                <div class="actions">
                                                    <a href="javascript:void(0);" data-toggle="modal"
                                                        data-target="#EditModelTrans_{{ $transaction->id }}"><img
                                                            src="{{ asset('asset/assets/images/edit-solid.png') }}"
                                                            alt=""></a>
                                                    <a data-toggle="modal" data-target="#deleteModal_{{ $transaction->id }}"
                                                        data-whatever="@mdo" href="javascript:void(0);">
                                                        <img src="{{ asset('asset/assets/images/delete.png') }}"
                                                            alt="">
                                                    </a>
                                                    @include(
                                                        'backend.financial.transactions.EditModelTransaction',
                                                        ['transaction' => $transaction]
                                                    )
                                                    @include(
                                                        'backend.financial.transactions.DeleteTransaction',
                                                        ['transaction' => $transaction]
                                                    )
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endisset

                            </tbody>
                        </table>
                    </div>
                    <div id="view" class="data_filter"></div>
                </div>
                <div class="pagi w-100 d-flex justify-content-end mt-3">
                    {{$transactions->links('backend.center-management.pagination')}}
                </div>
                
            </div>
            
        </div>
    </div>
@endsection

@section('script')
    <script>
        const selectAllCheckbox = document.getElementById('selectAllSalary');
        const checkboxes = document.querySelectorAll('.checkbox');
        const btnRemoveSelected = document.querySelector('.removeSelected');

        selectAllCheckbox.addEventListener('change', function() {
            const isChecked = selectAllCheckbox.checked;

            checkboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });

            btnRemoveSelected.style.display = isChecked ? "flex" : "none";
        });
    </script>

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
                    $('.data_filter').show();
                } else {
                    $('.allData').show();
                    $('.data_filter').hide();
                }
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "get",
                    url: "{{ route('transactions.filterSearch') }}",
                    data: {
                        'q': value
                    },

                    success: function(data) {
                        // console.log(data);
                        $('#view').html(data);
                    }
                });
            });
        });
    </script>

<script type="text/javascript">
    $(document).ready(function() {
        $(window).keydown(function(event) {
            if (event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
        $('#status').on('change', function() {
            var value = $(this).val();
            if (value) {
                $('.allData').hide();
                $('.data_filter').show();
            } else {
                $('.allData').show();
                $('.data_filter').hide();
            }
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "get",
                url: "{{ route('transactions.filterType') }}",
                data: {
                    'status': value
                },

                success: function(data) {
                    // console.log(data);
                    $('#view').html(data);
                }
            });
        });
    });
</script>
@endsection
<style>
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

    .avatar-sm img {
        object-fit: scale-down;
    }

    table td a {
        text-decoration: none !important;
    }

    table td a,
    table td a strong,
    table p {
        color: #323C47 !important;
    }
</style>

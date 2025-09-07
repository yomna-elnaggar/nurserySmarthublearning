@extends('backend.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 p-0">
                <div class="row align-items-center my-4">
                    <div class="col">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                <div class="form-group col-auto mx-2">
                                    <input class="form-control" style="border-radius: 12px;" id="from-date" type="date" name="monthF">
                                </div>
                                <div class="form-group col-auto">
                                    <input class="form-control" style="border-radius: 12px;" id="to-date" type="date" name="monthT">
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <a href="{{ route('financial-Overview.export') }}" class="btn"
                            style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;"><span
                                class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}</a>
                    </div>
                </div>
                <div class="row rowData">
                    <div class="col-sm-12 col-md-6 col-xl-4 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-3 text-center">
                                        <img src="{{ asset('asset/assets/images/income.png') }}" class="w-100"
                                            alt="...">
                                    </div>
                                    <div class="col pr-0">
                                        <p class="small text-secondary mb-0">{{trans('dashboard.Income')}}</p>
                                        <span class="h3 mb-0" style="color:#2A2A2A;">{{$Income}} EGP</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-xl-4 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-3 text-center">
                                        <img src="{{ asset('asset/assets/images/expenses.png') }}" class="w-100"
                                            alt="...">
                                    </div>
                                    <div class="col pr-0">
                                        <p class="small text-secondary mb-0">{{trans('dashboard.Expense')}}</p>
                                        <span class="h3 mb-0" style="color:#2A2A2A;">{{$Expenses}} EGP</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-xl-4 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-3 text-center">
                                        <img src="{{ asset('asset/assets/images/revenue.png') }}" class="w-100"
                                            alt="...">
                                    </div>
                                    <div class="col pr-0">
                                        <p class="small text-secondary mb-0">{{trans('dashboard.Revenue')}}</p>
                                        <span class="h3 mb-0" style="color:#2A2A2A;">{{$Revenue}} EGP</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row rowDataSearch"></div>
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="chartjs-size-monitor">
                                    <div class="chartjs-size-monitor-expand">
                                        <div class=""></div>
                                    </div>
                                    <div class="chartjs-size-monitor-shrink">
                                        <div class=""></div>
                                    </div>
                                </div>
                                <canvas id="myChart" width="400" height="200"></canvas>
                            </div> <!-- /.card-body -->
                        </div> <!-- /.card -->
                    </div>
                </div>
                <div class="card shadow  allData">
                    <div class="card-bodyy">
                      <div class="col-auto">
                            <a href="#" class="btn removeSelected"
                                style="display: none;width: fit-content;align-items: center;float: inline-end;"><span
                                    class="fe fe-trash-2 fe-16"
                                    style="border: 1px solid #DA1414;color: #DA1414; padding: 7px; border-radius: 20px;"></span></a>
                        </div>
                        <table class="table table-borderless table-hover">
                            <thead style="background: #00b4d31a;">
                                <tr>
                                    <th style="width:5px;">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="selectAllFinan">
                                            <label class="custom-control-label" for="selectAllFinan"></label>
                                        </div>
                                    </th>
                                    <th>{{ trans('invoice.name') }}</th>
                                    <th>{{ trans('invoice.Date') }}</th>
                                    <th>{{ trans('invoice.Item') }}</th>
                                    <th>{{ trans('invoice.Amount') }}</th>
                                    <th>{{ trans('invoice.Comments') }}</th>
                                    <th>{{ @trans('columns.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($combinedData as $item)
                                    <tr>
                                        <td>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="checked" class="custom-control-input checkbox"
                                                    id="item_{{ $item->id }}">
                                                <label class="custom-control-label" for="item_{{ $item->id }}"></label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="row d-flex align-items-baseline">
                                                <div class="avatar avatar-sm mx-2">
                                                    @if ($item instanceof \App\Models\Expenses)
                                                        @if ($item->name)
                                                            <img src="{{ asset('asset/assets/images/dolars.png') }}"
                                                                alt="image" class="avatar-img rounded-circle">
                                                        @else
                                                            <img src="{{ asset('asset/assets/images/Grou.png') }}"
                                                                alt="image" class="avatar-img rounded-circle">
                                                        @endif
                                                    @elseif($item instanceof \App\Models\KidInvoice)
                                                        <img src="{{ url($item->kid->image) }}" alt="image"
                                                            class="avatar-img rounded-circle">
                                                    @endif
                                                </div>
                                                <p class="mb-0 ">
                                                    <a href="#"><strong>
                                                            @if ($item instanceof \App\Models\Expenses)
                                                                {{ $item->name ?? ($item->employee->name ?? ($item->teacher->name ?? '-')) }}
                                                            @elseif($item instanceof \App\Models\KidInvoice)
                                                                {{ $item->kid->name ?? '-' }}
                                                            @endif
                                                        </strong></a>
                                                </p>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="mb-0 ">
                                                @if ($item instanceof \App\Models\Expenses)
                                                    {{ $item->expense_date }}
                                                @elseif($item instanceof \App\Models\KidInvoice)
                                                    {{ $item->invoice_date }}
                                                @endif
                                            </p>
                                        </td>
                                        <td>
                                            <p class="mb-0 ">
                                                {{ $item->invoice_type->name ?? __('dashboard.nothing') }}
                                            </p>
                                        </td>
                                        <td>
                                            <p class="mb-0 text-secondary">
                                                {{ $item->amount }}
                                            </p>
                                        </td>
                                        <td>
                                            <p class="mb-0">
                                                @if ($item instanceof \App\Models\Expenses)
                                                    {{ $item->comment }}
                                                @elseif($item instanceof \App\Models\KidInvoice)
                                                    {{ $item->description }}
                                                @endif
                                            </p>
                                        </td>
                                        <td>
                                            <div class="actions">
                                                @if ($item instanceof \App\Models\Expenses)
                                                    <a href="javascript:void(0);" data-toggle="modal"
                                                        data-target="#EditExModal{{ $item->id }}"><img
                                                            src="{{ asset('asset/assets/images/edit-solid.png') }}"
                                                            alt=""></a>
                                                    <a data-toggle="modal" data-target="#deleteModal{{ $item->id }}"
                                                        data-whatever="@mdo" href="javascript:void(0);"><img
                                                            src="{{ asset('asset/assets/images/delete.png') }}"
                                                            alt=""></a>
                                                    <!-- modal Edit Invoice -->
                                                    @include('backend.financial.modals-expenses.EditExpenModal')
                                                    <!-- modal Delete Invoice -->
                                                    @include('backend.financial.modals-expenses.DeleteExpenModal')
                                                @elseif($item instanceof \App\Models\KidInvoice)
                                                    <a href="javascript:void(0);" data-toggle="modal"
                                                        data-target="#editModal{{ $item->id }}"><img
                                                            src="{{ asset('asset/assets/images/edit-solid.png') }}"
                                                            alt=""></a>
                                                    <a data-toggle="modal" data-target="#deleteModal{{ $item->id }}"
                                                        data-whatever="@mdo" href="javascript:void(0);"><img
                                                            src="{{ asset('asset/assets/images/delete.png') }}"
                                                            alt=""></a>
                                                    <!-- modal Edit Invoice -->
                                                    @include('backend.financial.modals-invoice.EditInvoiceModal')
                                                    <!-- modal Delete Invoice -->
                                                    @include('backend.financial.modals-invoice.DeleteInvoiceModal')
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card shadow searchResults"></div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
        const selectAllCheckbox = document.getElementById('selectAllFinan');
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
    <script>
        var ctx = document.getElementById('myChart').getContext('2d');
        
        // Prepare the data for the chart
        const monthlyIncomeLabels = Object.keys({!! json_encode($monthlyIncome) !!});
        const monthlyIncomeData = Object.values({!! json_encode($monthlyIncome) !!});
    
        var myChart = new Chart(ctx, {
            type: 'line', // Specify the type of chart
            data: {
                labels: monthlyIncomeLabels, // X-axis labels (months)
                datasets: [{
                    label: 'Monthly Income', // Chart label
                    data: monthlyIncomeData, // Y-axis data points
                    backgroundColor: 'rgba(0, 123, 255, 0.1)', // Background color under the line
                    borderColor: 'rgba(0, 123, 255, 1)',
                    borderWidth: 2,
                    fill: true, // Fill the area under the line
                    tension: 0.4 // Curved line
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

    <script>
        $(document).ready(function() {

            function fetchInvoices() {
                var fromDate = $('#from-date').val();
                var toDate = $('#to-date').val();
                var token = $('meta[name="csrf-token"]').attr('content');


                $.ajax({
                    url: '{{ route('financial-Overview.filterOverview') }}',
                    method: 'GET',
                    data: {
                        _token: token,
                        from_date: fromDate,
                        to_date: toDate
                    },
                    success: function (data) {
                        $('.allData').hide();
                        $('.rowData').hide();
                        $('.searchResults').show().html(data.combinedData);
                        $('.rowDataSearch').show().html(data.count);
                    },
                    error: function() {
                        $('.allData').show();
                        $('.searchResults').hide().html('');
                    }
                });
            }

            // Trigger fetching invoices when the date inputs change
            $('#from-date, #to-date').on('change', function() {
                fetchInvoices();
            });
        });
    </script>

@endsection
<style>
  	.avatar-sm img{
  		object-fit: scale-down;
  	}
    table td a{
        text-decoration: none !important;
    }
    table td a, table td a strong, table p {
        color:#323C47 !important;
    }
</style>

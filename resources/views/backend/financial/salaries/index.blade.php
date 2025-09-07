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
                                    <input class="form-control" style="border-radius: 12px;" id="from-date" type="month"
                                        name="month">
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <a href="{{route('salaries.export')}}" class="btn"
                            style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;"><span
                                class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}</a>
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
                                    <th>Month</th>
                                    <th>Base Salary</th>
                                    <th>bonus</th>
                                    <th>Deduction</th>
                                    <th>NetSalary</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @isset($salaries)
                                    @foreach ($salaries as $salary)
                                    <tr>
                                        <td>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="checked" class="custom-control-input checkbox"
                                                    id="item_{{$salary->id}}">
                                                <label class="custom-control-label" for="item_{{$salary->id}}"></label>
                                            </div>
                                        </td>
                                        <td>{{ $salary->model ? $salary->model->name : 'N/A' }}</td>
                                        <td>{{$salary->month}}</td>
                                        <td>{{ number_format($salary->base_salary, 2) }}</td>
                                        <td>{{number_format($salary->bonus, 2)}}</td>
                                        <td>{{number_format($salary->deductions, 2)}}</td>
                                        <td>{{ number_format($salary->net_salary, 2) }}</td>
                                      	<td>
                                      		<div class="action">
                                               <a data-toggle="modal" data-target="#deleteModal_{{$salary->id}}"
                                                        data-whatever="@mdo" href="javascript:void(0);"><img
                                                            src="{{ asset('asset/assets/images/delete.png') }}"
                                                            alt=""></a> 
                                          	</div>
                                      	</td>
                                    </tr>
                              			@include('backend.financial.salaries.DeleteSalary', ['salary' => $salary])
                                    @endforeach
                                @endisset
                                
                               
                            </tbody>
                        </table>
                    </div>
                    <div id="view" class="data_filter"></div>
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
        $('#from-date').on('change', function() {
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
                url: "{{ route('salaries.filterSearch') }}",
                data: {
                    'month': value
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

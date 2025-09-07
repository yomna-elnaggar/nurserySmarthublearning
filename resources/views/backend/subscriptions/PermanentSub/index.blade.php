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
                                    <select class="form-control mx-1"
                                        style="font-weight: 600;
                                        color: #7A7A7A;"
                                        name="status" id="status">
                                        <option value="">Status</option>
                                        @foreach ($status as $index => $val)
                                            <option value="{{$index}}">{{$val}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" style="width: 13rem" data-toggle="modal"
                            data-target="#subModal" data-whatever="@mdo">{{trans('subscription.Add Subscription')}}</button>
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
                        <!-- modal Add Subscription -->
                        @include('backend.subscriptions.PermanentSub.addModel')

                        <table class="table table-borderless table-hover">
                            <thead style="background: #00b4d31a;">
                                <tr>
                                    <th style="width:5px;">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="selectAllSalary">
                                            <label class="custom-control-label" for="selectAllSalary"></label>
                                        </div>
                                    </th>
                                    <th>{{trans('subscription.Name')}}</th>
                                    <th>{{trans('subscription.Plan')}}</th>
                                    <th>{{trans('subscription.Paid Amount (in EGP)')}}</th>
                                    <th>{{trans('subscription.Remaining Amount (in EGP)')}}</th>
                                    <th>{{trans('subscription.Payment Type')}}</th>
                                    <th>{{trans('subscription.Status')}}</th>
                                    <th>{{trans('subscription.Start Date')}}</th>
                                    <th>{{trans('subscription.End Date')}}</th>
                                    <th>{{trans('subscription.Remaining Days')}}</th>
                                    <th>{{trans('subscription.Payment Date')}}</th>
                                    <th>{{trans('subscription.Actions')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @isset($subscriptions)
                                    @foreach ($subscriptions as $subscription)
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="checked" class="custom-control-input checkbox"
                                                        id="item_{{ $subscription->id }}">
                                                    <label class="custom-control-label"
                                                        for="item_{{ $subscription->id }}"></label>
                                                </div>
                                            </td>


                                            <td>{{ $subscription->kid->name }}</td>


                                            <td>{{ $subscription->plan->name }}</td>


                                            <td>{{ number_format($subscription->paid_amount, 2) }}</td>
                                            <td>{{ number_format($subscription->remaining_amount, 2) }}</td>
                                            <td>{{ $subscription->payment_type }}</td>

                                            <td>
                                                <span
                                                    class="badge badge-pill 
                                                    @if ($subscription->status == 'active') badge-success
                                                    @elseif($subscription->status == 'expired') badge-danger
                                                    @elseif($subscription->status == 'canceled') badge-warning @endif">
                                                    {{ $subscription->status }}
                                                </span>
                                            </td>

                                            <td>{{ $subscription->start_date }}</td>
                                            <td>{{ $subscription->end_date }}</td>
                                            <td>{{ $subscription->remaining_days }}</td>
                                            <td>{{ $subscription->payment_date }}</td>


                                            <td>
                                                <div class="actions">
                                                    <a href="javascript:void(0);" data-toggle="modal"
                                                        data-target="#EditModel_{{ $subscription->id }}"><img
                                                            src="{{ asset('asset/assets/images/edit-solid.png') }}"
                                                            alt=""></a>
                                                    <a data-toggle="modal" data-target="#deleteModal_{{ $subscription->id }}"
                                                        data-whatever="@mdo" href="javascript:void(0);">
                                                        <img src="{{ asset('asset/assets/images/delete.png') }}"
                                                            alt="">
                                                    </a>
                                                    @include('backend.subscriptions.PermanentSub.EditModel', [
                                                        'subscription' => $subscription,
                                                    ])
                                                    @include('backend.subscriptions.PermanentSub.DeleteModel', [
                                                        'subscription' => $subscription,
                                                    ])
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
                    {{ $subscriptions->links('backend.center-management.pagination') }}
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
                url: "{{ route('subscription.filterStatus') }}",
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

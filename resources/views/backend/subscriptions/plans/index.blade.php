@extends('backend.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 p-0">
                <div class="row align-items-center my-4">
                    <div class="col">
                        {{-- <form method="GET" class="form">
                            <div class="form-row row">
                                <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">Search</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="Search">
                                </div>
                            </div>
                        </form> --}}

                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" style="width: 13rem" data-toggle="modal"
                            data-target="#planModal" data-whatever="@mdo">{{trans('subscription.Add Plan')}}</button>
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
                        <!-- modal Add Plan -->
                        @include('backend.subscriptions.plans.addModelPlan')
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
                                    <th>{{trans('subscription.Duration(in days)')}}</th>
                                    <th>{{trans('subscription.price')}}</th>
                                    <th>{{trans('subscription.features')}}</th>
                                    <th>{{trans('subscription.Actions')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @isset($plans)
                                    @foreach ($plans as $plan)
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="checked" class="custom-control-input checkbox"
                                                        id="item_{{ $plan->id }}">
                                                    <label class="custom-control-label" for="item_{{ $plan->id }}"></label>
                                                </div>
                                            </td>


                                            <td>{{ $plan->name }}</td>


                                            <td>{{ $plan->duration }}</td>


                                            <td>{{ number_format($plan->price, 2) }}</td>


                                            <td>{{ $plan->features }}</td>

                                            <td>
                                                <div class="actions">
                                                    <a href="javascript:void(0);" data-toggle="modal"
                                                        data-target="#EditModelplan_{{ $plan->id }}"><img
                                                            src="{{ asset('asset/assets/images/edit-solid.png') }}"
                                                            alt=""></a>
                                                    <a data-toggle="modal" data-target="#deleteModal_{{ $plan->id }}"
                                                        data-whatever="@mdo" href="javascript:void(0);">
                                                        <img src="{{ asset('asset/assets/images/delete.png') }}" alt="">
                                                    </a>
                                                    @include('backend.subscriptions.plans.EditModelPlan', [
                                                        'plan' => $plan,
                                                    ])
                                                    @include('backend.subscriptions.plans.DeletePlan', [
                                                        'plan' => $plan,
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
                    {{ $plans->links('backend.center-management.pagination') }}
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

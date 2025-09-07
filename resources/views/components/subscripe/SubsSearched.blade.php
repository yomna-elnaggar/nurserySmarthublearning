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
                <th>Name</th>
                <th>Plan</th>
                <th>Paid Amount (in EGP)</th>
                <th>Remaining Amount (in EGP)</th>
                <th>Payment Type</th>
                <th>Status</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Remaining Days</th>
                <th>Payment Date</th>
                <th>Actions</th>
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
                            <span class="badge badge-pill 
                                {{ $subscription->status === 'active' ? 'badge-success' : 
                                   ($subscription->status === 'expired' ? 'badge-danger' : 
                                   ($subscription->status === 'canceled' ? 'badge-warning' : 'badge-secondary')) }}">
                                {{ ucfirst($subscription->status) }}
                            </span>
                        </td>

                        <td>{{ $subscription->start_date }}</td>
                        <td>{{ $subscription->end_date }}</td>
                        <td>{{ $subscription->remaining_days }}</td>
                        <td>{{ $subscription->payment_date }}</td>


                        <td>
                            <div class="actions">
                                <a href="javascript:void(0);" data-toggle="modal"
                                    data-target="#EditModell_{{ $subscription->id }}"><img
                                        src="{{ asset('asset/assets/images/edit-solid.png') }}"
                                        alt=""></a>
                                <a data-toggle="modal" data-target="#deleteModall_{{ $subscription->id }}"
                                    data-whatever="@mdo" href="javascript:void(0);">
                                    <img src="{{ asset('asset/assets/images/delete.png') }}"
                                        alt="">
                                </a>
                                @include('components.subscripe.editModel', [
                                    'subscription' => $subscription,
                                ])
                                @include('components.subscripe.deleteModel', [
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
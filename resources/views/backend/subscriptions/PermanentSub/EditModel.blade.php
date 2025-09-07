<!-- Modal Add Plan -->
<div class="modal fade" id="EditModel_{{ $subscription->id }}" tabindex="-1" role="dialog" aria-labelledby="EditModelLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditModelLabel">{{trans('subscription.Edit Subscription')}} ({{$subscription->kid->name}})</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{ route('subscription.update', $subscription->id) }}" id="addnurseryForm">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="kid_id">{{ trans('subscription.Name') }}</label>
                        <select class="form-control" name="kid_id" id="kid_id">
                            <option value="">Select Kid</option>
                            @foreach ($kids as $kid)
                                <option value="{{ $kid->id }}" {{$kid->id == $subscription->kid_id ? 'selected' : ''}}>{{ $kid->name }}</option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="plan_id">{{ trans('subscription.Plan') }}</label>
                        <select class="form-control" name="plan_id" id="plan_id">
                            <option value="">Select plan</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" {{$plan->id == $subscription->plan_id ? 'selected' : ''}}>{{ $plan->name }}</option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group" id="paid_amount">
                        <label for="paid_amount" class="col-form-label">{{ trans('subscription.Paid Amount (in EGP)') }}</label>
                        <input type="number" name="paid_amount" class="form-control" id="paid_amount" value="{{$subscription->paid_amount}}">
                    </div>

                    <div class="form-group mb-3">
                        <label for="payment_type">{{ trans('subscription.Payment Type') }}</label>
                        <select class="form-control" name="payment_type" id="payment_type">
                            <option value="">Select type</option>
                            @foreach ($paymentTypes as $value => $label)
                                <option value="{{ $value }}" {{$value == $subscription->payment_type ? 'selected' : ''}}>{{ $label }}</option>
                            @endforeach

                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="status">{{ trans('subscription.Status') }}</label>
                        <select class="form-control" name="status" id="status">
                            <option value="">Select Status</option>
                            @foreach ($status as $value => $label)
                                <option value="{{ $value }}" {{$value == $subscription->status ? 'selected' : ''}}>{{ $label }}</option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="start_date">{{ trans('subscription.Start Date') }}</label>
                        <input class="form-control" id="start_date" type="date" name="start_date" value="{{$subscription->start_date}}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="payment_date">{{ trans('subscription.Payment Date') }}</label>
                        <input class="form-control" id="payment_date" type="date" name="payment_date" value="{{$subscription->payment_date}}">
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary"
                            data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Plan -->
<div class="modal fade" id="EditModel_{{ $subscription->id }}" tabindex="-1" role="dialog" aria-labelledby="EditModelLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditModelLabel">{{trans('subscription.Edit Subscription')}} ({{ $subscription->kid->name }})</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST"
                    action="{{ route('tempsubscription.update', $subscription->id) }}" id="addnurseryForm">
                    @csrf
                    @method('PUT')


                    <div class="form-group mb-3">
                        <label for="kid_id">{{ trans('subscription.Name') }}</label>
                        <select class="form-control" name="kid_id" id="kid_id">
                            <option value="">Select Kid</option>
                            @foreach ($kids as $kid)
                                <option value="{{ $kid->id }}"
                                    {{ $kid->id == $subscription->kid_id ? 'selected' : '' }}>{{ $kid->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="start_date">{{ trans('subscription.Subscription Date') }}</label>
                        <input class="form-control" id="subscrip_date" type="date" name="subscrip_date"
                            value="{{ $subscription->subscrip_date }}">
                    </div>


                    <div class="form-group" id="hours">
                        <label for="hours" class="col-form-label">{{ trans('subscription.Hours') }}</label>
                        <input type="number" name="hours" class="form-control" id="hours"
                            value="{{ $subscription->hours }}">
                    </div>
                    <div class="form-group" id="hourly_rate">
                        <label for="hourly_rate" class="col-form-label">{{ trans('subscription.Hours Rate(in EGP)') }}</label>
                        <input type="number" name="hourly_rate" class="form-control" id="hourly_rate"
                            value="{{ $subscription->hourly_rate }}">
                    </div>
                    

                    <div class="form-group mb-3">
                        <label for="status">{{ trans('subscription.Status') }}</label>
                        <select class="form-control" name="status" id="status">
                            <option value="">Select Status</option>
                            @foreach ($status as $value => $label)
                                <option value="{{ $value }}"
                                    {{ $value == $subscription->status ? 'selected' : '' }}>{{ $label }}
                                </option>
                            @endforeach

                        </select>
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

<!-- Modal Add Plan -->
<div class="modal fade" id="subModal" tabindex="-1" role="dialog" aria-labelledby="subModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="subModalLabel">{{trans('subscription.Add Temporary Subscription')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{ route('tempsubscription.store') }}" id="addnurseryForm">
                    @csrf

                    <div class="form-group mb-3">
                        <label for="kid_id">{{ trans('subscription.Name') }}</label>
                        <select class="form-control" name="kid_id" id="kid_id">
                            <option value="">Select Kid</option>
                            @foreach ($kids as $kid)
                                <option value="{{ $kid->id }}">{{ $kid->name }}</option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="start_date">{{ trans('subscription.Subscription Date') }}</label>
                        <input class="form-control" id="subscrip_date" type="date" name="subscrip_date">
                    </div>


                    <div class="form-group" id="hours">
                        <label for="hours" class="col-form-label">{{ trans('subscription.Hours') }}</label>
                        <input type="number" name="hours" class="form-control" id="hours">
                    </div>
                    <div class="form-group" id="hourly_rate">
                        <label for="hourly_rate" class="col-form-label">{{ trans('subscription.Hours Rate(in EGP)') }}</label>
                        <input type="number" name="hourly_rate" class="form-control" id="hourly_rate">
                    </div>
                    
                    {{-- <div class="form-group mb-3">
                        <label for="status">{{ trans('subscription.Status') }}</label>
                        <select class="form-control" name="status" id="status">
                            <option value="">Select Status</option>
                            @foreach ($status as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach

                        </select>
                    </div> --}}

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

<!-- Modal Edit Plan -->
<div class="modal fade" id="EditModelplan_{{ $plan->id }}" tabindex="-1" role="dialog"
    aria-labelledby="EditModelPlanLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditModelPlanLabel">{{trans('subscription.Edit')}}: {{$plan->name}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST"
                    action="{{ route('plans.update', $plan->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group" id="name">
                        <label for="name" class="col-form-label">{{trans('subscription.Name')}}</label>
                        <input type="text" name="name" class="form-control" id="name" value="{{ $plan->name }}">
                    </div>
                    <div class="form-group" id="duration">
                        <label for="duration" class="col-form-label">{{trans('subscription.Duration(in days)')}}</label>
                        <input type="number" name="duration" class="form-control" id="duration" value="{{ $plan->duration }}">
                    </div>
                    
                    <div class="form-group" id="price">
                        <label for="price" class="col-form-label">{{trans('subscription.Price (in EGP)')}}</label>
                        <input type="number" name="price" class="form-control" id="price" value="{{ $plan->price }}">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="features">{{trans('subscription.features')}}</label>
                        <textarea class="form-control" name="features" id="features" rows="4">{{ $plan->features }}</textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="AddMealModal_{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="AddMealModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddMealModalLabel">{{ trans('menu.Add Meal') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('food-menu.addMeal') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="food_menu_id" value="{{ $item->id }}">
                    <div id="eventFields">
                        <div class="form-group mb-3">
                            <label for="customFile">{{ trans('columns.image') }}</label>
                            <div class="col-md-12 p-0">
                                <input type="file" class="form-control dropify" data-height="100" name="image" id="image">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mealname" class="col-form-label mealname">{{ trans('menu.Meal Name') }}</label>
                            <input type="text" name="name" class="form-control" id="mealname" placeholder="">
                        </div>

                        <div class="form-group mb-3 field-group">
                            <label for="myeditorinstance">{{ trans('menu.Meal items') }}</label>
                            <input type="text" class="form-control" id="eventTitle" name="items[]" required placeholder="meal items">
                            {{-- <button type="button" class="btn btn-link removeField" style="color:red;">
                                <span style="display: inline-flex;width: 20px;height: 20px;background: #FFF;justify-content: center;align-items: center;font-size: larger;border: 1px solid red;border-radius: 12px;">-</span>
                                Remove
                            </button> --}}
                        </div>
                        <button type="button" class="btn btn-link addFields">
    <span style="display: inline-flex;width: 20px;height: 20px;background: #FFF;justify-content: center;align-items: center;font-size: larger;border: 1px solid #00B4D3;border-radius: 12px;">+</span>
    Add
</button>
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
<style>
    .btn-linkk {
        color: #00B4D3 !important;
        text-decoration: none !important;
        padding-left: 0 !important;
    }
    .btn-link{
        text-decoration: none !important;
        padding-left: 0 !important;
    }
</style>

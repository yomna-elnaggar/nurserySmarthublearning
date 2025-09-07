<!--===== Mark Holiday Modal ====-->
<div class="modal fade" id="markModal" tabindex="-1" role="dialog" aria-labelledby="markModalLabel"
aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="markModalLabel">
                {{trans('dashboard.Mark Default Holidays')}}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
        </div>
        <div class="modal-body">
        <form action="" method="POST" id="AddHolidayForm">
            @csrf
            <input type="hidden" id="holidayId" name="id">
          	<strong class="CustomeDeleteMark" style="display:none;">Delete All Mark Holiday</strong>
                <div class="row p-4 Allfields">
                    <div class="col-md-3 mb-3 custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input day" name="days[]" value="Saturday"
                            id="day1">
                        <label class="custom-control-label" for="day1">Saturday</label>
                    </div>
                    <div class="col-md-3 mb-3 custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input day" name="days[]" value="Sunday"
                            id="day2">
                        <label class="custom-control-label" for="day2">Sunday</label>
                    </div>
                    <div class="col-md-3 mb-3 custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input day" name="days[]" value="Monday"
                            id="day3">
                        <label class="custom-control-label" for="day3">Monday</label>
                    </div>
                    <div class="col-md-3 mb-3 custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input day" name="days[]" value="Tuesday"
                            id="day4">
                        <label class="custom-control-label" for="day4">Tuesday</label>
                    </div>
                    <div class="col-md-3 mb-3 custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input day" name="days[]" value="Wednesday"
                            id="day5">
                        <label class="custom-control-label" for="day5">Wednesday</label>
                    </div>
                    <div class="col-md-3 mb-3 custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input day" name="days[]" value="Thursday"
                            id="day6">
                        <label class="custom-control-label" for="day6">Thursday</label>
                    </div>
                    <div class="col-md-3 mb-3 custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input day" name="days[]" value="Friday"
                            id="day7">
                        <label class="custom-control-label" for="day7">Friday</label>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6 fieldsOccasstion">
                        <label for="Occasion">{{trans('dashboard.Occassion')}}</label>
                        <input type="text" name="occassion" class="form-control" id="occassion" placeholder="occassion">
                    </div>
                </div>


            <div class="modal-footer">
                {{-- <button type="button" class="btn mb-2 btn-secondary"
                    data-dismiss="modal">Cancel</button> --}}
                <button type="submit" class="btn mb-2 btn-primary customSave">{{trans('home_dashboard.Save')}}</button>
                <button type="button" class="btn btn-outline-danger editdang" id="deleteMarkBtn" style="display: none;">{{trans('home_dashboard.Delete')}}</button>             
          </div>
        </form>
        </div>
    </div>
</div>
</div>
<style>
    .editdang{
        border-radius: 12px;
    padding: 10px 22px 10px 22px;
    }
</style>

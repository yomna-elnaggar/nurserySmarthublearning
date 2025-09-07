<!-- Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="" method="POST" id="addEventForm">
                @csrf
                <input type="hidden" id="eventId" name="id">
                <div id="eventFields">
                    <div class="modal-header">
                        <h5 class="modal-title" id="eventModalLabel">{{trans('dashboard.New Holiday')}}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="row modal-body">
                        <div class="col-md-4 form-group">
                            <label for="eventStart">Start</label>
                            <input type="datetime-local" class="form-control" id="eventStart" name="start" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="eventEnd">End</label>
                            <input type="datetime-local" class="form-control" id="eventEnd" name="end" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="eventTitle">Title</label>
                            <input type="text" class="form-control" id="eventTitle" name="title" required
                                placeholder="Occasion">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="eventColor" class="form-label">Color</label>
                            <input type="color" class="form-control" id="eventColor" name="color">
                        </div>
                    </div>
                </div>
                {{-- <button type="button" class="btn btn-link" id="addMoreFields"><span
                        style="display: inline-flex;width: 20px;height: 20px;background: #FFF;justify-content: center;align-items: center;font-size: larger;border: 1px solid #00B4D3;border-radius: 12px;">+</span>
                    Add</button> --}}

                <div class="modal-footer">
                    {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> --}}
                    <button type="submit" class="btn btn-primary" id="saveBtn">{{trans('home_dashboard.Save')}}</button>
                    <button type="button" class="btn btn-outline-danger editdang" id="deleteBtn" style="display: none;">{{trans('home_dashboard.Delete')}}</button>

                </div>
            </form>
        </div>
    </div>
</div>
<style>
    .editdang{
        border-radius: 12px;
    padding: 10px 22px 10px 22px;
    }
</style>

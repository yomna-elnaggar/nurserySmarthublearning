<!-- Attendance Modal -->
          <div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-labelledby="editAttendanceModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <form id="updateAttendanceForm">
                @csrf
                <input type="hidden" name="teacher_id" id="teacher_id_input">
                <input type="hidden" name="date" id="date_input">
                <div class="modal-content rounded-3 shadow">
                  <div class="modal-header bg-primary text-white rounded-top">
                    <h5 class="modal-title m-0">{{ trans('dashboard.Edit') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>

                  <div class="modal-body">


                    <div class="d-flex justify-content-between gap-2">
                      <label class="flex-fill">
                        <input type="radio" class="btn-check attendance-type" name="type" id="present" value="Present" autocomplete="off">
                        {{ trans('home_dashboard.Present') }}
                      </label>

                      <label class="flex-fill">
                        <input type="radio" class="btn-check attendance-type" name="type" id="absent" value="Absent" autocomplete="off">
                        {{ trans('home_dashboard.Absent') }}
                      </label>

                      <label class="flex-fill">
                        <input type="radio" class="btn-check attendance-type" name="type" id="holiday" value="Holiday" autocomplete="off">
                        {{ trans('home_dashboard.Holiday') }}
                      </label>
                    </div>
                  </div>

                  <div class="modal-footer">
                    <button type="submit" class="btn s w-100">
                      {{ trans('home_dashboard.Save') }}
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>


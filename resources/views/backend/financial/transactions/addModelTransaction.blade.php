<!-- Modal Add Transaction-->
<div class="modal fade" id="transModal" tabindex="-1" role="dialog" aria-labelledby="transModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transModalLabel">Add Trasaction / Bonus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{route('transactions.store')}}" id="addnurseryForm">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="select_staff">Select Staff:</label>
                        <div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="teacher" name="select_type_staff"
                                    class="custom-control-input" value="teacher">
                                <label class="custom-control-label"
                                    for="teacher">{{ trans('financial.Teacher') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="employee" name="select_type_staff"
                                    class="custom-control-input" value="employee">
                                <label class="custom-control-label"
                                    for="employee">{{ trans('financial.Employee') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3" id="employeeSelect" style="display: none;">
                        <label for="employee_id">{{ trans('columns.name') }}</label>
                        <select class="form-control" name="employee_id" id="employee_id">
                            <option value="">Select Employee</option>
                            @foreach ($admins as $staff)
                                <option value="{{$staff->id}}">{{$staff->name}}</option>    
                            @endforeach
                            
                        </select>
                    </div>
                    <div class="form-group mb-3" id="TeacherSelect" style="display: none;">
                        <label for="teacher_id">{{ trans('columns.name') }}</label>
                        <select class="form-control" name="teacher_id" id="teacher_id">
                            <option value="">Select Teacher</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{$teacher->id}}">{{$teacher->name}}</option>    
                            @endforeach
                            
                        </select>
                    </div>
                    <div class="form-group mb-3" id="type">
                        <label for="type">Type</label>
                        <select class="form-control" name="type" id="type">
                            <option value="bonus">Bonus</option>
                            <option value="deduction">Deduction</option>
                        </select>
                    </div>
                    <div class="form-group" id="amount">
                        <label for="amount" class="col-form-label">Amount</label>
                        <input type="text" name="amount" class="form-control" id="amount">
                    </div>

                    <div class="form-group mb-3">
                        <label for="tran_date">{{ trans('invoice.Date') }}</label>
                        <input class="form-control" id="tran_date" type="date" name="tran_date">
                    </div>
                    <div class="form-group mb-3">
                        <label for="reason">Reason</label>
                        <textarea class="form-control" name="reason" id="reason" rows="4"></textarea>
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
<script>
    $(document).ready(function() {
        $('input[name="select_type_staff"]').change(function() {
            var selectedType = $(this).val();

            if (selectedType === 'employee') {
                $('#employeeSelect').show();
                $('#TeacherSelect').hide();
            } else if (selectedType === 'teacher') {
                $('#TeacherSelect').show();
                $('#employeeSelect').hide();
            } else {
                $('#employeeSelect').hide();
                $('#TeacherSelect').hide();
            }
        });
    });
</script>

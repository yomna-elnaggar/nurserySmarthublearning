<!-- Modal Edit Transaction -->
<div class="modal fade" id="EditModelTrans_{{ $transaction->id }}" tabindex="-1" role="dialog"
    aria-labelledby="EditModelTransLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditModelTransLabel">Edit Transaction / Bonus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST"
                    action="{{ route('transactions.update', $transaction->id) }}">
                    @csrf
                    @method('PUT')

                    
                    <div class="form-group mb-3">
                        <label for="select_staff">Select Staff:</label>
                        <div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="teacher_{{ $transaction->id }}" name="select_type_staff"
                                    class="custom-control-input" value="teacher"
                                    {{ $transaction->model_type === 'App\Models\Teacher' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="teacher_{{ $transaction->id }}">Teacher</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="employee_{{ $transaction->id }}" name="select_type_staff"
                                    class="custom-control-input" value="employee"
                                    {{ $transaction->model_type === 'App\Models\Admin' ? 'checked' : '' }}>
                                <label class="custom-control-label"
                                    for="employee_{{ $transaction->id }}">Employee</label>
                            </div>
                        </div>
                    </div>

                    
                    <div class="form-group mb-3 employeeSelect" id="employeeSelect_{{ $transaction->id }}"
                        style="display: {{ $transaction->model_type === 'App\Models\Admin' ? 'block' : 'none' }};">
                        <label for="employee_id">Employee Name</label>
                        <select class="form-control" name="employee_id">
                            <option value="">Select Employee</option>
                            @foreach ($admins as $staff)
                                <option value="{{ $staff->id }}"
                                    {{ $transaction->model_type === 'App\Models\Admin' && $transaction->model_id == $staff->id ? 'selected' : '' }}>
                                    {{ $staff->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    
                    <div class="form-group mb-3 teacherSelect" id="TeacherSelect_{{ $transaction->id }}"
                        style="display: {{ $transaction->model_type === 'App\Models\Teacher' ? 'block' : 'none' }};">
                        <label for="teacher_id">Teacher Name</label>
                        <select class="form-control" name="teacher_id">
                            <option value="">Select Teacher</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ $transaction->model_type === 'App\Models\Teacher' && $transaction->model_id == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    
                    <div class="form-group mb-3">
                        <label for="type">Type</label>
                        <select class="form-control" name="type">
                            <option value="bonus" {{ $transaction->type == 'bonus' ? 'selected' : '' }}>Bonus</option>
                            <option value="deduction" {{ $transaction->type == 'deduction' ? 'selected' : '' }}>
                                Deduction</option>
                        </select>
                    </div>

                    
                    <div class="form-group">
                        <label for="amount">Amount</label>
                        <input type="text" name="amount" class="form-control" value="{{ $transaction->amount }}">
                    </div>

                    
                    <div class="form-group mb-3">
                        <label for="tran_date">Date</label>
                        <input class="form-control" type="date" name="tran_date" value="{{ $transaction->date }}">
                    </div>

                    
                    <div class="form-group mb-3">
                        <label for="reason">Reason</label>
                        <textarea class="form-control" name="reason" rows="4">{{ $transaction->reason }}</textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn mb-2 btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        
        var selectedModelType = "{{$transaction->model_type}}";

        if (selectedModelType === 'App\\Models\\Admin') {
            $('#employeeSelect_{{$transaction->id}}').show();
            $('#TeacherSelect_{{$transaction->id}}').hide();
            $('#teacher').prop('checked', false);
            $('#employee').prop('checked', true);
        } else if (selectedModelType === 'App\\Models\\Teacher') {
            $('#TeacherSelect_{{$transaction->id}}').show();
            $('#employeeSelect_{{$transaction->id}}').hide();
            $('#employee').prop('checked', false);
            $('#teacher').prop('checked', true);
        }

        
        $('input[name="select_type_staff"]').change(function() {
            var selectedType = $(this).val();
            if (selectedType === 'employee') {
                $('#employeeSelect_{{$transaction->id}}').show();
                $('#TeacherSelect_{{$transaction->id}}').hide();
            } else if (selectedType === 'teacher') {
                $('#TeacherSelect_{{$transaction->id}}').show();
                $('#employeeSelect_{{$transaction->id}}').hide();
            }
        });
    });
</script>

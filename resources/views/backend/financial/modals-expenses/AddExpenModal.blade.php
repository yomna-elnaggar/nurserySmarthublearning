<!-- Modal Add Medication-->
<div class="modal fade" id="AddExModal" tabindex="-1" role="dialog" aria-labelledby="AddExModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddExModalLabel">{{ trans('financial.Add Expenses') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{route('financial-expense.store')}}"  enctype="multipart/form-data">
                    @csrf

                    {{-- <div class="form-group mb-3">
                        <label for="expenseType">{{ trans('financial.Expense For') }}</label>
                        <div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="teacher" name="expense_type" class="custom-control-input" value="teacher">
                                <label class="custom-control-label" for="teacher">{{ trans('financial.Teacher') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="employee" name="expense_type" class="custom-control-input" value="employee">
                                <label class="custom-control-label" for="employee">{{ trans('financial.Employee') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="other" name="expense_type" class="custom-control-input" value="other">
                                <label class="custom-control-label" for="other">{{ trans('financial.Other') }}</label>
                            </div>
                        </div>
                    </div> --}}

                    {{-- <div class="form-group mb-3" id="teacherSelect" style="display:none;">
                        <label for="teacher_id">{{ trans('columns.name') }}</label>
                        <select class="form-control" name="teacher_id" id="teacher_id">
                            @foreach ($teachers as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3" id="employeeSelect" style="display:none;">
                        <label for="employee_id">{{ trans('columns.name') }}</label>
                        <select class="form-control" name="employee_id" id="employee_id">
                            @foreach ($employees as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div> --}}

                    <div class="form-group" id="name" >
                        <label for="name" class="col-form-label">  {{ trans('columns.name') }}</label>
                        <input type="text" name="name" class="form-control" id="name" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="expense_date">{{ trans('invoice.Date') }}</label>
                        <input class="form-control" id="expense_date" type="date" name="expense_date" required>
                    </div>
                   {{-- <div class="form-group mb-3">
                        <label for="invoice_type_id" class="itemInvoice">{{ trans('invoice.Item') }}</label>
                        <select class="form-control" name="invoice_type_id" id="invoice_type_id" required>
                            @foreach ($invoiceTypes as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div> --}}
                    <div class="form-group">
                        <label for="amount" class="col-form-label">{{ trans('invoice.Amount') }}</label>
                        <input type="text" name="amount" class="form-control" id="amount" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="comment">{{ trans('invoice.Comments') }}</label>
                        <textarea class="form-control" name="comment" id="comment" rows="4"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <div class="dz-message needsclick">
                            <div class="dropzone">

                                <div class="fallback">
                                    <input name="files[]" type="file" class="dropify" multiple>
                                </div>
                            </div>
                        </div>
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

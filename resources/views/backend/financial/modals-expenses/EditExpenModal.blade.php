<!-- modal Edit Ex-->
<div class="modal fade" id="EditExModal{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="EditExModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditExModalLabel">
                    {{ trans('financial.Edit Expenses') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{route('financial-expense.update', $item->id)}}" id="addnurseryForm"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="form-group" id="name" >
                        <label for="name" class="col-form-label">  {{ trans('columns.name') }}</label>
                        <input type="text" name="name" class="form-control" id="name" value="{{$item->name}}">
                    </div>

                    <div class="form-group mb-3">
                        <label for="expense_date">{{ trans('invoice.Date') }}</label>
                        <input class="form-control" id="expense_date" type="date" value="{{$item->expense_date}}" name="expense_date">
                    </div>
                   {{-- <div class="form-group mb-3">
                        <label for="invoice_type_id" class="itemInvoice">{{ trans('invoice.Item') }}</label>
                        <select class="form-control" name="invoice_type_id" id="invoice_type_id">
                            @foreach ($invoiceTypes as $invoiceType)
                                <option value="{{$invoiceType->id}}" {{ $item->invoice_type_id == $invoiceType->id ? 'selected' : '' }}>{{$invoiceType->name}}</option>
                            @endforeach
                        </select>
                    </div> --}}
                    <div class="form-group">
                        <label for="amount" class="col-form-label">{{ trans('invoice.Amount') }}</label>
                        <input type="text" name="amount" class="form-control" id="amount" value="{{$item->amount}}">
                    </div>

                    <div class="form-group mb-3">
                        <label for="comment">{{ trans('invoice.Comments') }}</label>
                        <textarea class="form-control" name="comment" id="comment" rows="4">{{$item->comment}}</textarea>
                    </div>
                    <div class="form-group mb-3">
                        <div class="dz-message needsclick">
                            <div class="dropzone">

                                <div class="fallback">
                                    <input name="files[]" type="file"  multiple>
                                </div>
                            </div>
                        </div>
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

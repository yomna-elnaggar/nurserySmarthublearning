<div class="modal fade" id="editModal{{$item->id }}" tabindex="-1"
    role="dialog" aria-labelledby="editStudentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStudentModalLabel">
                    {{ @trans('dashboard.edit_Kid') }}</h5>
                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST"
                    action="{{ route('financial-invoice.update', $item->id) }}" id="editKidForm"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="active_tab" value="invoices">
                    <input type="hidden" name="kid_id" value="{{$item->kid_id}}">
                    <div class="form-group mb-3">
                        <label for="invoice_date">{{trans('invoice.Date')}}</label>
                        <input class="form-control" id="invoice_date" type="date" value="{{$item->invoice_date}}" name="invoice_date" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="invoice_type_id" class="itemInvoice">{{trans('invoice.Item')}}</label>
                        <select class="form-control" name="invoice_type_id" id="invoice_type_id" required>
                            @foreach ($invoiceTypes as $invoiceType)
                            <option value="{{$invoiceType->id}}" {{ $item->invoice_type_id == $invoiceType->id ? 'selected' : '' }}>{{$invoiceType->name}}</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="amount" class="col-form-label">{{trans('invoice.Amount')}}</label>
                        <input type="text" name="amount" class="form-control" value="{{$item->amount}}" id="amount" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="description">{{trans('invoice.Comments')}}</label>
                        <textarea class="form-control" name="description"  id="description" rows="4">{!!$item->description!!}</textarea>
                    </div>
                    <div class="modal-footer p-0">
                        <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                    </div>


                </form>
            </div>
        </div>
    </div>
</div>
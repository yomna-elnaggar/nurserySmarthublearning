<!-- modal Add Medication-->
<div class="modal fade" id="AddInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="AddInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddInvoiceModalLabel">
                    {{trans('invoice.AddInvoice')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{route('financial-invoice.store')}}" id="addnurseryForm"
                    enctype="multipart/form-data">
                @csrf
                    <div class="form-group mb-3">
                        <label for="class_room_id">{{trans('columns.class_room') }}</label>
                        <select class="form-control" name="class_room_id" id="class_room_id" required>
                            <option value="">{{ trans('columns.class_room') }}</option>
                            @foreach ($classrooms as $row)
                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                            @endforeach
                            
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="kid_id">{{trans('columns.name') }}</label>
                        <select class="form-control" name="kid_id" id="kid_id" required>
                            
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="invoice_date">{{trans('invoice.Date')}}</label>
                        <input class="form-control" id="invoice_date" type="date" name="invoice_date">
                    </div>
                    <div class="form-group mb-3">
                        <label for="invoice_type_id" class="itemInvoice">{{trans('invoice.Item')}}</label>
                        <select class="form-control" name="invoice_type_id" id="invoice_type_id">
                            @foreach ($invoiceTypes as $item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="amount" class="col-form-label">{{trans('invoice.Amount')}}</label>
                        <input type="text" name="amount" class="form-control" id="amount" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="description">{{trans('invoice.Comments')}}</label>
                        <textarea class="form-control" name="description" id="description" rows="4"></textarea>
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

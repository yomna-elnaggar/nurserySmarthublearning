<table class="table table-borderless table-hover">
    <thead>
        <tr>
            <th>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="all22">
                    <label class="custom-control-label" for="all22"></label>
                </div>
            </th>

            <th>{{trans('invoice.name')}}</th>
            <th>{{trans('invoice.Date')}}</th>
            <th>{{trans('invoice.Item')}}</th>
            <th>{{trans('invoice.Amount')}}</th>
            <th>{{trans('invoice.Comments')}}</th>
            <th>{{@trans('columns.action')}}</th>
        </tr>
    </thead>
    <tbody id="invoice-table-body">
        @foreach ($invoices as $invoice)
        <tr id="invoice_{{ $invoice->id }}">
            <td>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="invoice_{{ $invoice->id }}">
                    <label class="custom-control-label" for="invoice_{{ $invoice->id }}"></label>
                </div>
            </td>
            <td>
                <div class="row d-flex align-items-baseline">
                    <div class="avatar avatar-sm mx-2">
                        <img src="{{ url($invoice->kid->image) }}"
                            alt="image" class="avatar-img rounded-circle">
                    </div>
                    <p class="mb-0 text-muted"> <a href="#"><strong>{{ $invoice->kid->name ?? '' }}</strong>
                        </a></p>
                </div>
            </td>
            <td>{{ $invoice->invoice_date }}</td>
            <td>{{ $invoice->invoice_type->name ?? '' }}</td>
            <td>{{ $invoice->amount }}</td>
            <td class="mb-0 text-muted">{{ $invoice->description }}</td>
            <td>
                <div class="actions">
                   
                <a href="javascript:void(0);" class="edit-btn-invoice" data-toggle="modal" data-target="#searchinvoiceEditModal{{ $invoice->id }}"
                    data-whatever="@mdo">
                    <img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="">
                </a>
                <a href="javascript:void(0);" class="delete-btn-invoice" data-id="{{ $invoice->id }}">
                    <img src="{{ asset('asset/assets/images/delete.png') }}" alt="">
                </a>
                  
                </div>
              
            </td>
            
        </tr>  
      
        @endforeach
    </tbody>
</table>


{{-- @foreach ($invoices as $invoice)
<div class="modal fade" id="searchinvoiceEditModal{{$invoice->id }}" tabindex="-1"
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
                <form class="needs-validation"  method="POST" action="{{route('kid-updateInvoice')}}" id="editKidInvoiceFormsercsh" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="active_tab" value="invoices">
                    <input type="hidden" name="kid_id" value="{{$kid->id}}">
                    <input type="hidden" name="id" value="{{$invoice->id}}">
                    <div class="form-group mb-3">
                        <label for="invoice_date">{{trans('invoice.Date')}}</label>
                        <input class="form-control" id="invoice_date" type="date" value="{{$invoice->invoice_date}}" name="invoice_date">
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
                        <input type="text" name="amount" class="form-control" value="{{$invoice->amount}}" id="amount">
                    </div>
                    <div class="form-group mb-3">
                        <label for="description">{{trans('invoice.Comments')}}</label>
                        <textarea class="form-control" name="description"  id="description" rows="4">{!!$invoice->description!!}</textarea>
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
@endforeach --}}
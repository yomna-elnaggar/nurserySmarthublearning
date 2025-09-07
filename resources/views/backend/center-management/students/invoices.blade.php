<div class="tab-pane fade" id="pills-invoices" role="tabpanel" aria-labelledby="pills-invoices-tab">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center my-4">

                    <div class="col">
                        <form id="date-filter-form" class="form">
                            <meta name="csrf-token" content="{{ csrf_token() }}">
                            <div class="row">
                                <div class="form-group mx-3">
                                    <label for="from-date">{{trans('invoice.From')}}</label>
                                    <input class="form-control" id="from-date" type="date" name="from_date">
                                    <input class="form-control" id="kid-id" type="hidden" value="{{$kid->id}}" name="kid_id">
                                </div>
                                <div class="form-group">
                                    <label for="to-date">{{trans('invoice.To')}}</label>
                                    <input class="form-control" id="to-date" type="date" name="to_date" >
                                </div>
                            </div>

                        </form>
                    </div>


                <div class="col-auto">
                    <button id="export-invoices-btn" class="btn" style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;">
                        <span class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}
                    </button>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addinvoiceModal" data-whatever="@mdo" style="width: 160px;">
                        {{ trans('invoice.AddInvoice') }}
                    </button>
                </div>
            </div>

            <!-- modal Add Invoice -->
            <div class="modal fade" id="addinvoiceModal" tabindex="-1" role="dialog" aria-labelledby="invoiceModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="invoiceModalLabel">{{trans('invoice.AddInvoice')}}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="add-invoice-form"  method="POST">
                                @csrf
                                <input type="hidden" name="active_tab" value="invoices">
                                <input type="hidden" name="kid_id" value="{{$kid->id}}">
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
                                    <input type="text" name="amount" class="form-control" id="amount">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="description">{{trans('invoice.Comments')}}</label>
                                    <textarea class="form-control" name="description" id="description" rows="4"></textarea>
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

            <!----- table ------>
            <div class="card shadow invoice" id="invoice-table-container">
                <div class="card-body allData">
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
                                       
                                    <a href="javascript:void(0);" class="edit-btn-invoice" data-toggle="modal" data-target="#invoiceEditModal{{ $invoice->id }}"
                                        data-whatever="@mdo">
                                        <img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="">
                                    </a>
                                    <a href="javascript:void(0);" class="delete-btn-invoice" data-id="{{ $invoice->id }}">
                                        <img src="{{ asset('asset/assets/images/delete.png') }}" alt="">
                                    </a>
                                      
                                    </div>
                                  
                                </td>
                                
                            </tr>  
                             <div class="modal fade" id="invoiceEditModal{{$invoice->id }}" tabindex="-1"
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
                                            <form class="needs-validation"   method="POST" id="editKidInvoiceForm" enctype="multipart/form-data">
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-body searchResults"></div>
            </div>
           
            
           
        </div>
    </div>
</div>





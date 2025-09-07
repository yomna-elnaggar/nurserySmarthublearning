<div class="card-bodyy">
    <table class="table table-borderless table-hover">
        <thead style="background: #00b4d31a;">
            <tr>
                <th>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="selectAll">
                        <label class="custom-control-label" for="selectAll"></label>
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
        <tbody>
            @foreach($combinedData as $item)
            <tr>
                <td>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="checked" class="custom-control-input checkbox" id="item_{{ $item->id }}">
                        <label class="custom-control-label" for="item_{{ $item->id }}"></label>
                    </div>
                </td>
                <td>
                    <div class="row d-flex align-items-baseline">
                        <div class="avatar avatar-sm mx-2">
                            @if($item instanceof \App\Models\Expenses)
                                @if ($item->name)
                                 <img src="{{ asset('asset/assets/images/dolars.png') }}" alt="image" class="avatar-img rounded-circle">
                                @else
                                <img src="{{ asset('asset/assets/images/Grou.png') }}" alt="image" class="avatar-img rounded-circle">
                                @endif
                            @elseif($item instanceof \App\Models\KidInvoice)
                                <img src="{{ url($item->kid->image) }}" alt="image" class="avatar-img rounded-circle">
                            @endif
                        </div>
                        <p class="mb-0 ">
                            <a href="#"><strong>
                                @if($item instanceof \App\Models\Expenses)
                                    {{ $item->name ?? $item->employee->name ?? $item->teacher->name ?? '-' }}
                                @elseif($item instanceof \App\Models\KidInvoice)
                                    {{ $item->kid->name ?? '-' }}
                                @endif
                            </strong></a>
                        </p>
                    </div>
                </td>
                <td>
                    <p class="mb-0 ">
                        @if($item instanceof \App\Models\Expenses)
                            {{ $item->expense_date }}
                        @elseif($item instanceof \App\Models\KidInvoice)
                            {{ $item->invoice_date }}
                        @endif
                    </p>
                </td>
                <td>
                    <p class="mb-0 ">
                        {{ $item->invoice_type->name ?? __('dashboard.nothing') }}
                    </p>
                </td>
                <td>
                    <p class="mb-0 ">
                        {{ $item->amount }}
                    </p>
                </td>
                <td>
                    <p class="mb-0">
                        @if($item instanceof \App\Models\Expenses)
                            {{ $item->comment }}
                        @elseif($item instanceof \App\Models\KidInvoice)
                            {{ $item->description }}
                        @endif
                    </p>
                </td>
                <td>
                    <div class="actions">
                        @if($item instanceof \App\Models\Expenses)
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#EditExModalserch{{$item->id}}"><img
                            src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                        <a data-toggle="modal" data-target="#deleteExModalserch{{$item->id}}"
                        data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                            alt=""></a>

                        @elseif($item instanceof \App\Models\KidInvoice)
                            <a href="javascript:void(0);" data-toggle="modal" data-target="#editModalserch{{$item->id}}"><img
                                src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                            <a data-toggle="modal" data-target="#deleteModalserch{{$item->id}}"
                            data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                alt=""></a>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>


@foreach($combinedData as $item)
@if($item instanceof \App\Models\Expenses)
<!-- modal Edit Ex-->
<div class="modal fade" id="EditExModalserch{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="EditExModalLabel"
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
                    <div class="form-group mb-3">
                        <label for="expense_date">{{ trans('invoice.Date') }}</label>
                        <input class="form-control" id="expense_date" type="date" value="{{$item->expense_date}}" name="expense_date">
                    </div>
                    <div class="form-group mb-3">
                        <label for="invoice_type_id" class="itemInvoice">{{ trans('invoice.Item') }}</label>
                        <select class="form-control" name="invoice_type_id" id="invoice_type_id">
                            @foreach ($invoiceTypes as $invoiceType)
                                <option value="{{$invoiceType->id}}" {{ $item->invoice_type_id == $invoiceType->id ? 'selected' : '' }}>{{$invoiceType->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="amount" class="col-form-label">{{ trans('invoice.Amount') }}</label>
                        <input type="text" name="amount" class="form-control" id="amount" value="{{$item->amount}}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="comment">{{ trans('invoice.Comments') }}</label>
                        <textarea class="form-control" name="comment" id="comment" rows="4">{{$item->comment}}</textarea>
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
<!--delete Medication modal table -->
<div class="modal fade" id="deleteExModalserch{{$item->id}}" tabindex="-1" role="dialog"
    aria-labelledby="varyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="varyModalLabel">{{ trans('home_dashboard.Delete') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>{{trans('dashboard.sure_delete')}}</p>
            </div>
            <div class="modal-body">
                <form action="{{route('financial-expense.destroy', $item->id)}}" method="POST">
                    @csrf

                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary"
                            data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit"
                            class="btn mb-2 btn-danger">{{ trans('home_dashboard.Delete') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@elseif($item instanceof \App\Models\KidInvoice)
<!-- modal Edit Invoice -->
<div class="modal fade" id="editModalserch{{$item->id }}" tabindex="-1"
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
                        <input class="form-control" id="invoice_date" type="date" value="{{$item->invoice_date}}" name="invoice_date">
                    </div>
                    <div class="form-group mb-3">
                        <label for="invoice_type_id" class="itemInvoice">{{trans('invoice.Item')}}</label>
                        <select class="form-control" name="invoice_type_id" id="invoice_type_id">
                            @foreach ($invoiceTypes as $invoiceType)
                            <option value="{{$invoiceType->id}}" {{ $item->invoice_type_id == $invoiceType->id ? 'selected' : '' }}>{{$invoiceType->name}}</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="amount" class="col-form-label">{{trans('invoice.Amount')}}</label>
                        <input type="text" name="amount" class="form-control" value="{{$item->amount}}" id="amount">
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
<!-- modal Delete Invoice -->
<div class="modal fade" id="deleteModalserch{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="varyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="varyModalLabel">{{ trans('home_dashboard.Delete') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>{{trans('dashboard.sure_delete')}}</p>
            </div>
            <div class="modal-body">
                <form action="{{route('financial-invoice.destroy', $item->id)}}" method="POST">
                    @csrf

                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary"
                            data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit"
                            class="btn mb-2 btn-danger">{{ trans('home_dashboard.Delete') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach
<style>
    table td a{
        text-decoration: none !important;
    }
    table td a, table td a strong, table td p {
        color:#323C47 !important;
    }
</style>

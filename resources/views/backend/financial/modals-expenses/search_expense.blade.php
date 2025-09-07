<div class="card-bodyy">
    <table class="table table-borderless table-hover">
        <thead style="background: #00b4d31a;">
            <tr>
                <th>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="selectAl">
                                                    <label class="custom-control-label" for="selectAl"></label>
                    </div>
                </th>
                <th>{{trans('invoice.name')}}</th>
                <th>{{trans('invoice.Date')}}</th>
                {{-- <th>{{trans('invoice.Item')}}</th> --}}
                <th>{{trans('invoice.Amount')}}</th>
                <th>{{trans('invoice.Comments')}}</th>
                <th>{{@trans('columns.action')}}</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($expenses as $item)
            <tr>
                <td>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="checked" class="custom-control-input checkbox" id="{{$item->id}}">
                        <label class="custom-control-label" for="{{$item->id}}"></label>
                    </div>
                </td>

                <td>

                    <div class="row d-flex align-items-baseline">
                        <div class="avatar avatar-sm mx-2">
                            <img src="{{ asset('asset/assets/images/dolars.png') }}"
                                alt="image" class="avatar-img rounded-circle w-100">
                        </div>
                        <p class="mb-0 "> <a href="#"><strong>{{$item->name}}</strong>
                            </a></p>
                    </div>



                </td>
                <td>
                    <p class="mb-0 ">{{$item->expense_date}}</p>
                </td>
                {{-- <td>
                    <p class="mb-0 ">{{$item->invoice_type->name}}</p>
                </td> --}}
                <td>
                    <p class="mb-0 ">
                        {{$item->amount}}
                    </p>
                </td>
                <td>
                    <p class="mb-0">
                        {{$item->comment}}
                    </p>
                </td>
                <td>
                    <div class="actions">
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#EditExModalsearch{{$item->id}}"><img
                                src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                        <a data-toggle="modal" data-target="#deleteModalsearch{{$item->id}}"
                            data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                alt=""></a>
                      
                      <a data-whatever="@mdo" href="{{ route('financial-expense.files',$item->id) }}">files</a>
                    </div>

                </td>
            </tr>
            @endforeach


        </tbody>
    </table>
</div>

@foreach ($expenses as $item)
<!-- modal Edit Ex-->
<div class="modal fade" id="EditExModalsearch{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="EditExModalLabel"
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

<!--delete Medication modal table -->
<div class="modal fade" id="deleteModalsearch{{$item->id}}" tabindex="-1" role="dialog"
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

@endforeach
<script>
    const selectAllChheckbox = document.getElementById('selectAl');
    const chheckboxes = document.querySelectorAll('.checkbox');

    selectAllChheckbox.addEventListener('change', function() {
        chheckboxes.forEach(checkbox => {
            checkbox.checked = selectAllChheckbox.checked;
        });
    });
</script>
<style>
    table td a{
        text-decoration: none !important;
    }
    table td a, table td a strong, table td p {
        color:#323C47 !important;
    }
</style>

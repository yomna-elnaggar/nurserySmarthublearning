<!-- Modal Edit Stock -->
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="editStockModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStockModalLabel">
                    {{ trans('columns.edit_stock') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{ route('stock.update', $item->id) }}" id="editStockForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 
                    <input type="hidden" name="id" value="{{ $item->id }}">

                    <div class="form-group">
                        <label for="editName" class="col-form-label">{{ trans('columns.name') }}</label>
                        <input type="text" name="name" class="form-control" id="editName" value="{{ $item->name }}" placeholder="{{ trans('columns.name') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="editQuantity" class="col-form-label">{{ trans('columns.quantity') }}</label>
                        <input type="number" name="quantity" class="form-control" id="editQuantity" value="{{ $item->quantity }}" placeholder="{{ trans('columns.quantity') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="editPrice" class="col-form-label">{{ trans('columns.price') }}</label>
                        <input type="number" name="price" class="form-control" id="editPrice" value="{{ $item->price }}" placeholder="{{ trans('columns.price') }}" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="editDate" class="col-form-label">{{ trans('columns.date') }}</label>
                        <input type="date" name="date" class="form-control" id="editDate" value="{{ $item->date }}" required>
                    </div>

                    <div class="form-group">
                        <label for="editSupplierId" class="col-form-label">{{ trans('columns.supplier') }}</label>
                        <select name="supplier_id" class="form-control" id="editSupplierId" required>
                            <option value="">{{ trans('columns.select_supplier') }}</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ $item->supplier_id == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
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
                        <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

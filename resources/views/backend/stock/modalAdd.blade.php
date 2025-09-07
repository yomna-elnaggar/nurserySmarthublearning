<!-- Modal Add Stock -->
<div class="modal fade" id="studentModal" tabindex="-1" role="dialog" aria-labelledby="studentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="studentModalLabel">
                    {{ trans('dashboard.add_stock') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{ route('stock.store') }}" id="addStockForm" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="name" class="col-form-label">{{ trans('columns.name') }}</label>
                        <input type="text" name="name" class="form-control" id="name" placeholder="{{ trans('columns.name') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="quantity" class="col-form-label">{{ trans('columns.quantity') }}</label>
                        <input type="number" name="quantity" class="form-control" id="quantity" placeholder="{{ trans('columns.quantity') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="price" class="col-form-label">{{ trans('columns.price') }}</label>
                        <input type="number" name="price" class="form-control" id="price" placeholder="{{ trans('columns.price') }}" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="date" class="col-form-label">{{ trans('columns.date') }}</label>
                        <input type="date" name="date" class="form-control" id="date" required>
                    </div>

                    <div class="form-group">
                        <label for="supplier_id" class="col-form-label">{{ trans('columns.supplier') }}</label>
                        <select name="supplier_id" class="form-control" id="supplier_id" required>
                            <option value="">{{ trans('columns.select_supplier') }}</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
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

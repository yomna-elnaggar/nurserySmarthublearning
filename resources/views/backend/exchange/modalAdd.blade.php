<!-- Modal Add Stock -->
<div class="modal fade" id="studentModal" tabindex="-1" role="dialog" aria-labelledby="studentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="studentModalLabel">
                    {{ trans('dashboard.add_exchange') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{ route('exchange.store') }}" id="addStockForm" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="stock_id_add" class="col-form-label">{{ trans('sidebar.stock') }}</label>
                        <select name="stock_id" class="form-control" id="stock_id_add" required onchange="updateStockMax(this, 'add')">
                            <option value="">{{ trans('columns.select_stock') }}</option>
                            @foreach ($stocks as $stock)
                                <option value="{{ $stock->id }}" data-rest="{{ $stock->rest }}">{{ $stock->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="quantity_add" class="col-form-label">{{ trans('columns.quantity') }}</label>
                        <input type="number" name="quantity" class="form-control" id="quantity_add" placeholder="{{ trans('columns.quantity') }}" required>
                        <div id="quantity_error_add" class="text-danger"></div>
                    </div>
                    

                    <div class="form-group">
                        <label for="date_add" class="col-form-label">{{ trans('columns.date') }}</label>
                        <input type="date" name="date" class="form-control" id="date_add" required>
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

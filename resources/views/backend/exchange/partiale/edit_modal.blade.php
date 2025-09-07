<!-- Modal Edit Stock -->
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="editStockModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStockModalLabel">
                    {{ trans('columns.edit_exchange') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{ route('exchange.update', $item->id) }}" id="editStockForm_{{ $item->id }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <div class="form-group">
                        <label for="stock_id_{{ $item->id }}" class="col-form-label">{{ trans('sidebar.stock') }}</label>
                        <select name="stock_id" class="form-control" id="stock_id_{{ $item->id }}" required onchange="updateStockMax(this, '{{ $item->id }}')">
                            <option value="">{{ trans('columns.select_stock') }}</option>
                            @foreach ($stocks as $stock)
                                <option value="{{ $stock->id }}" data-rest="{{ $stock->rest }}" {{ $item->stock_id == $stock->id ? 'selected' : '' }}>
                                    {{ $stock->name }}
                                </option>

                            @endforeach
                        </select>
                    </div>

                                      <div class="form-group">
                        <label for="quantity_{{ $item->id }}" class="col-form-label">{{ trans('columns.quantity') }}</label>
                        <input type="number" name="quantity" class="form-control" id="quantity_{{ $item->id }}" value="{{ $item->quantity }}" placeholder="{{ trans('columns.quantity') }}" required>
                        <div id="quantity_error_{{ $item->id }}" class="text-danger"></div>
                    </div>

                    <div class="form-group">
                        <label for="editDate_{{ $item->id }}" class="col-form-label">{{ trans('columns.date') }}</label>
                        <input type="date" name="date" class="form-control" id="editDate_{{ $item->id }}" value="{{ $item->date }}" required>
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
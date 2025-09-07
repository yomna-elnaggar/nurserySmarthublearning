<div class="col">
    <form method="GET" class="form">
        <div class="form-row row">
            <div class="form-group col-auto my-0">
                <label for="search" class="sr-only">{{ trans('columns.search') }}</label>
                <input type="text" class="form-control" id="search" name="q"
                    placeholder="{{ trans('columns.search') }}">
            </div>
            <div class="form-group col-auto my-0 ml-2">
                <select class="form-control filterStatus"
                    style="font-weight: 600;
                    color: #7A7A7A;"
                    name="status" id="status">
                    <option value="">{{trans('dashboard.all') }}</option>
                    <option value="active">{{ trans('dashboard.active') }}</option>
                    <option value="inactive">{{ trans('dashboard.inactive') }}</option>
                </select>
            </div>
        </div>
    </form>

</div>

<style>
    #search {
        padding: 16px;
        border-radius: 12px;
        margin-left: 8px;
        color: #7A7A7A;
    }

</style>

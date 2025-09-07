<table class="table table-borderless table-hover">
    <thead style="background: #00b4d31a;">
        <tr>
            <th style="width: 5%;">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="selectAll">
                    <label class="custom-control-label" for="selectAll"></label>
                </div>
            </th>
            <th>{{trans('sidebar.stock') }}</th>
            <th>{{trans('columns.quantity') }}</th>
            <th>{{trans('columns.exchange_by') }}</th>
            <th>{{trans('columns.date') }}</th>
            <th>{{trans('columns.action') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($exchanges as $item)
        <tr>
            <td>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="checked" class="custom-control-input checkbox" id="{{$item->id}}">
                    <label class="custom-control-label" for="{{$item->id}}"></label>
                </div>
            </td>

            <td>
                <div class="row d-flex align-items-baseline">

                   <p class="mb-0"> {{ $item->stock?->name ? $item->stock->name : trans('dashboard.nothing') }}</p>
                </div>
            </td>
            <td>

                <p class="mb-0 text-muted">{{ $item->quantity }}</p>

            </td>
          	<td>
                <p class="mb-0"> 
                    {{ $item->exchangedBy?->name ?? trans('dashboard.nothing') }}
                </p>
            </td>
        
            <td>{{ $item->date }}</td>

            <td>
                <div class="actions">
                    <a href="#" data-toggle="modal" data-target="#editModal{{ $item->id }}"><img
                            src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                    <a data-toggle="modal" data-target="#deleteModal{{ $item->id }}"
                        data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                            alt=""></a>
                </div>
              

            </td>
        </tr>
        @include('backend.exchange.partiale.edit_modal')

        @include('backend.exchange.partiale.delete_modal')


        @endforeach

    </tbody>
</table>


<table class="table table-borderless table-hover">
    <thead style="background: #00b4d31a;">
        <tr>
            <th style="width: 5%;">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="selectAll">
                    <label class="custom-control-label" for="selectAll"></label>
                </div>
            </th>
            <th>{{trans('columns.name') }}</th>
            <th>{{trans('columns.quantity') }}</th>
          	<th>{{trans('columns.rest') }}</th>
            <th>{{trans('columns.price') }}</th>
            <th>{{trans('columns.supplier') }}</th>
            <th>{{trans('columns.date') }}</th>
            <th>{{trans('columns.action') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($stocks as $item)
        <tr>
            <td>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="checked" class="custom-control-input checkbox" id="{{$item->id}}">
                    <label class="custom-control-label" for="{{$item->id}}"></label>
                </div>
            </td>

            <td>
                <div class="row d-flex align-items-baseline">

                    <p class="mb-0"> {{ $item->name }}</p>
                </div>
            </td>
            <td>

                <p class="mb-0 text-muted">{{ $item->quantity }}</p>

            </td>
          	<td>

                <p class="mb-0 text-muted">{{ $item->rest ?? $item->quantity }}</p>

            </td>
            <td>

                <p class="mb-0 text-muted">{{ $item->price }}</p>

            </td>

            <td>
                <p class="mb-0"><a href="#"
                        class="text-decoration-none" style="color:#323C47;">{{ $item->supplier?$item->supplier->name:trans('dashboard.nothing') }}</a></p>
            </td>
            <td>{{ $item->date }}</td>

            <td>
                <div class="actions">
                    <a href="#" data-toggle="modal" data-target="#editModal{{ $item->id }}"><img
                            src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                    <a data-toggle="modal" data-target="#deleteModal{{ $item->id }}"
                        data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                            alt=""></a>
                   <a data-whatever="@mdo" href="{{ route('stock.files', $item->id) }}">
                     <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                       <path d="M10 4L12 6H20C21.1 6 22 6.9 22 8V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4H10ZM4 8V18H20V8H10L8 6H4V8Z"/>
                     </svg>
                  </a>
                </div>
              

            </td>
        </tr>
        @include('backend.stock.partiale.edit_modal')

        @include('backend.stock.partiale.delete_modal')


        @endforeach

    </tbody>
</table>


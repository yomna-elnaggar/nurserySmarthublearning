@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              	<div class="row align-items-center my-4 info-student">
                	<a href="{{ route('group.home') }}" class="text-decoration-none">{{trans('dashboard.back') }}  </a>
                  
              	</div>
                <div class="row align-items-center my-4">
                    <div class="col">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">{{trans('columns.search') }}</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="{{trans('columns.search') }}">
                                </div>
                                <div class="form-group col-auto my-0">
                                    <select class="form-control mx-1"
                                        style="font-weight: 600;
                                        color: #7A7A7A;"
                                        name="rooms" id="rooms">
                                        <option>{{ trans('columns.class_room') }}</option>
                                        @foreach ($classrooms as $row)
                                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <a href="{{route('group-kid.export',$group->id)}}" class="btn"
                            style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;"><span
                                class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}</a>
                    </div>
                </div>
                <!-- table -->
                <div class="card shadow allData">
                    <div class="card-body">
                        <div class="tab-content mb-1" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-all" role="tabpanel"
                                aria-labelledby="pills-all-tab">
                                <table class="table table-borderless table-hover">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="all2">
                                                    <label class="custom-control-label" for="all2"></label>
                                                </div>
                                            </th>

                                            <th>{{ @trans('columns.name') }}</th>
                                            <th>{{ @trans('columns.father') }}</th>
                                            <th>{{ @trans('columns.class_room') }}</th>
                                            <th>{{ @trans('columns.Group') }}</th>
                                            <th>{{ @trans('columns.status') }}</th>
                                            <th>{{ @trans('columns.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kids as $item)
                                            <tr>
                                                <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="2474">
                                                        <label class="custom-control-label" for="2474"></label>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="row d-flex align-items-baseline">
                                                        <div class="avatar avatar-sm mx-2">
                                                            <img src="{{ url($item->image) }}" alt="image"
                                                                class="avatar-img rounded-circle">
                                                        </div>
                                                        <p class="mb-0 text-muted"><a
                                                                href="{{ route('kidProfile', $item->id) }}"><strong>{{ $item->name }}</strong>
                                                            </a></p>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">{{ $item->father }}</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted"><a href="#"
                                                            class="text-muted">{{ $item->classroom_name }}</a></p>
                                                </td>
                                                <td class="text-muted">{{ $item->groups->pluck('name')->implode(', ') }}
                                                </td>
                                                @if ($item->status == 'pending')
                                                    <td><span
                                                            class="badge badge-pill badge-warning">{{ @trans('dashboard.pending') }}</span>
                                                    </td>
                                                @elseif($item->status == 'inactive')
                                                    <td><span
                                                            class="badge badge-pill badge-danger">{{ @trans('dashboard.inactive') }}</span>
                                                    </td>
                                                @else
                                                    <td><span
                                                            class="badge badge-pill badge-success">{{ @trans('dashboard.active') }}</span>
                                                    </td>
                                                @endif

                                                <td>
                                                    <div class="actions">
                                                        <a data-toggle="modal"
                                                            data-target="#deleteModal{{ $item->id }}"
                                                            data-whatever="@mdo" href="javascript:void(0);"><img
                                                                src="{{ asset('asset/assets/images/delete.png') }}"
                                                                alt=""></a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!-- delete Modal  -->
                                            <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1"
                                                role="dialog" aria-labelledby="studentModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="studentModalLabel">
                                                                {{ trans('dashboard.sure_delete_Kid_group') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form class="needs-validation" method="POST"
                                                                action="{{ route('group-kid.destroy') }}"
                                                                id="addnurseryForm" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="id"
                                                                    value="{{ $group->id }}">
                                                                    <input type="hidden" name="kid_id"
                                                                    value="{{ $item->id }}">
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn mb-2 btn-secondary"
                                                                        data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                                    <button type="submit"
                                                                        class="btn mb-2 btn-danger">{{ trans('home_dashboard.Save') }}</button>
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
                        </div>
                    </div>
                </div>
                <div id="mycard" class="card shadow searchData">

                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection
@section('script')
<script>
    $(document).ready(function () {
        $('#search').on('keyup', function () {
            var query = $(this).val();
            var group_id = "{{ $group->id }}";
    
            $.ajax({
                url: "{{ route('group.stfilterSearch') }}",
                type: "GET",
                data: {
                    q: query,
                    group_id: group_id,
                },
                success: function (data) {
                    $('.allData').html(data);
                }
            });
        });
    });
</script> 
<script type="text/javascript">
    $(document).ready(function() {
        $('#rooms').on('change', function() {
            var query = $(this).val();
          
            var group_id = "{{ $group->id }}";
            if (query) {
                $('.allData').hide();
                $('.searchData').hide().html('');

                $.ajax({
                    url: "{{ route('group.stfilterRoom') }}",
                    type: "GET",
                    data: {
                    q: query,
                    group_id: group_id,
                    },
                    success: function(data) {
                        $('.searchData').show().html(data);
                    },
                    error: function(xhr) {
                        console.log('Error:', xhr);
                    }
                });
            } else {
                $('.allData').show();
                $('.searchData').hide().html('');
            }
        });
    });
</script> 
@endsection
<style>
    .card_filter {
        background-color: transparent !important;
        border: 0 !important;

    }

    #search {
        padding: 16px;
        border-radius: 12px;
        margin-left: 8px;
        color: #7A7A7A;
    }

    #status,
    #rooms {
        padding: 3px 1rem;
        border-radius: 12px;
    }
</style>

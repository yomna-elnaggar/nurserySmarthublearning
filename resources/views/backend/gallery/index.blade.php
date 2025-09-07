@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col">
                        <form method="GET" class="form">
                            <div class="form-row row mx-2">
                                <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">{{ trans('columns.search') }}</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="{{ trans('columns.search') }}">
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#folderModal"
                            data-whatever="@mdo"
                            style="padding: 12px 0 12px 0; width: 160px;">{{ trans('dashboard.Add Gallary') }}</button>
                    </div>
                </div>
                <!-- modal Upload Gallery Folder -->
                <div class="modal fade" id="folderModal" tabindex="-1" role="dialog" aria-labelledby="folderModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="folderModalLabel">
                                    {{ trans('dashboard.Add Gallary') }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" method="POST" action="{{route('gallery.store')}}">
                                    @csrf

                                    <div class="form-group mb-3">
                                        <label for="customFile">{{ trans('dashboard.Gallary Name') }}</label>
                                        <div class="custom-file">
                                            <input type="text" class="form-control" name="name" id="name"
                                                placeholder="{{ trans('dashboard.Gallary Name') }}" required>
                                        </div>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="Classroom" class="classroom">{{ @trans('columns.class_room') }}</label>
                                        <select class="form-control" name="classroom_id" id="Classroom" >
                                            @foreach ($classrooms as $item)
                                                <option value="{{$item->id}}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="modal-footer p-0">
                                        <button type="button" class="btn mb-2 btn-secondary"
                                            data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                        <button type="submit"
                                            class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row allData">
                    @foreach ($Gallerise as $item)
                    <div class="col-md-6 col-xl-3 mb-4 folder_des d-flex flex-column">
                        <div class="one"></div>
                        <div class="card shadow">
                            <div class="card-header">
                                <span class="card-title d-flex justify-content-between">
                                    <a href="{{route('gallery.show',$item->id)}}" class="d-flex flex-column text-decoration-none">
                                        <img src="{{ asset('asset/assets/images/gallar.png') }}" alt="..."
                                            class="avatar-img rounded-circle">
                                        <span class="mt-3" style="color: #2A2A2A;font-weight:600">{{$item->name}}</span>
                                    </a>
                                    <div class="file-action">
                                        <button type="button" style="transform: rotate(90deg);"
                                            class="btn btn-link dropdown-toggle more-vertical p-0 text-muted mx-auto"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span class="text-muted sr-only">Action</span>
                                        </button>
                                        <div class="dropdown-menu m-2">
                                            <a class="dropdown-item" data-toggle="modal" data-target="#editgalleryModal{{$item->id}}"
                                                    href="javascript:void(0);"><i
                                                    class="fe fe-edit fe-12 mr-4"></i>{{ trans('dashboard.Edit') }}</a>
                                            <a href="javascript:void(0);" class="dropdown-item" data-toggle="modal" data-target="#deleteModal{{ $item->id }}"><i
                                                    class="fe fe-delete fe-12 mr-4"></i>{{ trans('dashboard.Delete') }}</a>
                                                    <a href="{{route('gallery.download',$item->id)}}" class="dropdown-item"><i class="fe fe-download fe-12 mr-4"></i>{{ trans('dashboard.Download') }}</a>
                                        </div>
                                    </div>
                                </span>
                                <div class="d-flex">
                                    <div class="flex-fill">
                                        <small class="mb-0" style="font-weight: 400;">{{$item->medias->count()}} {{ trans('dashboard.items') }}</small>
                                    </div>
                                </div>
                            </div>
                            <!--delete modal table -->
                            @include('backend.gallery.moadlDelete', ['item' => $item])
                            <!-- modal Edit Group -->
                            @include('backend.gallery.modalEdit', ['item' => $item])
                        </div>
                    </div>
                    @endforeach


                </div>
                <div class="row searchResults"></div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script type="text/javascript">
    $(document).ready(function () {
        $('#search').on('keyup', function() {
            var query = $(this).val();
            if (query.length > 0) {
                $.ajax({
                    url: "{{ route('gallery.search') }}",
                    type: "GET",
                    data: {'q': query},
                    success: function(data) {
                        $('.allData').hide();
                        $('.searchResults').show().html(data);
                    },
                    error: function(xhr) {
                        console.log('Error:', xhr);
                    }
                });
            } else {
                $('.allData').show();
                $('.searchResults').hide().html('');
            }
        });
    });
</script>
@endsection


<style>
    #search {
        padding: 16px;
        border-radius: 12px;
        /* margin-left: 8px; */
        color: #7A7A7A;
    }
    .avatar-img {
        width: 48px !important;
        height: 48px !important;

    }

    .folder_des .one {
        width: 50%;
        float: left;
        height: 1px;
        border-bottom: 12px solid #ffffff;
        border-top-right-radius: 8px;
        border-right: 12px solid transparent;
    }

    .folder_des .two {
        width: 100%;
        height: -webkit-fill-available;
        margin-top: 12px;
        position: absolute;
        background-color: #ffffff;
        border-bottom-left-radius: 8px;
        border-bottom-right-radius: 8px;
        border-top-right-radius: 8px;
    }

    .folder_des .card {
        border: none;
    }

    .dropdown-toggle.more-vertical::after {
        font-size: 27px;
    }
</style>

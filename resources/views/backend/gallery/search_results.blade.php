@foreach ($Galleries as $item)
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
                            <a class="dropdown-item" data-toggle="modal" data-target="#editgalleryModalsearch{{$item->id}}"
                                    href="#"><i
                                    class="fe fe-edit fe-12 mr-4"></i>{{ trans('dashboard.Edit') }}</a>
                            <a class="dropdown-item" data-toggle="modal" data-target="#deleteModalsearch{{ $item->id }}"
                                data-whatever="@mdo"><i
                                    class="fe fe-delete fe-12 mr-4"></i>{{ trans('dashboard.Delete') }}</a>
                        </div>
                    </div>
                </span>
                <div class="d-flex">
                    <div class="flex-fill">
                        <small class="mb-0" style="font-weight: 400;">{{$item->medias->count()}} {{ trans('dashboard.items') }}</small>
                    </div>
                </div>
            </div>
            <!--delete modal gallery -->
            <div class="modal fade" id="deleteModalsearch{{ $item->id }}" tabindex="-1" role="dialog"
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
                            <form action="{{ route('gallery.destroy', $item->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item->id }}">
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

             <!-- modal Edit gallery -->
            <div class="modal fade" id="editgalleryModalsearch{{$item->id}}" tabindex="-1" role="dialog"
                aria-labelledby="editgalleryModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editgalleryModalLabel">
                                {{trans('dashboard.Edit')}} </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{route('gallery.update', $item->id)}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="form-group  mb-3">
                                    <label for="name" class="col-form-label name">{{trans('dashboard.Gallary Name')}}</label>
                                    <input type="text" name="name" class="form-control" id="name"
                                        value="{{$item->name}}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="Classroom" class="classroom">{{ @trans('columns.class_room') }}</label>
                                    <select class="form-control" name="classroom_id" id="Classroom" >
                                        @foreach ($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}"
                                                {{ $classroom->id == $item->classroom_id ? 'selected' : '' }}>
                                                {{ $classroom->name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="modal-footer">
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
        </div> 
    </div>
@endforeach

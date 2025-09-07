<div class="tab-pane fade docs" id="pills-document" role="tabpanel" aria-labelledby="pills-document-tab">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center my-4">
                <div class="col">
                    <form class="form m-0">
                        <div class="form-row row">
                            <div class="form-group col-auto my-0 mx-2">
                                <label for="search" class="sr-only">Search</label>
                                <input type="text" class="form-control" id="search1" value=""
                                    placeholder="Search" pwa2-uuid="EDITOR/input-319-E1C-40004-97C" pwa-fake-editor="">
                            </div>
                        </div>
                    </form>

                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-outline-secondary" data-toggle="modal"
                        data-target="#documentModal" data-whatever="@mdo"
                        style="border-color:#DCDCDC;padding: 12px 0 12px 0; width: 160px;border-color:#00B4D3;border-radius:12px;color:#00B4D3;font-weight:600">{{ trans('document.AddDocument') }}</button>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#folderModal"
                        data-whatever="@mdo"
                        style="padding: 12px 0 12px 0; width: 160px;">{{ trans('document.AddFolder') }}</button>
                </div>
            </div>
            <!-- modal Upload Documents -->
            <div class="modal fade" id="documentModal" tabindex="-1" role="dialog"
                aria-labelledby="documentModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="documentModalLabel">
                                {{ trans('document.AddDocument') }}</h5>
                            <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="documentForm" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="kid_id" value="{{ $kid->id }}">
                                <div class="form-group">
                                    <div class="dz-message needsclick">
                                        <div class="dropzone">
                                            <div class="fallback">
                                                <input name="files[]" type="file" class="dropify" multiple>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer p-0">
                                    <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                    <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- modal Upload Folder -->
            <div class="modal fade" id="folderModal" tabindex="-1" role="dialog"
                aria-labelledby="folderModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="folderModalLabel">
                                {{trans('document.AddFolder')}}</h5>
                            <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form  id="folderForm" class="needs-validation" method="POST">
                                @csrf
                                <input type="hidden" name="kid_id" value="{{$kid->id}}">
                                <div class="form-group mb-3">
                                    <label for="customFile">{{trans('document.FolderName')}}</label>
                                    <div class="custom-file">
                                        <input type="text" class="form-control" name="name" id="name"
                                        placeholder="{{trans('document.FolderName')}}" >
                                    </div>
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
            <!----- table ------>
            <div class="card shadow">
                <div class="card-bodyy">
                    <table class="table table-borderless table-hover">
                        <thead style="background: #00b4d31a;">
                            <tr>
                                <th>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="all2">
                                        <label class="custom-control-label" for="all2"></label>
                                    </div>
                                </th>
                                <th>{{ trans('document.Name') }}</th>
                                <th>{{ trans('document.FileSize') }}</th>
                                <th>{{ trans('document.Created') }}</th>
                                <th>{{ trans('document.Download') }}</th>
                                <th>{{ trans('document.Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($combinedData as $item)
                                <tr>
                                    <td>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="2474">
                                            <label class="custom-control-label" for="2474"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="avatar avatar-sm d-flex">
                                            @if (isset($item['name']))
                                                <i class="fe fe-folder f-2x"></i>
                                                <p class="mb-0"><strong><a
                                                            href="{{ route('folder.show', $item['id']) }}">{{ $item['name'] }}</a></strong>
                                                </p>
                                            @else
                                                <i class="fe fe-file f-2x"></i>
                                                <p class="mb-0">
                                                    <strong>{{ $item['filename'] }}</strong>
                                                </p>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if (isset($item['filename'])) 
                                            <p class="mb-0 text-muted">{{ isset($item['filesize']) ? $item['filesize'] . ' MB' : '0 MB' }}</p>
                                        @else 
                                            @if (isset($item['files']) && is_array($item['files']))
                                                <?php
                                                    $totalFileSize = array_sum(array_column($item['files'], 'filesize'));
                                                ?>
                                                <p class="mb-0 text-muted">{{ $totalFileSize }} MB</p>
                                            @else
                                                <p class="mb-0 text-muted">0 MB</p>
                                            @endif
                                        @endif

                                    </td>
                                    <td>
                                        <p class="mb-0">
                                            @if (isset($item['created_at']))
                                                {{ \Carbon\Carbon::parse($item['created_at'])->format('d/m/y') }}
                                            @else
                                                --
                                            @endif
                                        </p>
                                    </td>
                                    <td>
                                        @if (isset($item['filename']))
                                            <a href="{{ route('file.download', ['id' => $item['id']]) }}"
                                                class="btn btn-primary"
                                                style="width: 109px; padding: 4px 16px;">{{ trans('dashboard.Download') }}</a>
                                        @else
                                            <a href="{{ route('folder.download', ['id' => $item['id']]) }}"
                                                class="btn btn-primary"
                                                style="width: 109px; padding: 4px 16px;">{{ trans('dashboard.Download') }}</a>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions">
                                            @if (isset($item['filename']))
                                                <a href="javascript:void(0);" class="delete-btn-file" data-id="{{ $item['id'] }}">
                                                    <img src="{{ asset('asset/assets/images/delete.png') }}" alt="">
                                                </a>
                                            @else
                                                <a href="javascript:void(0);" class="edit-btn-folder" data-toggle="modal" data-target="#folderEditModal{{ $item['id'] }}"
                                                    data-whatever="@mdo">
                                                    <img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="">
                                                </a>
                                                <a href="javascript:void(0);" class="delete-btn-folder" data-id="{{ $item['id'] }}">
                                                    <img src="{{ asset('asset/assets/images/delete.png') }}" alt="">
                                                </a>
                                            @endif
                                        </div>

                                    </td>
                                </tr>
                             <!--    @if (isset($item['name']))-->
                              <!-- modal edit Folder -->
                                <div class="modal fade" id="folderEditModal{{ $item['id'] }}" tabindex="-1" role="dialog"
                                    aria-labelledby="folderModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="folderModalLabel">{{ trans('document.AddFolder') }}</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="folderEditForm{{ $item['id'] }}" class="needs-validation" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="kid_id" value="{{ $kid->id }}">
                                                <input type="hidden" name="id" value="{{ $item['id'] }}">
                                                <div class="form-group mb-3">
                                                    <label for="customFile">{{ trans('document.FolderName') }}</label>
                                                    <div class="custom-file">
                                                        <input type="text" class="form-control" name="name" id="name" value="{{ $item['name'] }}">
                                                    </div>
                                                </div>
                                                <div class="modal-footer p-0">
                                                    <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                    <button type="button" class="btn mb-2 btn-primary save-folder" data-folder-id="{{ $item['id'] }}">{{ trans('home_dashboard.Save') }}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                               <!--  @endif-->
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div> <!-- .col-12 -->

    </div>
</div>

<style>
    table a{
        text-decoration: none !important;
    }
    table td a strong, table td p {
        color:#323C47 !important;
    }
    .btn-outline-secondary:hover {
        background-color: transparent
    }
</style>

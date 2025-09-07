@extends('backend.layout.layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center my-4 info-student">
                <a href="{{ url()->previous() }}" class="text-decoration-none">
                <span>
                    <img src="{{ asset('asset/assets/images/arrow-left.png') }}" alt="{{ $folder->kid->name }}">
                    {{ trans('dashboard.Kid_profile') }} |
                </span>
                </a>
                <span class="nameStd">{{ $folder->kid->name }}</span>
            </div>

        </div> <!-- .col-12 -->
    </div> <!-- .row -->
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-start my-4 info-student">
                <!-- Side view Info Student -->
                @include('backend.center-management.students.partiale.side_info' , ['kid' => $folder->kid])
                <!-- Side view for Add Info Student -->
                <div class="col-md-9">
                    <div class="col p-0">
                        <button type="button" class="btn mb-2 btn-back" style="border-color: #DCDCDC;"
                            onclick="goBack()"><small class="fe fe-arrow-left"></small>Back</button>
                    </div>
                    <div class="card shadow bord">
                        <div aria-labelledby="pills-document-tab">
                            <div class="row justify-content-center">
                                <div class="col-12">
                                    <div class="row align-items-center my-2" style="padding: 1.25rem">

                                        <div class="col">
                                            <form class="form m-0">
                                                <div class="form-row row">
                                                    <div class="form-group col-auto my-0 mx-2">
                                                        <label for="search" class="sr-only">Search</label>
                                                        <input type="text" class="form-control" id="search1"
                                                            value="" placeholder="Search">
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                        <div class="col-auto">

                                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                                data-target="#documentModal"
                                                data-whatever="@mdo">{{ trans('document.AddDocument') }}</button>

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
                                                    <form action="{{ route('file.storeBlade') }}" method="POST"
                                                        enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="folder_id" value="{{ $folder->id }}">
                                                        <div class="form-group">
                                                            <div class="dz-message needsclick">
                                                                <div class="dropzone">

                                                                    <div class="fallback">
                                                                        <input name="files[]" type="file" class="dropify"
                                                                            multiple>
                                                                    </div>
                                                                </div>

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
                                    <div class="card shadow m-3">
                                        <div class="card-body p-0">
                                            <table class="table table-borderless table-hover">
                                                <thead style="background: #00b4d31a;">
                                                    <tr>
                                                        <th>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="all2">
                                                                <label class="custom-control-label"
                                                                    for="all2"></label>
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
                                                    @foreach ($folder->files as $item)
                                                        <tr>
                                                            <td>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input"
                                                                        id="2474">
                                                                    <label class="custom-control-label"
                                                                        for="2474"></label>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="avatar avatar-sm d-flex">
                                                                    <i class="fe fe-file f-2x"></i>
                                                                    <p class="mb-0 text-muted">
                                                                        <strong>{{ $item->filename }}</strong></p>
                                                                </div>

                                                            </td>
                                                            <td>
                                                                <p class="mb-0 text-muted">
                                                                    {{ $item->filesize ? $item->filesize . 'mb' : '0mb' }}</p>
                                                            </td>
                                                            <td>
                                                                <p class="mb-0 text-muted">
                                                                    {{ $item->created_at->format('d/m/y') }}</p>
                                                            </td>

                                                            <td>
                                                                <a href="{{ route('file.download', ['id' => $item['id']]) }}"
                                                                    class="btn btn-primary"
                                                                    style="width: 109px; padding: 4px 16px;">{{ trans('dashboard.Download') }}</a>
                                                            </td>
                                                            <td>
                                                                <div class="actions">

                                                                    <a href="javascript:void(0);" class="delete-btn-file"
                                                                        data-id="{{ $item['id'] }}">
                                                                        <img src="{{ asset('asset/assets/images/delete.png') }}"
                                                                            alt="">
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div> <!-- .col-12 -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .col-12 -->
    </div><!-- .row -->
@endsection


<style>
    .pic-info {
        position: relative;
        display: inline-block;
    }

    .image-wrapper {
        position: relative;
        cursor: pointer;
        width: 100px;
        height: 100px;
    }

    .image-wrapper img {
        width: 100%;
    }

    .kid-image {
        display: block;

    }

    .overlay {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        right: 0;
        background-color: rgba(0, 0, 0, 0.5);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        border-radius: 100%;
        transition: opacity 0.3s;
    }

    .image-wrapper:hover .overlay {
        opacity: 1;
    }

    .sideInfo {
        background-color: #00B4D3;
        border-radius: 12px;
        padding: 40px 48px 40px 48px;
        text-align: center;
    }

    .pic-info {
        display: flex;
        flex-direction: column;
        width: fit-content;
        margin: 0 auto;
    }

    .pic-info span {
        margin-top: 1rem;
        color: #fff !important;
    }

    /* .pic-info span::before {
        display: inline-block;
        margin-right: 4px;
        width: 10px;
        height: 10px;
        margin-right: .5rem;
        background-color: #07FFC3;
        border-radius: 100%;
        font-size: 14px;
        font-family: SimSun, sans-serif;
        line-height: 1;
        content: "";
    } */

    .text-info ul {
        padding-left: 19px;
        padding-right: 19px;
    }

    .text-info ul li {
        color: #fff !important;
        font-weight: 300;
        line-height: 26px;
    }

    .text-info ul li strong {
        color: #fff;
        font-weight: 400;
    }

    .navi-taps .nav-link {
        color: #7A7A7A !important;
        font-size: 16px;
        font-weight: 600;
    }

    .navi-taps .nav-link.active {
        color: #00B4D3 !important;
        background-color: transparent !important;
    }

    .attendance .card-body {
        /* padding: 14px 8px 14px 8px; */
        padding: 14px 30px;
    }

    .attendance .pa-text {
        font-weight: 500;
        text-align: center;
        border-radius: 31px;
        width: fit-content;
    }

    .attendance .parag {
        font-weight: 500;
        text-align: center;
        border-radius: 31px;
        width: fit-content;
        padding: 4px 10px 4px 10px;
    }

    .attendance .shadow {
        border-color: #DCDCDC;
        border-radius: 12px
    }

    .attendance-nav .shadow {
        border-color: #00B4D3;
        border-radius: 12px
    }

    .attendance .absent {
        background: #7a7a7a17;
        color: #7A7A7A;
    }

    .attendance .present {
        background: #31d0aa21;
        color: #31D0AA;
    }

    .attendance .holiday {
        background: #eabb2b17;
        color: #EABB2B;
    }

    .docs table {
        font-size: 14px;
    }
    .btn-back {
    background-color: #00B4D3 !important;
    border-color: #00B4D3 !important;
    color: #FFF !important;
}
    .btn-back:hover {
    background-color: transparent !important;
    border-color: #DCDCDC !important;
    color: #00B4D3 !important;
}
    .docs .avatar i {
        font-size: 23px;
        margin-right: 5px !important;
        color: #00B4D3
    }

    @media (max-width: 768px) {
        .infoStd {
            margin-top: 1rem;
            padding: 0 !important;
        }
    }
</style>

@section('script')
    <script>
        function goBack() {
            window.history.back();
        }

        $(document).ready(function() {
            // Handle file deletion
            $(document).on('click', '.delete-btn-file', function(e) {
                e.preventDefault();
                var itemId = $(this).data('id');
                var url = "{{ route('file.destroy', ':id') }}".replace(':id', itemId);

                console.log('Delete file URL:', url); // Debug log
                console.log('Item ID:', itemId); // Debug log

                if (confirm('Are you sure you want to delete this file?')) {
                    $.ajax({
                        url: url,
                        method: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                $('a[data-id="' + itemId + '"]').closest('tr').remove();
                            } else {
                                alert('Failed to delete file.');
                            }
                        },
                        error: function(xhr) {
                            console.error('AJAX Error:', xhr); // Debug log
                            alert('An unexpected error occurred.');
                        }
                    });
                }
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#kidImageEdit').on('click', function() {
                $('#fileInput').click();
            });

            // Handle the file input change event
            $('#fileInput').on('change', function() {
                var formData = new FormData();
                var file = $('#fileInput')[0].files[0];
                formData.append('image', file);
                formData.append('_token', '{{ csrf_token() }}');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('kids.updateImage', $folder->kid->id) }}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success) {
                            $('#kidImageDisplay').attr('src', response.image_url);
                        } else {
                            alert('Image update failed.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                    }
                });
            });
        });
    </script>
@endsection

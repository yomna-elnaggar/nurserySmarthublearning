


@extends('backend.layout.layout')
@section('links')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col">
                        <a href="{{ route('gallery.index') }}" class="text-decoration-none">
                            <span>
                                <img src="{{ asset('asset/assets/images/arrow-left.png') }}" alt="">
                                <span style="color:#2A2A2A;font-weight:600">{{ $Gallery->name }}</span>
                            </span>
                        </a>

                    </div>
                    <div class="col-auto">
                        <a href="{{route('gallery.download',$Gallery->id)}}" class="btn btn-secondary"
                            style="padding: 12px 0 12px 0; width: 160px;">{{ trans('dashboard.Downloadall') }}</a>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#mediaModal"
                            data-whatever="@mdo"
                            style="padding: 12px 0 12px 0; width: 160px;">{{ trans('dashboard.Add Media') }}</button>
                    </div>
                </div>
                <!-- modal Add media -->
                @include('backend.gallery.modalAddMedia', ['Gallery' => $Gallery])
                <!-- Gallery -->
                <div class="box__gallery d-flex flex-wrap">
                    @foreach ($medias as $item)
                    <div class="item_img_content">
                        <a href="{{ url($item->image) }}" data-lightbox="gallery" data-title="Image Title">
                            <img src="{{ url($item->image) }}" alt="">
                        </a>
                        <a href="{{ url($item->image) }}" download class="download-btn">{{ trans('dashboard.Download') }}</a>
                        <!-- Delete button -->
                        <form method="POST" action="{{ route('gallery.media.delete', $item->id) }}" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">
                               <span class="fe fe-trash-2 fe-16" style="border: 1px solid #DA1414;color: #DA1414; padding: 7px; border-radius: 20px;"></span>
                            </button>
                        </form>
                    </div>

                    @endforeach
                </div>
            </div>
        </div>
		<div style="margin-top: 2rem;display: flex;justify-content: flex-end;">
            {{ $medias->links('backend.center-management.pagination') }}
        </div>
    </div>

@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script>
        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true
        });
    </script>
    <script>
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (confirm('{{ trans('dashboard.Are you sure you want to delete this media?') }}')) {
                    form.submit();
                }
            });
        });
    </script>
@endsection
<style>
    .box__gallery .modal-overlay {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
    }

    .box__gallery .modal-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 90%;
        max-height: 90%;
    }

    .box__gallery .modal-content img {
        width: 100%;
        height: auto;
    }

    .close-modal {
        position: absolute;
        top: 10px;
        right: 20px;
        color: white;
        font-size: 30px;
        cursor: pointer;
    }

    .box__gallery {
        gap: 80px 40px;
    }

    .box__gallery .item_img_content {
        position: relative;
        display: inline-block;
        width: 23%;
        height: 290px;
        overflow: hidden;
        border-radius: 12px;

    }

    .box__gallery .item_img_content img {
        width: 100%;
        height: 100%;
        display: block;
        border-radius: 10px;
        object-fit: cover;
    }

    /* Hidden download button */
    .download-btn {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        padding: 8px 16px;
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        text-align: center;
        text-decoration: none;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
  
  .delete-btn {
        position: absolute;
        top: 10px;
        right: 10px;
       
        color: white;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 16px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    
    .delete-btn i {
        margin: 0;
    }

    /* Show button on hover */
    .item_img_content:hover .download-btn {
        opacity: 1;
    }

    @media (max-width: 1650px) {
        .box__gallery .item_img_content {
            width: 30%;
        }

    }

    @media (max-width: 1200px) {
        .box__gallery .item_img_content {
            width: 21%;
        }

    }

    @media (max-width: 992px) {
        .box__gallery .item_img_content {
            width: 21%;
        }

    }

    @media (max-width: 768px) {
        .box__gallery .item_img_content {
            width: 29%;
        }

    }

    @media (max-width: 670px) {
        .box__gallery .item_img_content {
            width: 100%;
        }

    }
</style>


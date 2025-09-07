<!-- modal Add media -->
<div class="modal fade" id="mediaModal" tabindex="-1" role="dialog"
aria-labelledby="mediaModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="mediaModalLabel">
                {{ trans('dashboard.Add Media') }}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="{{route('gallery.storeMedia')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="gallery_id" value="{{ $Gallery->id }}">
                <div class="form-group mb-3">
                    <div class="dz-message needsclick">
                        <div class="dropzone">

                            <div class="fallback">
                                <input name="files[]" type="file" class="dropify" multiple required>
                            </div>
                        </div>
                    </div>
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

  <!-- delete Modal  -->
  <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1"
    role="dialog" aria-labelledby="studentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="studentModalLabel">
                    {{ trans('dashboard.sure_delete_Kid') }}</h5>
                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST"
                    action="{{ route('kidDeleteRecord') }}"
                    id="addnurseryForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id"
                        value="{{ $item->id }}">
                    <h5 class="modal-title fs-5" id="deleteModal">
                        {{ trans('dashboard.sure_delete_Kid') }}</h5>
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

<div class="tab-pane fade" id="pills-notes" role="tabpanel" aria-labelledby="pills-notes-tab">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center my-4">
                <div class="col"></div>
                <div class="col-auto">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#noteModal" data-whatever="@mdo">
                        {{trans('note.AddNote')}}
                    </button>
                </div>
            </div>

            <!-- Display existing notes -->
            <div id="notes-container" class="row">
                @foreach ($notes as $item)
                <div class="col-md-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <a href="profile-posts.html" class="avatar avatar-md">
                                        <img src="{{ url($item->admin->image) }}" alt="{{ $item->admin->name }}" class="avatar-img rounded-circle">
                                    </a>
                                </div>
                                <div class="col ml-n2 d-flex flex-column">
                                    <strong class="mb-1">{{ $item->admin->name }}</strong>
                                    <small>{{ $item->created_at }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <p>{{ $item->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Modal for adding new note -->
            <div class="modal fade" id="noteModal" tabindex="-1" role="dialog" aria-labelledby="noteModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="noteModalLabel">{{trans('note.AddNote')}}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="noteForm">
                                @csrf
                                <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">
                                <div class="form-group mb-3">
                                    <label for="example-textarea">{{ trans('note.Description') }}</label>
                                    <textarea class="form-control" name="description" id="description" rows="4"></textarea>
                                </div>
                                <div class="modal-footer p-0">
                                    <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                    <button type="button" id="saveNote" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- .col-12 -->
    </div>
</div>


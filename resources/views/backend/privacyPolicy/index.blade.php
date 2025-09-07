@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-Policys-center my-4">
                    <div class="col"></div>
                </div>

                <!-- Policy Table -->
                <div class="card shadow allData">
                    <div class="card-body">
                        <div class="tab-content mb-1" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-all" role="tabpanel" aria-labelledby="pills-all-tab">
                                <table class="table table-borderless table-hover">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="all2">
                                                    <label class="custom-control-label" for="all2"></label>
                                                </div>
                                            </th>
                                            <th>{{ trans('columns.name') }}</th>
                                            <th>{{ trans('columns.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="check{{ $Policy->id }}">
                                                    <label class="custom-control-label" for="check{{ $Policy->id }}"></label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="row d-flex align-items-baseline">
                                                    <p class="mb-0 text-muted">{!! $Policy->description !!}</p>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <a href="#" data-toggle="modal" data-target="#editModal{{ $Policy->id }}">
                                                        <img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="">
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Modal for Editing Policy -->
                                        <div class="modal fade" id="editModal{{ $Policy->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editModalLabel">{{ trans('dashboard.edit_staff') }}</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form method="POST" action="{{ route('police.update', $Policy->id) }}" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="form-group">
                                                                <label for="editDescription{{ $Policy->id }}" class="col-form-label">{{ trans('columns.description') }}</label>
                                                                <textarea name="description" class="form-control summernote" id="editDescription{{ $Policy->id }}">{{ $Policy->description }}</textarea>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                                <button type="submit" class="btn btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End of Edit Modal -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
@endsection

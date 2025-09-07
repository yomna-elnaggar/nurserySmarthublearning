@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="account-tab" data-toggle="tab" href="#Account"
                                            role="tab" aria-controls="account" aria-selected="true">{{ trans('navbar.Profile') }}</a>
                                    </li>
                                    
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade active show" id="account" role="tabpanel"
                                        aria-labelledby="account-tab">
                                        <form action="{{ route('admin.Profile.update') }}" method="POST"
                                        id="uploadForm" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row mt-5 align-items-center">
                                                <div class="col-md-2 d-flex justify-content-center align-self-baseline">
                                                    <div class="text-center mb-5">
                                                        <div class="avatar avvt avatar-xl">
                                                            <div class="avatar-wrapper avwrapp">
                                                                @if($authAdmin && $authAdmin->image)
                                                                    <img id="image" src="{{ url($authAdmin->image) }}" style="object-fit: contain;" alt="picture" class="avatar-img rounded-circle">
                                                                @else
                                                                    <img id="image" src="{{ asset('upload/logo/logo.png') }}" style="object-fit: contain;" alt="default picture" class="avatar-img rounded-circle">
                                                                @endif

                                                                <div class="avatar-overlay" id="edit-image">
                                                                    <i class="fe fe-edit"></i>
                                                                </div>
                                                                <input type="file" id="image-input" style="display: none;">
                                                            </div>
                                                            <input type="file" id="fileInput" name="image" style="display: none;" accept="image/*" >
                                                        </div>
                                                        {{-- <div class="col-md-12">
                                                            <h4 class="mb-1">Brown, Asher</h4>
                                                            <p class="small mb-3"><span
                                                                    class="badge badge-dark">Admin</span></p>
                                                        </div> --}}
                                                    </div>
                                                </div>
                                                <div class="col-md-10">
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6">
                                                            <label for="fullname">{{ trans('dashboard.Full_Name') }}</label>
                                                            <input type="text" name="name" id="fullname"
                                                                class="form-control @error('fullName') is-invalid @enderror"
                                                                placeholder="Ahmed"
                                                                value="@isset($authAdmin->name) {{ $authAdmin->name }} @endisset">
                                                            @error('fullName')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                for="Preschool Name">{{ trans('columns.Roles') }}</label>
                                                            <input type="text" name="role" id="Preschool Name"
                                                                class="form-control @error('schoolName') is-invalid @enderror"
                                                                placeholder="{{ trans('columns.Roles') }}"
                                                                value="@isset($authAdmin->roles) {{ $authAdmin->roles->first()->name }} @endisset" readonly >
                                                            @error('schoolName')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label for="inputEmail4">{{ trans('columns.email') }}</label>
                                                            <input type="email" name="email"
                                                                class="form-control @error('email') is-invalid @enderror"
                                                                id="inputEmail4" placeholder="brown@asher.me"
                                                                value="@isset($authAdmin->email) {{ $authAdmin->email }} @endisset">
                                                            @error('email')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                for="custom-phone">{{ trans('columns.phone_number') }}</label>
                                                            <input
                                                                class="form-control input-phoneus @error('phone') is-invalid @enderror"
                                                                name="phone_number"
                                                                value="@isset($authAdmin->phone_number) {{ $authAdmin->phone_number }} @endisset"
                                                                id="custom-phone" placeholder="(987) 654-3210"
                                                                maxlength="14">
                                                            @error('phone')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        
                                                        <div class="form-group col-md-6">
                                                            <label for="password">{{ trans('columns.password') }}</label>
                                                            <input type="password" name="password" id="password"
                                                                class="form-control @error('password') is-invalid @enderror"
                                                                placeholder="Enter password">
                                                            @error('password')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label for="confirm_password">{{ trans('dashboard.Confirm_Password') }}</label>
                                                            <input type="password" name="password_confirmation" id="confirm_password"
                                                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                                                placeholder="Confirm your password">
                                                            @error('password_confirmation')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        
                                                    </div>

                                                </div>
                                                <div class="col-md-12 mt-4 d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-primary">{{ trans('dashboard.Save_Change') }}</button>
                                                </div>
                                            </div>


                                        </form>
                                    </div>
                                   

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    $(document).ready(function(){
    $('#edit-image').on('click', function() {
        $('#image-input').click();
    });

    $('#image-input').on('change', function() {
        var formData = new FormData();
        formData.append('image', $(this)[0].files[0]);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: '{{ route('profile.update.image', $authAdmin->id) }}',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if(response.success) {
                    $('#image').attr('src', response.image_url);
                } else {
                    alert('Failed to update image.');
                }
            }
        });
    });
});
</script>


@endsection


<style>
    .avvt {
        position: relative;
        display: inline-block;
        overflow: hidden;
    }

    .avwrapp {
        position: relative;
        width: 100%;
    }

    .avvt .avatar-img {
        display: block;
        width: 100%;
        /*height: auto;*/
        transition: transform 0.3s ease;
    }

    .avatar-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
    }
    .eye-icon {
            cursor: pointer;
            width: 19px;
            position: absolute;
            right: 23px;
            top: 50%;
            transform: translateY(-7%);
            display: none;
        }
    .avatar-overlay i {
        color: #00B4D3;
        font-size: 24px;
    }

    .avatar:hover .avatar-overlay {
        opacity: 1;
        cursor: pointer;
    }

    .edit-icon {
        color: #fff;
        font-size: 24px;
        transition: transform 0.3s ease;
    }

    .avatar:hover .edit-icon {
        transform: scale(1.2);
    }

    .nav-tabs .nav-link.active {
        color: #00B4D3 !important;
        border-color: #00B4D3 !important;
    }
</style>

@extends('backend.layout.layout')
@php
    use App\Models\Nursery;

    $nurseries = Nursery::where('id', Auth::guard('admin')->user()->nursery_id)->first();
    // dd($schoolName);
@endphp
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
                                            role="tab" aria-controls="account" aria-selected="true">{{ trans('dashboard.nursery information') }}</a>
                                    </li>
                                  {{--
                                    <li class="nav-item">
                                        <a class="nav-link" id="security-tab" data-toggle="tab" href="#security"
                                            role="tab" aria-controls="security" aria-selected="false">Security</a>
                                    </li>
                                  --}}
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade active show" id="account" role="tabpanel"
                                        aria-labelledby="account-tab">
                                        <form action="{{ route('settings.store') }}" method="POST" id="uploadForm"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row mt-5 align-items-center">
                                                <div class="col-md-2 d-flex justify-content-center align-self-baseline">
                                                    <div class="text-center mb-5">
                                                        <div class="avatar avatar-xl avvt">
                                                            <div class="avatar-wrapper avwrapp">
                                                                @if ($details && $details->logo)
                                                                    <img id="avatar"
                                                                        src="{{ asset('upload/logo/' . $details->logo) }}"
                                                                        style="object-fit: contain;" alt="picture"
                                                                        class="avatar-img rounded-circle">
                                                                @else
                                                                    <img id="avatar"
                                                                        src="{{ asset('logo/logo.png') }}"
                                                                        style="object-fit: contain;" alt="default picture"
                                                                        class="avatar-img rounded-circle">
                                                                @endif

                                                                <div class="avatar-overlay" id="edit-avatar">
                                                                    <i class="fe fe-edit"></i>
                                                                </div>
                                                                <input type="file" id="avatar-input"
                                                                    style="display: none;">
                                                            </div>
                                                            <input type="file" id="fileInput" name="logo"
                                                                style="display: none;" accept="image/*">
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
                                                       {{-- <div class="form-group col-md-6">
                                                            <label for="fullname">{{ trans('dashboard.Full_Name') }}</label>
                                                            <input type="text" name="fullName" id="fullname"
                                                                class="form-control @error('fullName') is-invalid @enderror"
                                                                placeholder="name" readonly
                                                                value="@isset($authAdmin->name) {{ $authAdmin->name }} @endisset">
                                                            @error('fullName')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>--}}
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                for="Preschool Name">{{ trans('dashboard.schoolName') }}</label>
                                                            <input type="text" name="schoolName" id="Preschool Name"
                                                                class="form-control @error('schoolName') is-invalid @enderror"
                                                                placeholder="{{ trans('dashboard.schoolName') }}"
                                                                value="@isset($details->schoolName) {{ $details->schoolName }} @endisset">
                                                            @error('schoolName')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label for="inputEmail4">{{ trans('columns.email') }}</label>
                                                            <input type="email" name="email"
                                                                class="form-control @error('email') is-invalid @enderror"
                                                                id="inputEmail4" placeholder="brown@asher.me"
                                                                value="@isset($details->email) {{ $details->email }} @endisset">
                                                            @error('email')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                for="custom-phone">{{ trans('columns.phone_number') }}</label>
                                                            <input
                                                                class="form-control input-phoneus @error('phone') is-invalid @enderror"
                                                                name="phone"
                                                                value="@isset($details->phone) {{ $details->phone }} @endisset"
                                                                id="custom-phone" placeholder="(987) 654-3210"
                                                                maxlength="14">
                                                            @error('phone')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                for="custom-LandLine">{{ trans('dashboard.Land_Line') }}</label>
                                                            <input
                                                                class="form-control input-phoneus @error('land_line') is-invalid @enderror"
                                                                name="land_line" value="@isset($details->land_line) {{ $details->land_line }} @endisset"
                                                                id="custom-LandLine" maxlength="7">
                                                            @error('land_line')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                for="inputAddress5">{{ trans('dashboard.Address') }}</label>
                                                            <input type="text"
                                                                class="form-control @error('address') is-invalid @enderror"
                                                                name="Address" id="inputAddress5"
                                                                value="@isset($details->Address) {{ $details->Address }} @endisset"
                                                                placeholder="P.O. Box 464, 5975 Eget Avenue">
                                                            @error('Address')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label
                                                                for="facbooklink">{{ trans('dashboard.Facebook_Page') }}</label>
                                                            <input type="text" name="facebook_link" id="facebook_link"
                                                                class="form-control @error('facebook_link') is-invalid @enderror"
                                                                value="@isset($details->facebook_link) {{ $details->facebook_link }} @endisset"
                                                                placeholder="https://www.facebook/hdcfyxuxcyu">
                                                            @error('facebook_link')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        {{-- <div class="form-group col-md-6">
                                                            <label
                                                                for="inputZip5">{{ trans('dashboard.Post_Code') }}</label>
                                                            <input type="text" name="postCode"
                                                                class="form-control @error('postCode') is-invalid @enderror"
                                                                id="inputZip5" placeholder="982326" maxlength="6"
                                                                value="@isset($details->post_code) {{ $details->post_code }} @endisset">
                                                            @error('postCode')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div> --}}
                                                    </div>

                                                </div>
                                                <div class="col-md-12 mt-4 d-flex justify-content-end">
                                                    <button type="submit"
                                                        class="btn btn-primary">{{ trans('dashboard.Save_Change') }}</button>
                                                </div>
                                            </div>


                                        </form>
                                    </div>
                                  	{{--
                                    <div class="tab-pane fade" id="security" role="tabpanel"
                                        aria-labelledby="security-tab">


                                        <div class="row justify-content-start mx-5">
                                            <div class="col-md-12">
                                                <h5 class="mb-2 mt-2">{{ trans('dashboard.Security_Settings') }}</h5>
                                                <p>{{ trans('dashboard.These settings are helps you keep your account secure.') }}
                                                </p>
                                            </div>
                                            <form action="{{ route('settings.secureity') }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="col-12 col-lg-10 col-xl-8">

                                                    <div class="my-4">
                                                        <div class="list-group mb-5">
                                                            <div class="row align-items-center">
                                                                <div class="col">
                                                                    <strong class="mb-2">2FA Authentication</strong>
                                                                    <span
                                                                        class="badge badge-pill badge-success">{{ trans('dashboard.Enabled') }}</span>
                                                                    <p class="text-muted mb-0">
                                                                        {{ trans('dashboard.Enable or disable two factor authentication.') }}
                                                                    </p>
                                                                </div> <!-- .col -->
                                                                <div class="col-auto">
                                                                    <button
                                                                        class="btn btn-primary btn-sm">{{ trans('dashboard.Disable') }}</button>
                                                                </div> <!-- .col -->
                                                            </div> <!-- .row -->
                                                        </div> <!-- .list-group -->
                                                        <hr class="my-4">
                                                        <div class="row mb-4">
                                                            <div class="col-md-12">
                                                                <h3 class="mb-3">
                                                                    {{ trans('dashboard.Change_Password') }}</h3>
                                                            </div>
                                                            <div class="col-md-6">

                                                                <div class="form-group">
                                                                    <label
                                                                        for="passwordOld">{{ trans('dashboard.Old_Password') }}</label>
                                                                    <input type="password" class="form-control"
                                                                        id="passwordOld" value="{{ $authAdmin }}">

                                                                </div>
                                                                <label
                                                                    for="passwordNew">{{ trans('dashboard.New_Password') }}</label>
                                                                <div class="form-group d-flex align-items-center">
                                                                    <input type="password" name="password"
                                                                        class="form-control pr-5 @error('password') is-invalid @enderror"
                                                                        id="passwordNew">
                                                                    <img src="{{ asset('asset/assets/images/eye-close.png') }}"
                                                                        id="eyeIcon" class="eye-icon">
                                                                </div>
                                                                @error('password')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                                <label
                                                                    for="passwordConfirm">{{ trans('dashboard.Confirm_Password') }}</label>
                                                                <div class="form-group d-flex align-items-center">
                                                                    <input type="password" name="password_confirmation"
                                                                        class="form-control pr-5 @error('password') is-invalid @enderror"
                                                                        id="passwordConfirm">
                                                                    @error('password_confirmation')
                                                                        <div class="alert alert-danger">{{ $message }}
                                                                        </div>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p class="mb-2">
                                                                    {{ trans('dashboard.Password_requirements') }}</p>
                                                                <p class="small text-muted mb-2">
                                                                    {{ trans('dashboard.To create a new password, you have to meet all of the following requirements:') }}
                                                                </p>
                                                                <ul class="small text-muted pl-4 mb-0">
                                                                    <li>{{ trans('dashboard.Minimum 8 character') }}</li>
                                                                    <li>{{ trans('dashboard.At least one special character') }}
                                                                    </li>
                                                                    <li>{{ trans('dashboard.At least one number') }}</li>
                                                                    <li>{{ trans('dashboard.Can’t be the same as a previous password') }}
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div> <!-- /.card-body -->
                                                </div> <!-- /.col-12 -->
                                                <div class="col-md-12 mt-4 d-flex justify-content-end">
                                                    <button type="submit"
                                                        class="btn btn-primary">{{ trans('dashboard.Save_Change') }}</button>
                                                </div>
                                            </form>
                                        </div>



                                    </div>
                                  --}}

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
        $(document).ready(function() {
            $('#edit-avatar').on('click', function() {
                $('#avatar-input').click();
            });

            $('#avatar-input').on('change', function() {
                var formData = new FormData();
                formData.append('avatar', $(this)[0].files[0]);
                formData.append('_token', '{{ csrf_token() }}');

                $.ajax({
                    url: '{{ route('update.avatar') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success) {
                            $('#avatar').attr('src', response.avatar_url);
                        } else {
                            alert('Failed to update avatar.');
                        }
                    }
                });
            });
        });
    </script>
    <script>
        let eyeIcon = document.getElementById('eyeIcon');
        let passNew = document.getElementById('passwordNew');

        passNew.addEventListener('input', () => {
            if (passNew.value) {
                eyeIcon.style.display = 'block';
            } else {
                eyeIcon.style.display = 'none';
            }
        });

        eyeIcon.onclick = () => {
            if (passNew.type === "password") {
                passNew.type = "text";
                eyeIcon.src = "{{ asset('asset/assets/images/eye-open.png') }}";
            } else {
                passNew.type = "password";
                eyeIcon.src = "{{ asset('asset/assets/images/eye-close.png') }}";
            }
        }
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
        /*width: 100%;*/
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

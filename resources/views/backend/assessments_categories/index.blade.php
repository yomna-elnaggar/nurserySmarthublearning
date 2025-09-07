@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4 respSubj">
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary w-auto" data-toggle="modal" data-target="#CategoryModal"
                            data-whatever="@mdo">{{trans('dashboard.Add Assessment Category') }}</button>
                    </div>
                </div>

                <!-- modal Add assessment_categories -->
                @include('backend.assessments_categories.modalAdd')
                <!-- Class Room -->
                <div class="row allData">
                    @isset($assessmentsCategories)
                        @forelse ($assessmentsCategories as $key => $item)
                            <div class="col-md-3 mb-4 modifyCategory">
                                <div class="card shadow markE">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <span class="h5 mb-1 d-flex justify-content-between align-items-baseline">
                                                    <div style="color:#2A2A2A; font-weight:600">{{$item->name}}</div>
                                                    <div class="actions d-flex align-items-center">
                                                        <a href="#" data-toggle="modal" data-target="#editCategoryModal{{ $item->id }}"><img
                                                                src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                                                        <a data-toggle="modal" data-target="#deleteModal{{ $item->id }}"
                                                            data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                                                alt=""></a>
                                                    </div>
                                                </span>

                                                <p class="small text-muted mb-0 mt-2">
                                                    @if ($item->status == 'active')
                                                    <span class="badge badge-pill badge-success">{{ trans('dashboard.active') }}</span>
                                                    @else
                                                        <span class="badge badge-pill badge-danger">{{ trans('dashboard.inactive') }}</span>
                                                    @endif
                                                </p>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--delete modal table -->
                            @include('backend.assessments_categories.modalDelete', ['item' => $item])
                            <!-- modal Edit Subjects -->
                            @include('backend.assessments_categories.modalEdit', ['item' => $item])
                        @empty
                            <div class="col-md-12 mb-4">
                                <div class="card shadow">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-12">
                                                {{trans('dashboard.There are no Assessment Category') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    @endisset
                </div>
                <div id="mycard" class="row searchData"></div>
                {{-- {{ $subject->links('backend.center-management.pagination') }} --}}
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection

@section('script')
{{-- Filter Live Search --}}
<script type="text/javascript">

    $(document).ready(function () {
        $(window).keydown(function(event){
            if(event.keyCode == 13) {
              event.preventDefault();
              return false;
            }
        });
        $('#search').on('keyup', function(){
            var value = $(this).val();
            if(value){
                $('.allData').hide();
                $('.searchData').show();
            }
            else{
                $('.allData').show();
                $('.searchData').hide();
            }
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "get",
                url: "{{ route('subjects.filterSearch') }}",
                data: {'q':value},

                success: function (data) {
                    // console.log(data);
                    $('#mycard').html(data);
                }
            });
        });
    });
</script>
{{-- Filter Status --}}
<script type="text/javascript">

    $(document).ready(function () {
        $('#status').on('change', function(){
            var value = $(this).val();
            if(value) {
                $('.allData').hide();
                $('.searchData').show();
            }
            else{
                $('.allData').show();
                $('.searchData').hide();
            }
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "get",
                url: "{{ route('subjects.filterStatus') }}",
                data: {'status':value},

                success: function (data) {
                    // console.log(data);
                    $('#mycard').html(data);
                }
            });
        });
    });
</script>
@endsection

<style>
    .btnSubjects {
        color: #00B4D3 !important;
    }
    .modifySubjects {
        padding-left: 5px !important;
        padding-right: 5px !important;
    }
    .btnSubjects:hover {
        color: #40cee7 !important;
    }
    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url('{{asset('asset/assets/images/arrow-circle-right.png')}}');
        background-repeat: no-repeat;
        background-position: right center;
        padding-right: 20px;
    }
    #status,
    #rooms {
        padding: 3px 34px 3px 16px;
        border-radius: 12px;
    }
    @media (max-width:768px) {
        .respSubj{
            flex-direction: column;
        }
        .form .form-group{
            width: 100%;
        }
         #status {
            margin-top: 10px !important;
            margin-bottom: 10px !important;
        }
    }
</style>

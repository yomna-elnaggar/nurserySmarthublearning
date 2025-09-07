@extends('backend.layout.layout')
@section('links')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    @include('backend.center-management.search')
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#classroomModal"
                            data-whatever="@mdo">{{trans('dashboard.Add Classroom')}}</button>
                    </div>
                </div>

                <!-- modal Add Classrooms -->
                @include('backend.center-management.classrooms.modalAdd', ['subjects' => $subjects])
                <!-- Class Room -->
                <div class="row allData">
                    @isset($classrooms)
                        @forelse ($classrooms as $key => $item)
                            <div class="col-md-4 mb-4">
                                <div class="card shadow markE">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col">

                                                <span class="h5 mb-1 d-flex justify-content-between align-items-baseline">
                                                    <div style="color:#2A2A2A; font-weight:600">{{$item->name}}</div>
                                                    <div class="actions">
                                                        <a href="#" data-toggle="modal" data-target="#editclassroomModal{{$item->id}}"><img
                                                                src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                                                        <a data-toggle="modal" data-target="#deleteModal{{ $item->id }}"
                                                            data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                                                alt=""></a>
                                                    </div>
                                                </span>
                                                <p class="small mb-2 textC">
                                                    <a href="{{route('classrooms.showKid', $item->id)}}" class="text-decoration-none">
                                                        {{ $item->kids?$item->kids->count():0 }} {{trans('dashboard.kids')}} </a>

                                                    <a href="{{route('classrooms.showTeacher', $item->id)}}" class="text-decoration-none mx-2">
                                                        {{ $item->teachers?$item->teachers->count():0 }} {{trans('dashboard.teachers')}} </a>
                                                </p>
                                                @if ($item->status == 'active')
                                                    <span class="badge badge-pill badge-success">{{trans('dashboard.active') }}</span>
                                                @else
                                                    <span class="badge badge-pill badge-danger">{{trans('dashboard.inactive') }}</span>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--delete modal table -->
                            @include('backend.center-management.classrooms.moadlDelete', ['item' => $item])
                            <!-- modal Edit Group -->
                            @include('backend.center-management.classrooms.modalEdit', ['item' => $item])
                        @empty
                            <div class="col-md-12 mb-4">
                                <div class="card shadow">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-12">
                                                {{trans('dashboard.There are no Classrooms') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforelse

                    @endisset


                </div>
                <div id="mycard" class="row searchData"></div>
                {{ $classrooms->links('backend.center-management.pagination') }}
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.1.0/dist/js/multi-select-tag.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
    $('.js-example-basic-multiple').select2();
});
</script>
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
                url: "{{ route('classrooms.filterSearch') }}",
                data: {'q':value},

                success: function (data) {
                    console.log(data);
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
                url: "{{ route('classrooms.filterStatus') }}",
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
</style>

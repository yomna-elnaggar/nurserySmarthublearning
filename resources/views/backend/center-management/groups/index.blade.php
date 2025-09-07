@extends('backend.layout.layout')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        @isset($group)
        <div class="col-12">
            <div class="row align-items-center my-4">
                @include('backend.center-management.search')
                <div class="col-auto">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#groupModal"
                        data-whatever="@mdo">{{trans('dashboard.Add Group')}}</button>
                </div>
            </div>


            <!-- modal Add Group -->
            @include('backend.center-management.groups.modalAdd')
            <!-- Class Room -->
            <div class="row allData">
                @isset($group)
                @forelse ($group as $key => $item)
                <div class="col-md-4 mb-4">
                    <div class="card shadow markE">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col">
                                    <span class="h5 mb-1 d-flex justify-content-between align-items-baseline">
                                        <div style="color:#2A2A2A; font-weight:600">{{$item->name}}</div>
                                        <div class="actions">
                                            <a href="#" data-toggle="modal" data-target="#editgroupModal{{$item->id}}"><img
                                                    src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                                            <a data-toggle="modal" data-target="#deleteModal{{ $item->id }}"
                                                data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                                    alt=""></a>
                                        </div>

                                    </span>
                                    <p class="small mb-2 textC">
                                        <a href="{{route('group.showKid', $item->id)}}" class="text-decoration-none">
                                            {{ $item->kids?$item->kids->count():0 }} {{trans('dashboard.kids')}} </a>
                                    </p>
                                    @if ($item->status == 'active')
                                    <span class="badge badge-pill badge-success">{{trans('dashboard.active') }}</span>
                                    @else
                                    <span class="badge badge-pill badge-danger">{{trans('dashboard.inactive') }}</span>
                                    @endif

                                </div>

                                <div class="col-md-12">
                                    <button type="button" class="btn btn-primary editBtnGroup w-100 mt-4"
                                        data-toggle="modal" data-target="#AddStudentIntoGroupModal{{$item->id}}"
                                        data-whatever="@mdo">{{trans('dashboard.add_Kids') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--delete modal table -->
                @include('backend.center-management.groups.moadlDelete', ['item' => $item])
                <!-- modal Edit Group -->
                @include('backend.center-management.groups.modalEdit', ['item' => $item])
                <!-- modal Add Student into group -->
                <!-- Modal Add Student into Group -->
                <div class="modal fade" id="AddStudentIntoGroupModal{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="AddStudentIntoGroupModalLabel{{$item->id}}" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="AddStudentIntoGroupModalLabel{{$item->id}}">
                                    {{ @trans('dashboard.add_Kids') }}
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('group-kid.store', ['group_id' => $item->id]) }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <select class="form-control" name="classroom" id="modalclassroom{{$item->id}}">
                                                <option value="">{{ trans('columns.class_room') }}</option>
                                                <option value="">{{trans('dashboard.all') }}</option>
                                                @foreach ($classrooms as $row)
                                                    <option value="{{ $row->id }}">{{ $row->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-auto">

                                            <label for="modalsearch{{$item->id}}" class="sr-only">{{ trans('columns.search') }}</label>
                                            <input type="text" class="form-control" id="modalsearch{{$item->id}}" placeholder="{{ trans('columns.search') }}">

                                        </div>
                                    </div>
                                    <div class="row p-4" id="studentList{{$item->id}}">
                                        <!-- Filtered students will be loaded here -->
                                    </div>
                                    {{-- //<input type="hidden" name="kids[]" id="selectedKids{{$item->id}}" value=""> --}}
                                    <div class="modal-footer">
                                        <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                
                @empty
                <div class="col-md-12 mb-4">
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    {{trans('dashboard.There are no groups') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforelse
                @endisset
            </div>
            <div id="mycard" class="row searchData"></div>
            {{ $group->links('backend.center-management.pagination') }}
        </div>
        @endisset
    </div>
</div>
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
                url: "{{ route('group.filterSearch') }}",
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
                url: "{{ route('group.filterStatus') }}",
                data: {'status':value},

                success: function (data) {
                    // console.log(data);
                    $('#mycard').html(data);
                }
            });
        });
    });
</script>
<script type="text/javascript">

    $(document).ready(function () {
        $(window).keydown(function(event){
            if(event.keyCode == 13) {
              event.preventDefault();
              return false;
            }
        });
        $('#searchKids').on('keyup', function(){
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
                url: "{{ route('students.filterSearch') }}",
                data: {'q':value},

                success: function (data) {
                    console.log(data);
                    $('#mycard').html(data);
                }
            });
        });
    });
</script>


{{-- Pagination --}}

{{-- <script type="text/javascript">
    $(document).on('click', '.pagination a', function(event) {
        event.preventDefault();
       
        // Get the base URL for pagination endpoint from your Laravel route
        

        // Get the page number from the pagination link's data attribute
        var page = $(this).data('page');

        // Construct the full URL with page number and groupId
        var url = baseUrl + '?page=' + page;

        // Call function to fetch data with the constructed URL
        fetchKids(url);
    });

    function fetchKids(url) {
        $.ajax({
            url: url,
            success: function(data) {
                $('#kidsList').html(data);
            }
        });
    }
</script> --}}

<script type="text/javascript">
    $(document).ready(function () {
        // Use event delegation for dynamically created elements
        $(document).on('change keyup', '[id^=modalclassroom], [id^=modalsearch]', function(){
            // Extract the item ID from the ID attribute
            var id = $(this).attr('id').match(/\d+$/)[0];
            
            var classroomId = $('#modalclassroom' + id).val();
            var searchTerm = $('#modalsearch' + id).val();
            
            console.log("Classroom ID:", classroomId);
            console.log("Search Term:", searchTerm);
            
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "GET",
                url: "{{ route('group.filterStudents') }}",
                data: {
                    classroom_id: classroomId,
                    search_term: searchTerm,
                    id :id
                },
                success: function (data) {
                    console.log("AJAX success:", data);
                    $('#studentList' + id).html(data);
                },
                error: function (xhr, status, error) {
                    console.log("AJAX error:", status, error);
                }
            });
        });

        // Prevent form submission with Enter key
        $(window).keydown(function(event){
            if(event.keyCode == 13) {
              event.preventDefault();
              return false;
            }
        });
    });
</script>
>


@endsection

<style>
    .btnSubjects {
        color: #00B4D3 !important;
    }

    .btnSubjects:hover {
        color: #40cee7 !important;
    }

    .editBtnGroup {
        color: #00B4D3 !important;
        background-color: transparent !important;
        transition: .5s all;
        padding: 7px 22px 7px 22px !important;
    }

    .editBtnGroup:hover {
        color: #FFF !important;
        background-color: #00B4D3 !important;
        transition: .5s all;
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

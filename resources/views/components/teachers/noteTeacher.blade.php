@foreach ($notes as $item)
<div class="col-md-4">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row align-items-center">
                <div class="col-auto">
                    <a href="profile-posts.html" class="avatar avatar-md">
                        <img src="{{url($item->admin->image)}}"
                            alt=" {{ $item->admin->name}}"
                            class="avatar-img rounded-circle">
                    </a>
                </div>
                <div class="col ml-n2 d-flex flex-column">
                    <strong class="mb-1">
                        {{ $item->admin->name}}
                    </strong>
                    <small>{{$item->created_at}}</small>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-auto">

                    <p>{{$item->description}}</p>
   </div>
            </div>
        </div> <!-- / .card-body -->
    </div>

</div>
@endforeach
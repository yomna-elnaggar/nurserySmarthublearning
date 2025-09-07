<nav class="topnav navbar navbar-light">
    <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
        @if(App::getLocale() === 'ar')
      	<img src="{{asset('asset/assets/images/menuRtl.png')}}" width="20" height="20" alt="menu">
      	@else
      	<img src="{{asset('asset/assets/images/menu.png')}}" width="20" height="20" alt="menu">
      	@endif
    </button>
    <form class="form-inline ml-auto searchform text-muted" style="position: relative;">
        <input class="form-control mr-sm-2 bg-transparent border-0 pl-4 text-muted"  id="sidebar-search-input"  style="width:372px;" type="search"
            placeholder="Type something..." aria-label="Search">
        <div id="search-suggestions" style="display: none;"></div>
    </form>
    @if(Auth::guard('admin')->check())
    <ul class="nav align-items-baseline">
        <li class="nav-item dropdown d-flex align-items-center">
            <a class="nav-link dropdown-togglee text-muted pr-0" href="#" id="navbarDropdownMenuLink"
                role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img src="{{asset('asset/assets/images/global.png')}}" style="vertical-align:none;" width="20" height="20" alt="lang">
                <span class="avatar avatar-sm mt-2">
                    {{ LaravelLocalization::getCurrentLocale() === 'ar' ? 'AR' : 'EN' }}
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                <a class="dropdown-item" rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                    {{ $properties['native'] }}
                </a>
                @endforeach
            </div>
        </li>
        @endif

        {{-- <li class="nav-item">
            <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="light">
                <i class="fe fe-sun fe-16"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-muted my-2" href="./#" data-toggle="modal"
                data-target=".modal-shortcut">
                <span class="fe fe-grid fe-16"></span>
            </a>
        </li> --}}
        <li class="nav-item nav-notif">
            <a class="nav-link text-muted my-2" href="./#" data-toggle="modal" data-target=".modal-notif">
              <span class="fe fe-bell fe-16"></span>
              @if(Auth::guard('admin')->check())
                @if(Auth::guard('admin')->user()->unreadNotifications->count() > 0)
                <span class="notification-count">{{ Auth::guard('admin')->user()->unreadNotifications->count() }}</span>
                @endif
              @endif
            </a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-togglee text-muted pr-0" href="#" id="navbarDropdownMenuLink"
                role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="avatar avatar-sm mt-2">
                    {{-- @php
                        use App\Models\Nursery;
                  		use Illuminate\Support\Facades\Auth;

                  		$_CHECK = Auth::user()->nursery_id;
                  		$nursery = Nursery::find($_CHECK);
                        //$nursery = Nursery::select('id','image', 'name')->first();

                  		$isSuperAdmin = Auth::guard('superAdmin')->check();
                  		if($isSuperAdmin) {
                  			$name = 'SuperAdmin';
                  		} else {

                  			$name = $nursery->name;
                  		}
                    @endphp --}}

                    @if (Auth::guard('superAdmin')->check())
                    <img src="{{ asset('logo/logo.png') }}" alt="logo" class="avatar-img rounded-circle">
                    @elseif (Auth::guard('admin')->check())
                        @php
                            $admin = Auth::guard('admin')->user();
                            $imagePath = $admin->image ? url($admin->image) : asset('default-avatar.png');
                        @endphp
                        <img src="{{ $imagePath }}" alt="{{ $admin->name }}" class="avatar-img rounded-circle">
                        {{ $admin->name }}
                    @endif



                </span>

            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                @if(Auth::guard('admin')->check())
                    <a class="dropdown-item" href="{{route('admin.Profile')}}">{{ trans('navbar.Profile') }}</a>
                @elseif (Auth::guard('superAdmin')->check())
                    <a class="dropdown-item" href="#">{{ trans('navbar.Profile') }}</a>
                @endif
                @if(Auth::guard('admin')->check())
                    <a class="dropdown-item" href="{{route('admin.logout')}}">{{ trans('navbar.Logout') }}</a>
                @elseif (Auth::guard('superAdmin')->check())
                    <a class="dropdown-item" href="{{route('super.logout')}}">{{ trans('navbar.Logout') }}</a>
                @endif
            </div>
        </li>
    </ul>
</nav>
<style>
    .nav-notif{
        display: flex;
    justify-content: center;
    align-items: center;
    }


    #search-suggestions {

        background-color: #ffffff;
        border: 1px solid #ddd;
        border-radius: 4px;

        max-height: 100px;
        overflow-y: auto;
        width: 100%;
    }

    #search-suggestions a {
        display: block;
        text-decoration: none;
        color: #333;
    }

    #search-suggestions a:hover {
        background-color: #f1f1f1;
    }

    .notification-count {
    position: relative;
    top: -10px;
    left: -10px;
    background-color: #00bcd4;
    color: white;
    border-radius: 50%;
    padding: 5px 10px;
    font-size: 12px;
    font-weight: bold;
    min-width: 20px;
    height: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#sidebar-search-input').on('input', function() {
            let query = $(this).val();

            if (query.length > 1) {
                $.ajax({
                    url: "{{ route('search') }}", // URL to the search endpoint
                    method: 'GET',
                    data: { 'sidebar-search': query },
                    success: function(results) {
                        // Clear previous suggestions
                        $('#search-suggestions').empty();

                        // Check if results are returned
                        if (results.length > 0) {
                            // Create suggestion items
                            let suggestions = results.map(result =>
                                `<a href="${result.url}">${result.name}</a><br>`
                            ).join('');

                            $('#search-suggestions').html(suggestions).show();
                        } else {
                            // No results found
                            $('#search-suggestions').html('<p>No results found</p>').show();
                        }
                    },
                    error: function(xhr) {
                        console.error('Error occurred:', xhr.statusText);
                    }
                });
            } else {
                // Hide suggestions if query is empty or too short
                $('#search-suggestions').hide();
            }
        });
    });
</script>



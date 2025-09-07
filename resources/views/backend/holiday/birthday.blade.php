@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                <div class="form-group col-md-3">
                                    <label for="kid-month">{{ trans('columns.Month') }}</label>
                                    <select class="form-control" id="kid-month" name="month" onchange="this.form.submit()">
                                        @foreach (range(1, 12) as $month)
                                            <?php $monthValue = str_pad($month, 2, '0', STR_PAD_LEFT); ?>
                                            <option value="{{ $monthValue }}" 
                                                    {{ $selectedMonth == $monthValue ? 'selected' : '' }}>
                                                {{ DateTime::createFromFormat('!m', $month)->format('F') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>
                        
                        <h5>{{ trans('dashboard.Upcoming Birthdays') }} - {{ $monthName }}</h5>
                    </div>
                </div>
                
                <!-- table -->
                <div class="card shadow allData">
                    <div class="card-body">
                        <div class="tab-content mb-1" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-all" role="tabpanel"
                                aria-labelledby="pills-all-tab">
                                <table class="table table-borderless table-hover">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>{{ trans('columns.name') }}</th>
                                            <th>{{ trans('columns.class_room') }}</th>
                                            <th>{{ trans('invoice.Date') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($currentMonthKids as $item)
                                            <tr>
                                                <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="kid{{ $item->id }}">
                                                        <label class="custom-control-label" for="kid{{ $item->id }}"></label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="row d-flex align-items-baseline">
                                                        <div class="avatar avatar-sm mx-2">
                                                            <img src="{{ url($item->image) }}" alt="image"
                                                                class="avatar-img rounded-circle">
                                                        </div>
                                                        <p class="mb-0 text-muted">
                                                            <a href="{{ route('kidProfile', $item->id) }}">
                                                                <strong>{{ $item->name }}</strong>
                                                            </a>
                                                        </p>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">
                                                        {{ $item->classroom ? $item->classroom->name : '----' }}
                                                    </p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">{{ $item->birth_date }}</p>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection

@section('script')
@endsection

<style>
    .card_filter {
        background-color: transparent !important;
        border: 0 !important;
    }

    #search {
        padding: 16px;
        border-radius: 12px;
        margin-left: 8px;
        color: #7A7A7A;
    }

    #status, #rooms {
        padding: 3px 1rem;
        border-radius: 12px;
    }
</style>

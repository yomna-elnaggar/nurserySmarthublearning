@extends('backend.layout.layout')

@section('content')
<div class="tab-pane fade active show" id="students-app" role="tabpanel" aria-labelledby="students-app-tab">
    <div class="row">
        <div class="col-md-5 mt-3 mb-3 box-cardd" style="overflow: hidden;">
            <a href="{{ route('makeCards.show', ['card' => 'card_one']) }}">
                <img src="{{ asset('cards/card_one.jpg') }}" class="imgCard" alt="">
            </a>
        </div>
        <div class="col-md-5 mt-3 mb-3 box-cardd" style="overflow: hidden;">
            <a href="{{ route('makeCards.show', ['card' => 'card_two']) }}">
                <img src="{{ asset('cards/card_two.jpg') }}" class="imgCard" alt="">
            </a>
        </div>
        <div class="col-md-5 mt-3 mb-3 box-cardd" style="overflow: hidden;">
            <a href="{{ route('makeCards.show', ['card' => 'card_three']) }}">
                <img src="{{ asset('cards/card_three.jpg') }}" class="imgCard" alt="">
            </a>
        </div>
    </div>
</div>

<style>
    .box-cardd{
        width: 531px !important;
        height: 531px !important;
        background-color: #f8f9fa !important;
        padding: 25px !important;
        border-radius: 12px !important;
        margin-left: 20px;
        margin-right: 20px;
        text-align: center;
    }
    .box-cardd img {
        height: -webkit-fill-available;
    }
</style>

@endsection

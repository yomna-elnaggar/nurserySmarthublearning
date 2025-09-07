@extends('backend.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 p-0">

                <div class="row align-items-center my-4">
                    <div class="col">
                         <a href="{{ url()->previous() }}" class="text-decoration-none">
                        <span>
                            <img src="http://127.0.0.1:8000/asset/assets/images/arrow-left.png" alt="">
                            Back
                        </span>
                    </a>
                    </div>
                    <div class="col-auto">
                        
                    </div>
                </div>

                <div class="row allData">
                       <div class="col-md-12 mb-5">
                        <div class="card">

                            <div class="card-header">
                                <img src="{{ url($assessment->kid->image) }}" alt="Student Photo">
                                <div class="info">
                                    <h2>{{ $assessment->kid->name }}</h2>
                                    <p>Date: {{ $assessment->date }}</p>
                                </div>
                            </div>

                            <div class="section">
                                <h3>Details</h3>
                                <p><strong>Teacher Name</strong> : {{  $assessment->teacher? $assessment->teacher->name : '' }}</p>
                                <p><strong>Subject</strong>:  {{ $assessment->subject ? $assessment->subject->name : '' }}</p>
                                <p><strong>Comment</strong>: {{ $assessment->comment }}</p>
                                <p><strong>Photos</strong>:
                                    @if(isset($assessment->images)  && is_array($assessment->images) && count($assessment->images) > 0)
                                        <a data-toggle="modal" class="btn btn-primary btnPhoto" data-target="#photoModal"
                                            data-whatever="@mdo" href="javascript:void(0);">
                                            View
                                        </a>
                                    @else
                                        <span>No Photos Available</span>
                                    @endif
                                </p>
                            </div>

                            <div class="section">
                                <h3>assessment categories</h3>
                                <ul class="rating-list">
                                    @if(isset($assessment->categories) && is_array($assessment->categories))
                                    @foreach($assessment->categories as $category)
                                        <li><strong>{{ $category['name'] }}</strong>: {{ $category['value'] }}%</li>
                                    @endforeach
                                @endif
                                </ul>
                            </div>

                            <div class="section">
                                <h3>Subject Evaluation</h3>
                                <p>{{ $assessment->subject?->name }}: {{ $assessment->subject_percentage }}%</p>
                            </div>

                            <div class="final-rating">
                                Overall Rating: {{ $assessment->generale_percentage }}%
                            </div>
                        </div>
                    </div>
                  <div class="modal fade" id="photoModal" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="varyModalLabel">View Photos</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                  <div class="row box_imgs">
                                      @if(isset($assessment->images) && is_array($assessment->images) && count($assessment->images) > 0)
                                          @foreach($assessment->images as $image)
                                    		
                                              <div class="col-md-6 mb-4">
                                                  <div class="img_box">
                                                      <img src="{{ url($image) }}" alt="Assessment Image">
                                                  </div>
                                              </div>
                                          @endforeach
                                      @else
                                          <p>No images available to display.</p>
                                      @endif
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

<style>
    .card {
        /* width: 400px; */
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 20px;
        overflow: hidden;
    }

    .card-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        border-bottom: 0 !important;
    }

    .card-header img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin-right: 20px;
        border: 2px solid #ccc;
    }

    .card-header .info {
        line-height: 1.5;
    }

    .card-header .info h2 {
        margin: 0;
        font-size: 18px;
        color: #333;
    }

    .card-header .info p {
        margin: 5px 0 0;
        font-size: 14px;
        color: #2A2A2A;
    }

    .section {
        margin-bottom: 20px;
    }

    .section h3 {
        font-size: 16px;
        margin-bottom: 10px;
        color: #2A2A2A;
        border-bottom: 1px solid #ddd;
        padding-bottom: 5px;
    }

    .section strong {
        color: #2A2A2A;
    }

    .section p {
        margin: 5px 0;
        font-size: 14px;
        color: #7A7A7A;
    }

    .rating-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .rating-list li {
        font-size: 14px;
        margin: 5px 0;
        color: #333;
    }

    .final-rating {
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        color: #00B4D3;
        margin-top: 20px;
    }

    .btnPhoto {
        width: 85px !important;
        font-size: 12px !important;
        padding: 3px !important;
    }

    #search {
        padding: 16px;
        border-radius: 12px;
        margin-left: 8px;
        color: #7A7A7A;
    }

    .file-action {
        text-align: end;
    }
    .img_box img{
        width: 100%;
    }
    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url('http://127.0.0.1:8000/asset/assets/images/arrow-circle-right.png');
        background-repeat: no-repeat;
        background-position: right center;
        padding-right: 20px;
    }

    #status,
    #rooms {
        padding: 3px 34px 3px 16px;
        border-radius: 12px;
    }

    .lodaing {
        width: 66px;
        height: 65px;
        border: 1px solid #00B4D3;
        border-radius: 50%;
    }

    .lodaing .count {
        font-size: 15px;
        font-weight: 600;
    }
</style>

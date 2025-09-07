<div class="tab-pane fade active show" id="students-app" role="tabpanel" aria-labelledby="students-app-tab">
    <div class="row">
        <div class="col-md-5 mt-3 mb-3 box-cardd" style="overflow: hidden;">
            <a href="{{ route('makeCertificates.show', ['card' => 'certificate_one']) }}">
                <img src="{{asset('certificate/certificate_one.jpg')}}" class="imgCard" alt="">
            </a>
        </div>
        <div class="col-md-5 mt-3 mb-3 box-cardd" style="overflow: hidden;">
            <a href="{{ route('makeCertificates.show', ['card' => 'certificate_two']) }}">
                <img src="{{asset('certificate/certificate_two.jpg')}}" class="imgCard" alt="">
            </a>
        </div>

    </div>
</div>
<style>
    .box-cardd{
        width: 531px !important;
        height: 320px !important;
        background-color: #f8f9fa !important;
        padding: 25px !important;
        border-radius: 12px !important;
        margin-left: 20px;
        margin-right: 20px;
        text-align: center;
    }

    /* .box-cardd img {
        height: -webkit-fill-available;
    } */
</style>

@extends('cms.parent')
@section('title','Home Page')

@section('styles')
<style>
    .info-box {
        width: 180px;
        height: 180px;
        border-radius: 50% !important;   /* دائرة كاملة */
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        margin: 15px auto;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        color: #fff;
    }

    .info-box:hover {
        transform: translateY(-8px) scale(1.05);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .info-box i {
        font-size: 2.2rem;
        margin-bottom: 8px;
    }

    .info-box-text {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .info-box-number {
        font-size: 1.4rem;
        font-weight: 700;
    }

    /* ألوان متدرجة */
    .bg-purple { background: linear-gradient(135deg, #6f42c1, #9b59b6) !important; }
    .bg-info   { background: linear-gradient(135deg, #17a2b8, #1abc9c) !important; }
    .bg-pink   { background: linear-gradient(135deg, #e83e8c, #ff6f91) !important; }
    .bg-warning{ background: linear-gradient(135deg, #f39c12, #f1c40f) !important; }
    .bg-danger { background: linear-gradient(135deg, #e74c3c, #ff7675) !important; }
    .bg-success{ background: linear-gradient(135deg, #28a745, #2ecc71) !important; }
</style>
@endsection

@section('content')

<div class="container-fluid">
    <div class="row g-3 justify-content-center">

        @php use App\Models\Admin; $count = Admin::count('id'); @endphp
        <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center">
            <a href="{{route('admins.index')}}" class="info-box bg-purple">
                <i class="fas fa-user-shield"></i>
                <div class="info-box-text">ADMINS</div>
                <div class="info-box-number">{{$count}}</div>
            </a>
        </div>

        @php use App\Models\Category; $serCount = Category::count('id'); @endphp
        <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center">
            <a href="{{route('categories.index')}}" class="info-box bg-info">
                <i class="fab fa-slideshare"></i>
                <div class="info-box-text">CATEGORIES</div>
                <div class="info-box-number">{{$serCount}}</div>
            </a>
        </div>

        @php use App\Models\Image; $sparCount = Image::count('id'); @endphp
        <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center">
            <a href="{{route('images.index')}}" class="info-box bg-pink">
                <i class="fas fa-image"></i>
                <div class="info-box-text">IMAGES</div>
                <div class="info-box-number">{{$sparCount}}</div>
            </a>
        </div>

        @php use App\Models\Video; $serCount = Video::count('id'); @endphp
        <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center">
            <a href="{{route('videos.index')}}" class="info-box bg-warning">
                <i class="fas fa-video"></i>
                <div class="info-box-text">VIDEOS</div>
                <div class="info-box-number">{{$serCount}}</div>
            </a>
        </div>

        @php use App\Models\Contact; $countc = Contact::count('id'); @endphp
        <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center">
            <a href="{{route('contacts.index')}}" class="info-box bg-danger">
                <i class="fas fa-address-book"></i>
                <div class="info-box-text">CONTACTS</div>
                <div class="info-box-number">{{$countc}}</div>
            </a>
        </div>

        @php use App\Models\Slider; $counts = Slider::count('id'); @endphp
        <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center">
            <a href="{{route('sliders.index')}}" class="info-box bg-success">
                <i class="fas fa-sliders-h"></i>
                <div class="info-box-text">SLIDERS</div>
                <div class="info-box-number">{{$counts}}</div>
            </a>
        </div>

    </div>
</div>

@endsection

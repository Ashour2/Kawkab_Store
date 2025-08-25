
@extends('news.parent')

@section('title' , 'ALL NEWS')

@section('styles')

@endsection


@section('content')



    <!-- Page Content -->
    <div class="container">

      <!-- Page Heading/Breadcrumbs -->
      <h1 class="mt-4 mb-3"> فيديو وريلز

      </h1>

      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="{{ route('view.index') }}">الصفحة الئيسية</a>
        </li>
        <li class="breadcrumb-item active">فيديوهاتنا</li>
      </ol>

    @foreach ( $videos as $video )

      <!-- news title One -->
      <div class="row">
        <div class="col-md-7">
            <a href="{{ asset('http://127.0.0.1:8000/storage/videos/video/'.$video->path) }}" style="position: relative; display: inline-block;">
                <div style="position: relative;">
                    <video src="{{asset('storage/videos/video/'.$video->path )}}"
                        width="160" height="130" alt="User Video"></video>
                    <i class="fa fa-play-circle" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 40px; color: #ffffff;"></i>
                </div>

            </a>
        </div>
        <div class="col-md-5">
          <h3>وصف العنصر</h3>
          <p>{{ $video->description ?? " لا يوجد وصف"}}</p>
          <a href="{{ asset('http://127.0.0.1:8000/storage/videos/video/'.$video->path) }}" type="button" class="btn btn-success"><i class="fa fa-play-circle"></i>play video</a>

            <span class="glyphicon glyphicon-chevron-right"></span>
          </a>
        </div>
      </div>
      <!-- /.row -->

      <hr>

    @endforeach



    {{ $videos->links() }}
    </div>
    <!-- /.container -->
@endsection


@section('scripts')

@endsection

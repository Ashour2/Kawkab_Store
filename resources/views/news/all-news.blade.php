
@extends('news.parent')

@section('title' , 'ALL NEWS')

@section('styles')

@endsection


@section('content')



    <!-- Page Content -->
    <div class="container">

      <!-- Page Heading/Breadcrumbs -->
      <h1 class="mt-4 mb-3"> {{ $categories->name }}
        <small> يحتوي على : {{ $categories->images_count }} من العناصر</small>
      </h1>

      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="{{ route('view.index') }}">Home</a>
        </li>
        <li class="breadcrumb-item active">{{ $categories->name }}</li>
      </ol>

    @foreach ( $images as $image )

      <!-- news title One -->
      <div class="row">
        <div class="col-md-7">
          <a href="newsdetailes.html">
            <img style="height: 200px; width: 120px;"
            class="img-fluid full-width h-200 rounded mb-3 mb-md-0" src="{{asset('storage/images/image/'.$image->path)}}" alt="">
          </a>
        </div>
        <div class="col-md-5">
          <h3>وصف العنصر</h3>
          <p>{{ $image->description ?? " لا يوجد وصف"}}</p>
          <a class="btn btn-primary" href="{{ route('view.det' , $image->id ) }}">عرض تفصيلي
            <span class="glyphicon glyphicon-chevron-right"></span>
          </a>
        </div>
      </div>
      <!-- /.row -->

      <hr>

    @endforeach



    {{ $images->links() }}
    </div>
    <!-- /.container -->
@endsection


@section('scripts')

@endsection

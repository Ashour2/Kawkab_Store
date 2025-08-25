@extends('cms.parent')

@section('title' , 'عرض الفيديوهات')
@section('main-title' , 'عرض الفيديوهات')
@section('sub-title' , 'عرض الفيديوهات')


@section('styles')

@endsection

@php
    $i = 1;
@endphp
@section('content')
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
                {{-- @can('Create video')  --}}
                <a href="{{ route('videos.create') }}" type="submit" class="btn btn-info">اضافة فيديو جديد</a>
                {{-- @endcan --}}
                {{--  <a href="{{ route('countries-trashed') }}" type="submit" class="btn btn-danger">Trashed</a>
                <a href="{{ route('truncate') }}" type="submit" class="btn btn-danger">Delete All</a>  --}}

            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table class="table table-bordered">
                <thead>
                  <tr>

                    <th></th>
                    <th>الفيديو</th>
                    <th>الوصف</th>
                    <th>التصنيف</th>


                    <th>الضبط</th>

                  </tr>
                </thead>
                <tbody>



                    @forelse ($videos as $video )

                    <tr>

                        <td>{{ $i++ }}</td>

                        <td>
                         {{-- <a href="{{ route('videos.show' , $video->id  ) }}" >
                          <img class="img-circle img-bordered-sm"

                          src="{{asset('storage/images/video/'.$video->user->image )}}"
                          width="50" height="50" alt="User Image"></a> --}}
                          <a href="{{ asset('http://127.0.0.1:8000/storage/videos/video/'.$video->path) }}" style="position: relative; display: inline-block;">
                            <div style="position: relative;">
                                <video src="{{asset('storage/videos/video/'.$video->path )}}"
                                    width="160" height="130" alt="User Video"></video>
                                <i class="fa fa-play-circle" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 40px; color: #ffffff;"></i>
                            </div>

                        </a>



                        </td>
                        <td>{{$video->description ?? ""}}</td>
                        <td>{{$video->category->name ?? ""}}</td>





                        <td>


                            <div class="btn-group">
                                {{-- @can('Update video') --}}
                               {{-- <a href="{{ route('videos.edit' , $video->id  ) }}" type="button" class="btn btn-info"><i class="fas fa-edit"></i></a> --}}
                               {{-- @endcan --}}
                               {{-- @can('Delete video') --}}
                               <button type="button" onclick="performDestroy({{$video->id  }} , this)" class="btn btn-danger"><i class="fas fa-trash-alt"></i></button>
                               {{-- @endcan --}}
                               {{-- @can('Show video') --}}
                               <a href="{{ asset('http://127.0.0.1:8000/storage/videos/video/'.$video->path) }}" type="button" class="btn btn-success"><i class="fa fa-play-circle"></i></a>
                               {{-- @endcan --}}
                            </div>


                        </td>

                      </tr>
                    @empty
                        <tr>
                            <td colspan="7" > لا يوجد فيديوهات حاليا  </td>
                        </tr>
                    @endforelse

                </tbody>
              </table>
            </div>
            <!-- /.card-body -->

          </div>
          <!-- /.card -->
          {{ $videos->links() }}
          <!-- /.card -->
        </div>

      </div>


      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>
@endsection


@section('scripts')
    <script>
        function performDestroy(id , reference){
          confirmDestroy('/cms/ralek/videos/' + id , reference) ;
        }
    </script>
@endsection

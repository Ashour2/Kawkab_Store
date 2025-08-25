@extends('cms.parent')

@section('title' , 'عرض الصور')
@section('main-title' , 'عرض الصور')
@section('sub-title' , 'عرض الصور')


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
                {{-- @can('Create image')  --}}
                <a href="{{ route('images.create') }}" type="submit" class="btn btn-info">اضافة صورة جديدة</a>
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
                    <th>الصورة</th>
                    <th>الوصف</th>
                    <th>التصنيف</th>


                    <th>الضبط</th>

                  </tr>
                </thead>
                <tbody>



                    @forelse ($images as $image )

                    <tr>

                        <td>{{ $i++ }}</td>

                        <td>
                         <a href="{{ asset('http://127.0.0.1:8000/storage/images/image/'.$image->path) }}" >
                          <img class="img-circle img-bordered-sm"

                          src="{{asset('storage/images/image/'.$image->path )}}"
                          width="120" height="120" alt="Image"></a>

                          {{-- <a href="{{ asset('http://127.0.0.1:8000/storage/images/image/'.$image->path) }}" style="position: relative; display: inline-block;">
                            <div style="position: relative;">
                                <img src="{{asset('storage/images/image/'.$image->path )}}"
                                    width="160" height="130" alt="User image">
                                <i style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 40px; color: #ffffff;"></i>
                            </div>

                        </a> --}}



                        </td>
                        <td>{{$image->description ?? ""}}</td>
                        <td>{{$image->category->name ?? ""}}</td>





                        <td>


                            <div class="btn-group">
                                {{-- @can('Update image') --}}
                               {{-- <a href="{{ route('images.edit' , $image->id  ) }}" type="button" class="btn btn-info"><i class="fas fa-edit"></i></a> --}}
                               {{-- @endcan --}}
                               {{-- @can('Delete image') --}}
                               <button type="button" onclick="performDestroy({{$image->id  }} , this)" class="btn btn-danger"><i class="fas fa-trash-alt"></i>حذف</button>
                               {{-- @endcan --}}
                               {{-- @can('Show image') --}}
                               <a href="{{ asset('http://127.0.0.1:8000/storage/images/image/'.$image->path) }}" type="button" class="btn btn-success"><i class="fa fa-eye"></i>عرض</a>
                               {{-- @endcan --}}
                            </div>


                        </td>

                      </tr>
                    @empty
                        <tr>
                            <td colspan="7" > لا يوجد صور حاليا  </td>
                        </tr>
                    @endforelse

                </tbody>
              </table>
            </div>
            <!-- /.card-body -->

          </div>
          <!-- /.card -->
          {{ $images->links() }}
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
          confirmDestroy('/cms/ralek/images/' + id , reference) ;
        }
    </script>
@endsection

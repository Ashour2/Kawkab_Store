@extends('cms.parent')

@section('title' , 'عرض المشرفين')
@section('main-title' , 'عرض المشرفين')
@section('sub-title' , 'عرض المشرفين')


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
                {{-- @can('Create Admin')  --}}
                <a href="{{ route('admins.create') }}" type="submit" class="btn btn-info">اضافة مشرف جديد</a>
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
                    <th>الاسم</th>
                    <th>اسم العائلة</th>
                    <th> ايميل</th>

                    <th>الهاتف المحمول</th>


                    <th>الضبط</th>

                  </tr>
                </thead>
                <tbody>



                    @forelse ($admins as $admin )

                    <tr>

                        <td>{{ $i++ }}</td>

                        <td>
                         <a href="{{ route('admins.show' , $admin->id  ) }}" >
                          <img class="img-circle img-bordered-sm"

                          src="{{asset('storage/images/admin/'.$admin->user->image )}}"
                          width="50" height="50" alt="User Image"></a>

                        </td>
                        <td>{{$admin->user->first_name ?? ""}}</td>
                        <td>{{$admin->user->last_name  ?? ""}}</td>
                        <td>{{$admin->email ?? ""}}</td>
                        <td>{{$admin->user->mobile ?? ""}}</td>




                        <td>


                            <div class="btn-group">
                                {{-- @can('Update Admin') --}}
                               <a href="{{ route('admins.edit' , $admin->id  ) }}" type="button" class="btn btn-info"><i class="fas fa-edit"></i></a>
                               {{-- @endcan --}}
                               {{-- @can('Delete Admin') --}}
                               <button type="button" onclick="performDestroy({{$admin->id  }} , this)" class="btn btn-danger"><i class="fas fa-trash-alt"></i></button>
                               {{-- @endcan --}}
                               {{-- @can('Show Admin') --}}
                               <a href="{{ route('admins.show' , $admin->id  ) }}" type="button" class="btn btn-success"><i class="fas fa-eye"></i></a>
                               {{-- @endcan --}}
                            </div>


                        </td>

                      </tr>
                    @empty
                        <tr>
                            <td colspan="7" > لا يوجد مشرفين حاليا  </td>
                        </tr>
                    @endforelse

                </tbody>
              </table>
            </div>
            <!-- /.card-body -->

          </div>
          <!-- /.card -->
          {{ $admins->links() }}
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
          confirmDestroy('/cms/ralek/admins/' + id , reference) ;
        }
    </script>
@endsection

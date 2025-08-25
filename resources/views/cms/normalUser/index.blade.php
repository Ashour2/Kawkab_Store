@extends('cms.parent')

@section('title' , 'عرض المستخدين')
@section('main-title' , 'عرض المستخدين')
@section('sub-title' , 'عرض المستخدين')


@section('styles')

@endsection


@section('content')
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
                {{-- @can('Create normalUser')  --}}
                <a href="{{ route('normalUsers.create') }}" type="submit" class="btn btn-info">اضافة مستخدم جديد</a>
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



                    @forelse ($normalUsers as $normalUser )

                    <tr>

                        <td>
                            @php
                            $i=1;
                            @endphp
                         {{ $i++ }}
                        </td>
                        <td>
                         <a href="{{ route('normalUsers.show' , $normalUser->id  ) }}" >
                          <img class="img-circle img-bordered-sm"

                          src="{{asset('storage/images/normalUser/'.$normalUser->user->image )}}"
                          width="50" height="50" alt="User Image"></a>

                        </td>
                        <td>{{$normalUser->user->first_name ?? ""}}</td>
                        <td>{{$normalUser->user->last_name  ?? ""}}</td>
                        <td>{{$normalUser->email ?? ""}}</td>
                        <td>{{$normalUser->user->mobile ?? ""}}</td>




                        <td>


                            <div class="btn-group">
                                {{-- @can('Update normalUser') --}}
                               <a href="{{ route('normalUsers.edit' , $normalUser->id  ) }}" type="button" class="btn btn-info"><i class="fas fa-edit"></i></a>
                               {{-- @endcan --}}
                               {{-- @can('Delete normalUser') --}}
                               <button type="button" onclick="performDestroy({{$normalUser->id  }} , this)" class="btn btn-danger"><i class="fas fa-trash-alt"></i></button>
                               {{-- @endcan --}}
                               {{-- @can('Show normalUser') --}}
                               <a href="{{ route('normalUsers.show' , $normalUser->id  ) }}" type="button" class="btn btn-success"><i class="fas fa-eye"></i></a>
                               {{-- @endcan --}}
                            </div>


                        </td>

                      </tr>
                    @empty
                        <tr>
                            <td colspan="7" > لا يوجد مستخدمين حاليا  </td>
                        </tr>
                    @endforelse

                </tbody>
              </table>
            </div>
            <!-- /.card-body -->

          </div>
          <!-- /.card -->
          {{ $normalUsers->links() }}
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
          confirmDestroy('/cms/ralek/normalUsers/' + id , reference) ;
        }
    </script>
@endsection

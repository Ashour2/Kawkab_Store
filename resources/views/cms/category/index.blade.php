@extends('cms.parent')

@section('title' , 'Index Category')
@section('main-title' , 'عرض التصنيفات')
@section('sub-title' , 'عرض التصنيفات')


@section('styles')

@endsection

@php
    $i = 1;
@endphp
@section('content')
<section class="content">
    <div class="container-fluid">
        @if ($message = Session::get('success'))
        <div class="alert alert-success alert-block">
            <button type="button" class="close" data-dismiss="alert">×</button>
            <strong>{{ $message }}</strong>
        </div>
    @endif


    @if ($message = Session::get('error'))
        <div class="alert alert-danger alert-block">
            <button type="button" class="close" data-dismiss="alert">×</button>
            <strong>{{ $message }}</strong>
        </div>
    @endif


    @if ($message = Session::get('warning'))
        <div class="alert alert-warning alert-block">
            <button type="button" class="close" data-dismiss="alert">×</button>
            <strong>{{ $message }}</strong>
        </div>
    @endif


    @if ($message = Session::get('info'))
        <div class="alert alert-info alert-block">
            <button type="button" class="close" data-dismiss="alert">×</button>
            <strong>{{ $message }}</strong>
        </div>
    @endif


    @if ($errors->any())
        <div class="alert alert-danger">
            <button type="button" class="close" data-dismiss="alert">×</button>
            Please check the form below for errors
        </div>
    @endif
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                {{-- <a href="{{ route('categories.create') }}" type="submit" class="btn btn-info">Add New category</a> --}}
                 {{-- <a href="#" type="submit" class="btn btn-danger">Trashed</a>
                 <a href="#" type="submit" class="btn btn-danger">Delete All</a> --}}
                 <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    اضافة تصنيف جديد
                </button>
                <form action="{{ route('categories.index') }}" method="GET" class="ml-auto">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="ابحث عن اسم التصنيف">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">بحث</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>اسم التصنيف</th>
                    <th> الحالة</th>
                    <th> الوصف</th>

                    <th>الضبط</th>



                  </tr>
                </thead>
                <tbody>



                    @forelse ($categories as $category )

                    <tr>
                        <td>{{ $i++ }}</td>

                        <td>{{$category->name ?? ""}}</td>
                        <td>{{$category->status ?? ""}}</td>
                        <td>{{$category->description ?? "قيمة فارغة"}}</td>
                        {{--  <td><span class="badge bg-info">{{$category->cities_count}}</td>  --}}

                        <td>

                            <div class="btn-group">
                                {{-- <a href="{{ route('categories.edit' , $category->id  ) }}" type="button" class="btn btn-info"><i class="fas fa-edit"></i></a> --}}
                                <button type="button" onclick="performDestroy({{$category->id  }} , this)" class="btn btn-danger"><i class="fas fa-trash-alt"></i></button>
                                {{-- <a href="{{ route('categories.show' , $category->id  ) }}" type="button" class="btn btn-success"><i class="fas fa-eye"></i></a> --}}
                              </div>


                        </td>

                      </tr>
                    @empty
                        <tr>
                            <td colspan="7" > لم يتم انشاء أي تصنيف بعد  </td>
                        </tr>
                    @endforelse

                </tbody>
              </table>
            </div>
            <!-- /.card-body -->

          </div>
          <!-- /.card -->
          {{ $categories->links() }}
          <!-- /.card -->
        </div>

      </div>


      <!-- /.row -->
    </div><!-- /.container-fluid -->


    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel"> انشاء تصنيف جديد
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('categories.store') }}">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">اسم التصنيف(اجباري)</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="ادخل اسم التصنيف">
                              </div>
                              <div class="form-group col-md-6">
                                <label for="status">الحالة(اجباري)</label>
                                <select name="status" id="status" class="form-select form-select-sm"
                                    style="width: 100%;">
                                    <option value="active">نشط</option>
                                    <option value="inactive">غيرنشط</option>
                                </select>
                            </div>
                            {{-- div class="row"> --}}
                    <div class="col-md-12">
                      <div class="form-group">
                          <label for="description"> وصف التصنيف</label>
                              <textarea class="form-control" style="resize: none;" id="description" name="description" rows="4"
                              placeholder="ادخل وصف التصنيف(اختياري) " cols="50"></textarea>
                      </div>
                  </div>
                </div>

                        </div>
                        <!-- /.card-body -->

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">اغلاق</button>
                            <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>


  </section>
@endsection


@section('scripts')
    <script>
        function performDestroy(id , reference){
          confirmDestroy('/cms/ralek/categories/' + id , reference) ;
        }
    </script>
@endsection

@extends('cms.parent')

@section('title' , 'تعديل بيانات مستخدم')
@section('main-title' , 'تعديل بيانات مستخدم')
@section('sub-title' , 'تعديل بيانات مستخدم')


@section('styles')


@endsection


@section('content')

<section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">تعديل بيانات مستخدم</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form>
              <div class="card-body">

                  <div class="row">

              <div class="col-md-6">

                <div class="form-group">
                  <label for="first_name">الاسم الاول</label>
                  <input type="text" class="form-control" id="first_name" name="first_name"
                  value="{{ $normalUsers->user->first_name }}" placeholder="الاسم الاول">
                </div>
                </div>
                <div class="col-md-6">

                    <div class="form-group">
                      <label for="last_name">اسم العائلة</label>
                      <input type="text" class="form-control" id="last_name" name="last_name"
                      value="{{ $normalUsers->user->last_name }}" placeholder="اسم العائلة">
                    </div>
                    </div>
            </div>
            <div class="row">




               <div class="col-md-12">

                <div class="form-group">
                  <label for="email"> الايميل</label>
                  <input type="email" class="form-control" id="email" name="email"
                  value="{{ $normalUsers->email }}" placeholder="الايميل">
                </div>
                </div>
            </div>
            <div class="row">


            <div class="col-md-6">

                <div class="form-group">
                  <label for="mobile">رقم الهاتف</label>
                  <input type="text" class="form-control" id="mobile" name="mobile"
                  value="{{ $normalUsers->user->mobile }}" placeholder="رقم الموبايل">
                </div>
                </div>
<div class="col-md-6">

                <div class="form-group">
                  <label for="date"> تاريخ الميلاد</label>
                  <input type="date" class="form-control" id="date" name="date"
                  value="{{ $normalUsers->user->date }}" placeholder="تاريخ الميلاد">
                </div>
                </div>
              </div>

                <div class="row">



                 <div class="col-md-12">

                <div class="form-group">
                  <label for="image">الصورة</label>
                  <input type="file" class="form-control" id="image"
                 value="{{asset('storage/images/normalUser/'.$normalUsers->user->image )}}"
                  name="image" placeholder="Chosse File">
                </div>
                </div>
              </div>







              <!-- /.card-body -->

              <div class="card-footer">
                <button type="button" onclick="performUpdate({{ $normalUsers->id }})" class="btn btn-primary">تحديث</button>

                <a href="{{ route('normalUsers.index') }}" type="submit" class="btn btn-info">عرض المستخدمين</a>

              </div>
            </form>
          </div>
          <!-- /.card -->


          <!-- /.card -->

        </div>
        <!--/.col (left) -->

      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>

@endsection

@section('scripts')

<script>
    function performUpdate(id){
        let formData = new FormData();
        formData.append('first_name', document.getElementById('first_name').value);
            formData.append('last_name', document.getElementById('last_name').value);
            formData.append('mobile', document.getElementById('mobile').value);
            formData.append('date', document.getElementById('date').value);
            formData.append('email', document.getElementById('email').value);
            formData.append('image', document.getElementById('image').files[0]);



        storeRoute('/cms/ralek/normalUsers-update/'+id , formData);

    }

</script>
@endsection

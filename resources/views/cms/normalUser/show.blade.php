@extends('cms.parent')

@section('title' , 'Profile')
@section('main-title' , 'عرض البروفايل ')
@section('sub-title' , 'عرض البروفايل')


@section('styles')


@endsection


@section('content')


<form>
    <div class="card-body">
        <div class="form-group">
            <label for="image">{{ $normalUsers->user->first_name.' '.$normalUsers->user->last_name }}</label>
            <img
                src="{{ asset('storage/images/normalUser/' . $normalUsers->user->image) }}"
                class="img-circle img-bordered-sm"
                value="{{ $normalUsers->user->image }}" disabled width="130" height="130"
                alt="User Image">
        </div>
        {{-- class="img-circle img-bordered-sm" --}}

    </div>
    <!-- /.card-body -->

  </form>
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">صفحة المستخدم/({{ $normalUsers->user->first_name.' '.$normalUsers->user->last_name }})</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form>
              <div class="card-body">
                <div class="form-group">
                  <label for="first_name">الاسم الاول</label>
                  <input type="text" class="form-control" disabled id="first_name" name="first_name"
                  value="{{ $normalUsers->user->first_name }}" placeholder="f-Name of normalUser">
                </div>
                <div class="form-group">
                  <label for="last_name">اسم العائلة</label>
                  <input type="text" class="form-control" disabled id="last_name" name="last_name"
                  value="{{ $normalUsers->user->last_name }}" placeholder="last_name of normalUser">
                </div>

                <div class="form-group">
                  <label for="mobile">رقم الهاتف</label>
                  <input type="text" class="form-control" disabled id="mobile" name="mobile"
                  value="{{ $normalUsers->user->mobile }}" placeholder="name of mobile">
                </div>
                <div class="form-group">
                  <label for="date">تاريخ الميلاد</label>
                  <input type="text" class="form-control" disabled id="date" name="date"
                  value="{{ $normalUsers->user->date }}" placeholder="date">
                </div>
                <div class="form-group">
                  <label for="email"> البريد الالكتروني</label>
                  <input type="text" class="form-control" disabled id="email" name="email"
                  value="{{ $normalUsers->email }}" placeholder="email">
                </div>

              </div>
              <!-- /.card-body -->

              <div class="card-footer">

                <a href="{{ route('normalUsers.index') }}" type="submit" class="btn btn-info"> <i class="fas fa-backward"></i> جميع المستخدمين</a>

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

@endsection

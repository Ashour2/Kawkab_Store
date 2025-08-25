@extends('cms.parent')

@section('title', 'انشاء مستخدم ')
@section('main-title', 'انشاء مستخدم جديد ')
@section('sub-title', 'انشاء مستخدم جديد ')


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
                            <h3 class="card-title">انشاء مستخدم جديد </h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form>
                            <div class="card-body">

                                <div class="row">



                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="first_name">الاسم الاول(مطلوب)</label>
                                            <input type="text" class="form-control" id="first_name" name="first_name"
                                                placeholder="ادخل الاسم الاول">
                                        </div>
                                    </div>



                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="last_name">اسم العائلة(مطلوب)</label>
                                            <input type="text" class="form-control" id="last_name" name="last_name"
                                                placeholder="ادخل اسم العائلة">
                                        </div>
                                    </div>




                                </div>
                                <div class="row">
                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="email"> الايميل(مطلوب)</label>
                                            <input type="email" class="form-control" id="email" name="email"
                                                placeholder="ادخل الايميل">
                                        </div>
                                    </div>
                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="password">كلمة المرور (اجباري)</label>
                                            <input type="password" class="form-control" id="password" name="password"
                                                placeholder="ادخل كلمة المرور(يجب ان تكون اكثر من 6 حروف)">
                                        </div>
                                    </div>









                                </div>

                                <div class="row">

                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="mobile">الهاتف المحمول(مطلوب)</label>
                                            <input type="text" class="form-control" id="mobile" name="mobile"
                                                placeholder="ادخل رقم هاتفك مبدوئا ب 05">
                                        </div>
                                    </div>

                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="image">تصفح الملفات(الصورة اختياري)</label>
                                            <input type="file" class="form-control" id="image" name="image"
                                                placeholder="اختر صورة">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="date"> تاريخ الميلاد (اختياري)</label>
                                            <input type="date" class="form-control" id="date" name="date"
                                                placeholder="تاريخ الميلاد">
                                        </div>
                                    </div>
                                </div>




                            </div>


                            <!-- /.card-body -->

                            <div class="card-footer">
                                <button type="button" onclick="performStore()" class="btn btn-primary">حفظ </button>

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
        function performStore() {
            let formData = new FormData();
            formData.append('first_name', document.getElementById('first_name').value);
            formData.append('last_name', document.getElementById('last_name').value);
            formData.append('mobile', document.getElementById('mobile').value);
            formData.append('date', document.getElementById('date').value);
            formData.append('email', document.getElementById('email').value);
            formData.append('password', document.getElementById('password').value);
            formData.append('image', document.getElementById('image').files[0]);


            store('/cms/ralek/normalUsers', formData);

        }
    </script>
@endsection

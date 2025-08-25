@extends('cms.parent')

@section('title', 'انشاء فيديو ')
@section('main-title', 'انشاء فيديو جديد ')
@section('sub-title', 'انشاء فيديو جديد ')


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
                            <h3 class="card-title">انشاء فيديو جديد </h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form>
                            <div class="card-body">

                                <div class="row">



                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="description">وصف الفيديو(اختياري)</label>
                                            <input type="text" class="form-control" id="description" name="description"
                                                placeholder="ادخل وصف للفيديو ان وجد">
                                        </div>
                                    </div>


                                    <div class="col-md-6">
                                    <div class="form-group">
                                      <label>اسم التصنيف</label>
                                      <select class="form-control select2" id="category_id" name="category_id"  style="width: 100%;">
                                        @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>

                                        @endforeach

                                      </select>
                                    </div>
                                        </div>



                                </div>


                                <div class="row">

                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="path">تصفح الملفات(الفيديو )</label>
                                            <input type="file" class="form-control" id="path" name="path" accept="video/*" placeholder="اختر فيديو">
                                        </div>

                                    </div>
                                </div>





                            </div>


                            <!-- /.card-body -->

                            <div class="card-footer">
                                <button type="button" onclick="performStore()" class="btn btn-primary">حفظ </button>

                                <a href="{{ route('videos.index') }}" type="submit" class="btn btn-info">عرض الفيديوهات</a>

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
            formData.append('description', document.getElementById('description').value);

            formData.append('category_id', document.getElementById('category_id').value);
            formData.append('path', document.getElementById('path').files[0]);

            store('/cms/ralek/videos', formData);

        }
    </script>
@endsection

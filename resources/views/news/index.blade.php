
@extends('news.parent')

@section('title' , 'Home Page')

@section('styles')
<style>
    .row {
    display: flex;
    flex-direction: row-reverse;
    flex-wrap: wrap; /* للتعامل مع عدة صفوف من العناصر */
    justify-content: flex-start; /* للتحكم في توزيع العناصر على اليمين */
}
.row {
    display: flex;
    flex-direction: row-reverse;
    flex-wrap: wrap; /* للتعامل مع عدة صفوف من العناصر */
    justify-content: flex-start; /* للتحكم في توزيع العناصر على اليمين */
}

</style>

@endsection


@section('content')





<header>
    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        {{-- <ol class="carousel-indicators">
            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
        </ol> --}}
        <div class="carousel-inner" role="listbox">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-lg-8 mb-16">
                    <div class="card h-100 mt-3"> <!-- إضافة هامش علوي -->
                        <h4 class="card-header d-flex justify-content-center align-items-center"
                        style="background-color: rgb(222, 131, 222); color: rgb(35, 34, 34);"> KAWKABكوكب 🪐</h4>
                        <div class="card-body" style="background-color: rgb(222, 131, 222); color: rgb(35, 34, 34);"> <!-- تعيين لون الخلفية ولون النص -->
                            <p class="card-text">
                                <b>
                                كوكب بتوفرلكم رسماتكم المفضلة واللي بتشبهكم 💛
                                لتكوني قمر لكوكب أطلبي على الدايركت قبل اسبوع
                                قمراتي حاليا من غزة، وقريبا الضفة 🌙✨</p>
                       </b>
                    </div>
                        <div class="d-flex justify-content-center align-items-center"
                        style="background-color: rgb(222, 131, 222); color: rgb(35, 34, 34);">
                            <a href="{{ route('view.contact') }}" class="btn btn-primary">اتصل بنا </a>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Slide One - Set the background image for this slide in the line below -->

            {{-- @foreach ($sliders as $slider )


            <div
            class="carousel-item @if($loop->first) active @endif" style="background-image: url('{{asset('storage/images/slider/'.$slider->image)}}')">
                <div class="carousel-caption d-none d-md-block">
                    <h3 style="color: black"><b>{{ $slider->title }}</b></h3>
                    <p style="color: black"><b>{{ $slider->description }}</b></p>
                </div>
            </div>
            @endforeach --}}



        </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
</header>

<!-- Page Content -->
<div>
    <label class="my-4 d-flex justify-content-center align-items-center"> <h3 class="my-4">اخر المنتجات المميزة</h3></label>
</div>

<section>
    <div class="container">





        <!-- Marketing Icons Section -->
        <div class="row">

            @foreach ($images as $image)
                   <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <a href="#"><img class="card-img-top" src="{{asset('storage/images/image/'.$image->path)}}" alt=""></a>
                    <h4 class="card-header"> {{ $image->category->name }}</h4>
                    <div class="card-body">

                        <p class="card-text">{{ $image->description }}</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('view.det' , $image->id) }}" class="btn btn-primary">تعرف اكثر</a>
                    </div>
                    {{-- <div class="card-footer">
                        <a href="newsdetailes.html" class="btn btn-primary">Learn More</a>
                    </div> --}}
                </div>
            </div>

            @endforeach

        </div>
        <!-- /.row -->
    </div>
</section>
<section class="gray-sec">
    <div class="container">
        <!-- category Section -->
        @foreach ($categories as $category )

<div>
           <label class="my-4 d-flex justify-content-center align-items-center"><h3 class="my-4">{{ $category->name }}</h3></label>
</div>


        <div class="row">

        @foreach ($category->latestImages as $image )
        {{--  @if($category->id == $article->category_id)  --}}

            <div class="col-lg-4 col-sm-6 portfolio-item">
                <div class="card h-100">
                    <a href="#"><img class="card-img-top" src="{{asset('storage/images/image/'.$image->path)}}" alt=""></a>
                    <div class="card-body">
                        <h4 class="card-title">
                            <a href="#">{{ $image->category->name }}</a>
                        </h4>
                        <p class="card-text">{{ $image->description }}</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('view.det' , $image->id) }}" class="btn btn-primary">تعرف اكتر</a>
                    </div>
                </div>
            </div>
                  {{--  @endif  --}}

        @endforeach
        </div>
        <div align="center"><a class="btn btn-info" href="{{ route('view.all' , $category->id) }}">عرض جميع منتجات هذا التصنيف</a></div>
      @endforeach
    </div>
</section>



{{-- <section>
    <div class="container">
        <!--  Section -->
        <div class="row">
            <div class="col-lg-6">
                <h3>main news title</h3>
                <p>The Modern Business template by Start Bootstrap includes:</p>
                <ul>
                    <li>
                        <strong>Bootstrap v4</strong>
                    </li>
                    <li>jQuery</li>
                    <li>Font Awesome</li>
                    <li>Working contact form with validation</li>
                    <li>Unstyled page elements for easy customization</li>
                </ul>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Corporis, omnis doloremque non cum id
                    reprehenderit, quisquam totam aspernatur tempora minima unde aliquid ea culpa sunt. Reiciendis quia
                    dolorum ducimus unde.</p>
            </div>
            <div class="col-lg-6">
                <img class="img-fluid rounded full-width" src="img/6.jpeg" alt="" style="">
            </div>
        </div>
        <!-- /.row -->

        <hr>

        <!-- Call to Action Section -->
        <div class="row mb-4">
            <div class="col-md-8">
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Molestias, expedita, saepe, vero rerum
                    deleniti
                    beatae veniam harum neque nemo praesentium cum alias asperiores commodi.</p>
            </div>
            <div class="col-md-4">
                <a class="btn btn-lg btn-secondary btn-block" href="#">contact us</a>
            </div>
        </div>
    </div>
    <!-- /.container -->

</section> --}}

@endsection


@section('scripts')

@endsection

@extends('news.parent')

@section('title', 'NEWS DETAILEs')

@section('styles')

@endsection


@section('content')



    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
        <h1 class="mt-4 mb-3">{{ $images->title }}

        </h1>

        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('view.index') }}">الصفحة الرئيسية</a>
            </li>
            <li class="breadcrumb-item active">عرض تفصيلي للمنتج</li>
        </ol>

        <div class="row">

            <!-- Post Content Column -->
            <div class="col-lg-8">

                <!-- Preview Image -->
                <img style="height: 600px; width: 350px;"
                class="img-fluid rounded" src="{{ asset('storage/images/image/' . $images->path) }}" alt="">

                <hr>

                <!-- Date/Time -->
                {{-- <p>Posted on {{ $images->created_at }} -- Written BY: {{ $images->author->user->first_name }}</p> --}}

                <hr>

                <!-- Post Content -->
                <p class="lead">{{ $images->description }}</p>

                <p>{{ $images->description }}</p>

                {{-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eos, doloribus, dolorem iusto blanditiis unde eius illum consequuntur neque dicta incidunt ullam ea hic porro optio ratione repellat perspiciatis. Enim, iure!</p> --}}




                <hr>

                <!-- commentts Form -->
                {{-- <div class="card my-4">
                    <h5 class="card-header">Leave a commentt:</h5>
                    <div class="card-body">
                        <form>
                            <div class="form-group">
                                <textarea class="form-control" id="name" name="name" rows="3"></textarea>

                            </div>

                            <div >
                            <input type="text" name="image_id" id="image_id" value="{{$images->id }}"
                            class="form-control form-control-solid" hidden/>
                                </div>

                            </div>
                            <div >
                                <input type="text" name="author_id" id="author_id" value="{{
                                    (Auth::guard('author')->check()) ? Auth::guard('author')->user()->id : " "
                                }}"
                                class="form-control form-control-solid" hidden/>
                                    </div>
                                    {{-- (Auth::guard('author')->check()) ? Auth::guard('author')->user()->id : " "  --}}

                            {{-- <button type="button" onclick="Performcommentt()"
                                class="btn btn-primary">Submit-commentt</button>
                        </form>
                    </div>
                </div>  --}}

        <!-- Contact Details Column -->


                <!-- Single commentt -->
                <div class="media mb-4">
                    <div class="media-body">

                        <h5 class="mt-0">
                          اطلبه الان من خلال التواصل معنا برسالة او على صفحاتنا على الانستغرام
                          <a href="{{ route('view.contact') }}" class="btn btn-primary">اتصل بنا </a>
                        </h5>
                        <div class="col-lg-4 mb-4">

                            <a class="nav-icon fab fa-instagram" style="color: rgb(255, 1, 1)" href="https://instagram.com/kawkab2022_?igshid=NzZlODBkYWE4Ng==">Instagram</a>

                            <p>
                              <a href="mailto:roaaalkahlout3@gmail.com"
                               class="fas fa-envelope" style="color: blue;">Email</a>

                              <a>
                              </a>
                            </p>
                            <div>
                              <p>
                                <a >رقم الجوال</a>: 0598805553
                              </p></div>
                            {{-- <p>
                              <abbr title="Hours">H</abbr>: Monday - Friday: 9:00 AM to 5:00 PM
                            </p> --}}
                          </div>
                        </div>
                        {{-- @foreach ($commentts as $commentt)
                            <li class="nav-item">
                                <a class="nav-link" href="#">{{ $commentt->name }}</a>

                            </li>
                        @endforeach --}}
                    </div>
                </div>
                </div>



            <!-- Sidebar Widgets Column -->
            <div class="col-md-4">

                <!-- Side Widget -->
                {{-- <div class="card my-4">
                    <h5 class="card-header">{{ $images->title }}</h5>
                    <div class="card-body">
                        {{ $images->short_description }}
                    </div>
                </div> --}}

            </div>

        </div>
        <!-- /.row -->

    </div>
    <!-- /.container -->


@endsection


@section('scripts')
    <script src="{{ asset('news/js/jqBootstrapValidation.js') }}"></script>
    <script src="{{ asset('news/js/contact_me.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/crud.js') }}"></script>
    <script>
        function Performcommentt() {
            let formData = new FormData();
            formData.append('name', document.getElementById('name').value);
            formData.append('image_id', document.getElementById('image_id').value);
            formData.append('author_id', document.getElementById('author_id').value);

            store('/home/commentts', formData);
        }
    </script>
@endsection

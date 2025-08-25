@extends('news.parent')

@section('title' , 'اتصل بنا')

@section('styles')

@endsection


@section('content')




    <!-- Page Content -->
    <div class="container">

      <!-- Page Heading/Breadcrumbs -->
      <h1 class="mt-4 mb-3">ارسل لنا رسالة😍
        <small>❤🗨</small>
      </h1>

      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="index.html">الصفحة الرئيسية</a>
        </li>
        <li class="breadcrumb-item active">الاتصال</li>
      </ol>

      <!-- Content Row -->
      <div class="row">
        <!-- Map Column -->
        <div class="col-lg-8 mb-4">
          <!-- Contact Form -->

          <h3>تواصل معنا وسوف يتم الرد عليك خلال 24 ساعة</h3>
          <form name="sentMessage" id="contactForm" novalidate>
            <div class="control-group form-group">
              <div class="controls">
                <label>الاسم كامل(مطلوب):</label>
                <input type="text" class="form-control" id="name" name="name" required data-validation-required-message="Please enter your name.">
                <p class="help-block"></p>
              </div>
            </div>
            <div class="control-group form-group">
              <div class="controls">
                <label>رقم الجوال(مطلوب):</label>
                <input type="tel" class="form-control" id="phone" name="phone" required data-validation-required-message="Please enter your phone number.">
              </div>
            </div>
            <div class="control-group form-group">
              <div class="controls">
                <label>البريد الالكتروني:</label>
                <input type="email" class="form-control" id="email" name="email" required data-validation-required-message="Please enter your email address.">
              </div>
            </div>
            <div class="control-group form-group">
              <div class="controls">
                <label>محتوى الرسالة:</label>
                <textarea rows="10" cols="100" class="form-control" id="message" name="message" required data-validation-required-message="Please enter your message" maxlength="999" style="resize:none"></textarea>
              </div>
            </div>
            <div id="success"></div>
            <!-- For success/fail messages -->
            <button type="button" onclick="performContact()" class="btn btn-primary" id="sendMessageButton">ارسال</button>
          </form>
        </div>
        <!-- Contact Details Column -->
        <div class="col-lg-4 mb-4">
          <h3>معلومات الاتصال</h3>
          <p>
            يمكنك التواصل معنا من خلال صفحاتنا على التواصل الاجتماعي
<b><i>اضغط عالرابط لتحويلك على الصفحة</i>
</b>
          </p>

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
      <!-- /.row -->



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
    function performContact(){
      let formData = new FormData();
        formData.append('name',document.getElementById('name').value);
        formData.append('phone',document.getElementById('phone').value);
        formData.append('email',document.getElementById('email').value);
        formData.append('message',document.getElementById('message').value);

        store('/home/contacts' , formData);
    }
    </script>

@endsection


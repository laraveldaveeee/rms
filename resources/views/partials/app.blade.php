 <!DOCTYPE html>
 <html>
 <head>
  <title>RMS</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="" name="description" />
    <meta content="" name="author" />

{{--    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css" > --}}

{{--    <script src="https://code.jquery.com/jquery-3.7.0.js"></script> --}}
    
  {{--  <link href="{{ asset('assets/plugins/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" />
   <link href="{{ asset('css/vendor.css') }}" rel="stylesheet" />
     <link href="{{ asset('css/toastr.css') }}" rel="stylesheet" />
   <link href="{{ asset('css/red.min.css') }}" rel="stylesheet" /> --}}

      <link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet" />
      <link href="{{ asset('css/jquery-ui.min.css') }}" rel="stylesheet">
      <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
      <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet">
      <link href="{{ asset('css/jquery.tagit.css') }}" rel="stylesheet">
      <link href="{{ asset('css/animate.min.css') }}" rel="stylesheet">
      <link href="{{ asset('css/style.min.css') }}" rel="stylesheet">
        <link href="{{ asset('css/toastr.css') }}" rel="stylesheet" />

       <link href="{{ asset('assets/plugins/datatable/DataTables-1.10.18/css/dataTables.bootstrap.min.css') }}" rel="stylesheet" >


  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.12.4.js"></script>
  <script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
     <style type="text/css">
      body {
        font-size: .70rem;
        font-family: "Play",sans-serif;
      }


    .badge {
    display: inline-block;
    padding: 0.35em 0.65em;
    font-size: 0.75em;
    font-weight: 600;
    border-radius: 0.25rem;
    color: #fff;
}
.badge-danger { background-color: #dc3545; }
.badge-success { background-color: #28a745; }


/* Container switch */
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}

/* Hide default checkbox */
.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

/* Slider */
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  transition: 0.4s;
  border-radius: 24px;
}

/* Circle inside slider */
.slider::before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: 0.4s;
  border-radius: 50%;
}

/* Checked state */
input:checked + .slider {
  background-color: #4CAF50;
}

input:checked + .slider::before {
  transform: translateX(26px);
}

/* Rounded slider */
.slider.round {
  border-radius: 24px;
}

.slider.round::before {
  border-radius: 50%;
}

/* Optional label styling */
.switch-label {
  display: flex;
  align-items: center;
  gap: 10px;
}



    </style>


 </head>
 <body class="  pace-done">



  

  @include ('layouts.header')
  @include ('layouts.sidebar')

{{--  <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#">Client Side Database Server</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNavDropdown">
    <ul class="navbar-nav">
      <li class="nav-item active">
        <a class="nav-link" href="/">RSL<span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item active">
        <a class="nav-link" href="/mobile-phones">MOBILE PHONE<span class="sr-only"></span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/rlms">RLM</a>
      </li>
      <li class="nav-item">
      <a class="nav-link" href="/amateurs">AMATEUR</a>
      </li> 
      <li class="nav-item">
        <a class="nav-link" href="/ships">SHIP</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/roc">ROC</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/wdn">WDN</a>
      </li>  
      <li class="nav-item">
        <a class="nav-link" href="/purchase">PURCHASE</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/aircraft">AIRCRAFT</a>
      </li>
    </ul>
  </div>
</nav>
 --}}
 

 @yield('content')

 <script src="{{ asset('js/jquery-3.3.1.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('js/jquery-ui.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('js/bootstrap.bundle.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('js/toastr.min.js') }}"></script>

  {{-- <script src="{{ asset('js/jquery.slimscroll.min.js') }}" type="text/javascript"></script> --}}
  <script src="{{ asset('js/jquery.cookie.js') }}" type="text/javascript"></script>
  <script src="{{ asset('js/demo.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('js/apps.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('js/tag-it.min.js') }}" type="text/javascript"></script>
  <script src="{{ asset('js/picker.min.js') }}" type="text/javascript"></script>

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
@stack ('scripts')
  <script src="{{ asset('js/select2.min.js') }}"></script>
<script src="{{ asset('/js/toastr.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatable/datatables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatable/DataTables-1.10.18/js/dataTables.bootstrap.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">

    $(document).ready(function() {
      App.init();
      Demo.init();
    });

   
        @if(Session::has('success'))
            toastr.success("{{ Session::get('success') }}");
            {{ session()->forget('success') }}
        @endif

        @if(Session::has('info'))
        toastr.info("{{ Session::get('info') }}");
        @endif

        @if(Session::has('warning'))
        toastr.warning("{{ Session::get('warning') }}");
        @endif

        @if(Session::has('error'))
        toastr.error("{{ Session::get('error') }}");
        @endif




</script>




 </body>
 </html>
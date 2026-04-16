@extends ('partials.app')
@section('content')
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Dashboard</a></li>
<li class="breadcrumb-item active">Dashboard </li>
</ol>

<h1 class="page-header">Dashboard <small></small></h1>


<div class="row">

<div class="col-lg-2 col-6">

<div class="widget widget-stat bg-white">
<div class="widget-stat-btn"><a href="#" data-click="widget-reload"><i class="fa fa-redo"></i></a></div>
<div class="widget-stat-number">{{ $users }} <i class="fa fa-caret-up text-muted"></i></div>
<div class="widget-stat-text">TOTAL USERS</div>
</div>


<div class="widget widget-stat bg-success text-white">
<div class="widget-stat-btn"><a href="#" data-click="widget-reload"><i class="fa fa-redo"></i></a></div>
<div class="widget-stat-text">TOTAL RLM</div>
<div class="widget-stat-number">{{ $rlms }}</div>
</div>

</div>


<div class="col-lg-2 col-6">

<div class="widget widget-stat bg-inverse text-white">
<div class="widget-stat-btn"><a href="#" data-click="widget-reload"><i class="fa fa-redo"></i></a></div>
<div class="widget-stat-number">{{ $fxLandMobile }}</div>
<div class="widget-stat-text">TOTAL FX LAND MOBILE</div>
</div>


<div class="widget widget-stat bg-warning text-white">
<div class="widget-stat-btn"><a href="#" data-click="widget-reload"><i class="fa fa-redo"></i></a></div>
<div class="widget-stat-text">TOTAL PURCHASE</div>
<div class="widget-stat-number">{{ $purchases }} <i class="fa fa-caret-down"></i></div>
</div>

</div>

<div class="col-lg-2 col-6">
<div class="widget widget-stat bg-danger text-white">
<div class="widget-stat-btn"><a href="#" data-click="widget-reload"><i class="fa fa-redo"></i></a></div>
<div class="widget-stat-text">TOTAL AIRCRAFT</div>
<div class="widget-stat-number">{{ $aircrafts }} <i class="fa fa-caret-down"></i></div>
</div>


<div class="widget widget-stat bg-info text-white">
<div class="widget-stat-btn"><a href="#" data-click="widget-reload"><i class="fa fa-redo"></i></a></div>
<div class="widget-stat-text">TOTAL WDN</div>
<div class="widget-stat-number">{{ $wdns }} <i class="fa fa-caret-down"></i></div>
</div>



</div>
 

<div class="col-lg-3 col-sm-6">

<div class="widget widget-stat text-white bg-grey">
<div class="widget-stat-btn"><a href="#" data-click="widget-reload"><i class="fa fa-redo"></i></a></div>
<div class="widget-stat-content">
<div class="widget-stat-title">TOTAL AMATEUR</div>
<div class="widget-stat-text m-b-10"><br></div>
<div class="widget-stat-number m-b-10">{{ $amateurs }}  <img src="{{ asset('img/books.png') }}" width="135px" align="right"></div>
<div class="widget-stat-chart">
<div id="flot-visitor-chart" data-height="105px" style="margin: 0 -10px -10px"></div>
</div>
</div>
</div>

</div>


<div class="col-lg-3 col-sm-6">

<div class="widget widget-stat text-white bg-primary-dark">
<div class="widget-stat-btn"><a href="#" data-click="widget-reload"><i class="fa fa-redo"></i></a></div>
<div class="widget-stat-content">
<div class="widget-stat-title">TOTAL MOBILE PHONE</div>
<div class="widget-stat-text m-b-10"><br> </div>
<div class="widget-stat-number m-b-10">{{ $mobilePhones }}  <img src="{{ asset('img/mobile.png') }}" width="131px" align="right"> </div>
<div class="widget-stat-chart"> 
<div id="flot-visitor-chart" data-height="105px" style="margin: 0 -10px -10px"></div>
</div>
</div>
</div>

</div>

</div>


 
@endsection
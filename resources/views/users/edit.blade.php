@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Edit User</a></li>
<li class="breadcrumb-item active">Edit User </li>
</ol>

<h1 class="page-header">Edit User <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-user"></i></span>  Edit User</h4>
        <div class="form-group">
           <form method="POST" action="/users/{{ $user->id }}">
           	   	  @csrf
                    {{ method_field('PATCH') }}
				  <div class="form-group">
				  	<label>Name</label>
				  	<input type="text" name="name" class="form-control" value="{{ $user->name }}">
				  </div>  


				  </div>  
				  <div class="form-group">
				  	<label>Username</label>
				  	<input type="text" name="username" class="form-control" value="{{ $user->username }}">
				  </div>
				  <div class="form-group">
				  	<label>Email</label>
				  	<input type="text" name="email" class="form-control" value="{{ $user->email }}">
       			 </div>

       			 <div class="form-group">
				  	<label>Password</label>
				  	<input type="password" name="password" class="form-control" value="">
       			 </div>
       			 <div class="form-group">
       			 	<button type="submit" class="btn btn-primary">Update</button>
       			 </div>
           </form>
      </div>
    </div>
   </div>
   </div>

 


@endsection
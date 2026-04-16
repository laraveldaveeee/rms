@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Users</a></li>
<li class="breadcrumb-item active">Users </li>
</ol>

<h1 class="page-header">Users <small></small></h1>


<div class="row">
  <div class="col-md-3">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-user"></i></span>  Create User</h4>
 
        <div class="form-group">
           <form method="POST" action="/users">
           	   	  @csrf
				  <div class="form-group{{ $errors->has('username') ? 'has-error' : '' }}">
				  	<label>Name</label>
				  	<input type="text" name="name" class="form-control" value="">
                @if ($errors->has('name'))
             <span class="help-block">
               <strong style="color: red;">{{ $errors->first('name') }}</strong>
             </span>
          @endif
				  </div>    
				  </div>  
				  <div class="form-group{{ $errors->has('username') ? 'has-error' : '' }}">
				  	<label>Username</label>
				  	<input type="text" name="username" class="form-control" value="">
              @if ($errors->has('username'))
             <span class="help-block">
               <strong style="color: red;">{{ $errors->first('username') }}</strong>
             </span>
          @endif
				  </div>
				  <div class="form-group{{ $errors->has('email') ? 'has-error' : '' }}">
				  	<label>Email</label>
				  	<input type="text" name="email" class="form-control" value="">
                @if ($errors->has('email'))
             <span class="help-block">
               <strong style="color: red;">{{ $errors->first('email') }}</strong>
             </span>
          @endif
       			 </div>

       			 <div class="form-group">
				  	<label>Password</label>
				  	<input type="password" name="password" class="form-control" value="">
       			 </div>
       			 <div class="form-group">
       			 	<button type="submit" class="btn btn-primary">Submit</button>
       			 </div>
           </form>
      </div>
    </div> 
 <div class="col-md-9">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-user"></i></span>  User lists</h4>
         	<table class="table table-bordered">
         		<thead>
         			<tr>
         				<th>ID</th>
         				<th>Name</th>
         				<th>Username</th>
         				<th>Options</th>
         			</tr>
         		</thead>
         		<tbody>
         			@foreach ($users as $user)
         			<tr>
         				<td>{{ $user->id }}</td>
         				<td>{{ $user->name }}</td>
         				<td>{{ $user->username }}</td>
         				<td><a href="/users/{{ $user->id }}/edit" class="btn btn-primary btn-xs">Edit</a></td>
         			</tr>
         			@endforeach
         		</tbody>
         	</table>
         </div>
     </div>
 </div>
</div>






@endsection
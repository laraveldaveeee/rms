<td><a href="/mobile-phones/{{ $mobilePhone->mobile_id }}/view" class="btn btn-primary btn-xs">View</a>
<a href="/mobile-phones/{{ $mobilePhone->mobile_id }}/process" class="btn btn-info btn-xs">Process</a>


@if (auth()->user()->id == 1)
<form method="POST" action="{{ route('mobile-phones.destroy', $mobilePhone->mobile_id) }}" style="display: inline-block;">
    @csrf
    {{ method_field('DELETE') }}
    <button  class="btn btn-danger btn-xs">Delete</button>
</form>
@endif

</td> 

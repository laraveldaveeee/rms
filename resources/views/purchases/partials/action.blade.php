<td>


    @if ($purchase->amateur)    

      <a href="/purchase/amateur/{{ $purchase->purchase_id }}/pdf" 
         target="_blank" class="btn btn-purple btn-xs" >
       <i class="fa fa-print"> </i> Print Document
      </a>

    @else


	<a href="/purchase/{{ $purchase->purchase_id }}/pdf" 
         target="_blank" class="btn btn-primary btn-xs">
       <i class="fa fa-print"> </i> Print Document
      </a>
    @endif



	<a href="/purchase/{{ $purchase->purchase_id  }}/process" class="btn btn-warning btn-xs">Process</a>
@if (auth()->user()->id == 1)
	<form method="POST" action="{{ route('purchase.destroy', $purchase->purchase_id) }}" style="display: inline-block;">
        @csrf
        {{ method_field('DELETE') }}
        <button  class="btn btn-danger btn-xs">Delete</button>
      </form>
@endif
</td>
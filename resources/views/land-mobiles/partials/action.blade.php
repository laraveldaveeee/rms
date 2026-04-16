<td>
	<a href="/land-mobiles/{{ $rsl->land_id }}/view" class="btn btn-primary btn-xs">View</a>
	<a href="{{ route('land-mobiles.process', $rsl->land_id) }}" target="_blank" class="btn btn-info btn-xs">Process</a>
     <a href="/land-mobiles/{{ $rsl->land_id }}/pdf" class="btn btn-primary btn-xs " target="blank"><i class="fa fa-print"></i> Print</a>
    @if (auth()->user()->id == 1)
	<form method="POST" action="{{ route('land-mobiles.destroy', $rsl->land_id) }}" style="display: inline-block;">
        @csrf
        {{ method_field('DELETE') }}
        <button  class="btn btn-danger btn-xs">Delete</button>
      </form>
      @endif
</td>
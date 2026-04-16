<td>
	<a href="/aircraft/{{ $aircraft->aircraft_id }}/show" class="btn btn-primary btn-xs">View</a>

	<a href="/aircraft/{{ $aircraft->aircraft_id }}/process" class="btn btn-info btn-xs">Process</a>
@if (auth()->user()->id == 1)
	<form method="POST" action="{{ route('aircraft.destroy', $aircraft->aircraft_id) }}" style="display: inline-block;">
        @csrf
        {{ method_field('DELETE') }}
        <button  class="btn btn-danger btn-xs">Delete</button>
      </form>

 @endif
	
</td>
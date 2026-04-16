<td>
	   <a href="/amateur/{{ $amateur->amateur_id }}/pdf" class="btn btn-purple btn-xs" target="blank"> Print </a>
	<a href="{{ route('amateurs.process', $amateur->amateur_id) }}" class="btn btn-primary btn-xs">Process</a>

@if (auth()->user()->id == 1)
	<form method="POST" action="{{ route('amateurs.destroy', $amateur->amateur_id) }}" style="display: inline-block;">
        @csrf
        {{ method_field('DELETE') }}
        <button  class="btn btn-danger btn-xs">Delete</button>
      </form>
@endif
</td>
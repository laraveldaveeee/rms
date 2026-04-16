<td><a href="/ships/{{ $ship->shipid }}/view" class="btn btn-primary btn-xs">View</a>

  <a href="{{ route('ships.process', $ship->shipid)}}" class="btn btn-primary btn-xs">Process</a>
  @if (auth()->user()->id == 1)
<form method="POST" action="{{ route('ships.destroy', $ship->shipid) }}" style="display: inline-block;">
        @csrf
        {{ method_field('DELETE') }}
        <button  class="btn btn-danger btn-xs">Delete</button>
      </form>
  @endif
</td>
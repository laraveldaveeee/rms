 <td>
 	<a href="/wdn/{{ $wdn->wdn_id }}/view" class="btn btn-primary btn-xs">View</a>
 	<a href="/wdn/{{ $wdn->wdn_id }}/process" class="btn btn-warning btn-xs">Process</a>
       @if (auth()->user()->id == 1)
 	<form method="POST" action="{{ route('wdn.destroy', $wdn->wdn_id) }}" style="display: inline-block;">
        @csrf
        {{ method_field('DELETE') }}
        <button  class="btn btn-danger btn-xs">Delete</button>
      </form>
      @endif
 </td>
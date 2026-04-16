<td>
	<a href="/roc/{{ $roc->roccom_id }}/view" class="btn btn-info btn-xs">View</a>
	<a href="{{ route('roc.process', $roc->roccom_id) }}" class="btn btn-primary btn-xs">Process</a>
@if (auth()->user()->id == 1)
	<form method="POST" action="{{ route('roc.destroy', $roc->roccom_id) }}" style="display: inline-block;">
        @csrf
        {{ method_field('DELETE') }}
        <button  class="btn btn-danger btn-xs">Delete</button>
      </form>
@endif
</td>
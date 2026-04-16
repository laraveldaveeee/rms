 

      @if (auth()->user()->name == 'KGB') 
   
        <a href="/rlms/{{ $rlm->rlm_id }}/l120/pdf" class="btn btn-primary btn-xs" target="blank">L120 Print </a>
      @endif

      @if (auth()->user()->name == 'AMD' || auth()->user()->name == 'MFD') 
   
        <a href="/rlms/{{ $rlm->rlm_id }}/g3020/pdf" class="btn btn-warning btn-xs" target="blank">G3020 Print </a>
      @endif

      <a href="/rlms/{{ $rlm->rlm_id }}/view" class="btn btn-primary btn-xs" >View</a>

 
     {{--  <a href="/rlms/{{ $rlm->rlm_id }}/process" class="btn btn-info btn-xs">Process</a> --}}
      <a href="{{ route('rlm.process', $rlm->rlm_id) }}" class="btn btn-info btn-xs">Process</a>
      @if (auth()->user()->id == 1)
          <form method="POST" action="{{ route('rlm.destroy', $rlm->rlm_id) }}" style="display: inline-block;">
            @csrf
            {{ method_field('DELETE') }}
            <button  class="btn btn-danger btn-xs">Delete</button>
          </form>
      @endif
 

 
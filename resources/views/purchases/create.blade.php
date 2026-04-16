 @extends ('partials.app')
@section('content')
 
 <div id="app">
    <purchase-form 
        :purchase-freq-range='@json($purchaseFreqRange)' 
        user-name="{{ auth()->user()->name }}">
    </purchase-form>
</div>



 @endsection

@push ('scripts')

   <script src="{{ asset('js/app.js') }}">
   
@endpush
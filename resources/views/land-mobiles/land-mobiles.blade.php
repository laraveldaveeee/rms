@extends ('partials.app')
@section('content')
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Radio Station License</a></li>
<li class="breadcrumb-item active">Radio Station License </li>
</ol>
  <h1 class="page-header">Fixed and Land Mobile</h1>

    <div class="row">
        <div class="col-md-12">
            <div class="panel p-20">
                <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-search"></i></span> Multiple Renewal</h4>
                <form id="search-form">
                    <div class="form-group">
                        <label for="search_or_number">Search OR Number:</label>
                        <input type="text" class="form-control" id="search_or_number" name="search_or_number">
                        <button type="submit" class="btn btn-primary mt-2">Search</button>
                        <button type="button" class="btn btn-secondary mt-2" id="reset-search">Reset</button>
                    </div>
                </form>

                <!-- Update Form -->
                <form id="update-form" class="mt-4">
                    <div class="form-group">
                        <label for="new_or_number">New OR Number:</label>
                        <input type="text" class="form-control" id="new_or_number" name="new_or_number" required>
                    </div>
                    <div class="form-group">
                        <label for="new_or_date">New OR Date:</label>
                        <input type="date" class="form-control" id="new_or_date" name="new_or_date" required>
                    </div>
                    <div class="form-group">
                        <label for="new_amount">New Amount:</label>
                        <input type="number" class="form-control" id="new_amount" name="new_amount" required>
                    </div>
                    <div class="form-group">
                        <label for="effectivity_from">New Effectivity From:</label>
                        <input type="date" class="form-control" id="effectivity_from" name="new_validity_from" required>
                    </div>
                     <div class="form-group">
                        <label for="effectivity_to">New Effectivity To:</label>
                        <input type="date" class="form-control" id="effectivity_to" name="new_validity_to" required>
                    </div>

               <div class="form-group {{ $errors->has('remarks') ? 'has-error' : '' }}">
                  <labe9l>Remarks</label>
                  <select class="form-control" name="remarks" id="remarks">
                     <option value="Select Remarks" selected="" disabled="">Select Remarks</option>
                     <option {{ old('remarks') == 'NEW' ? "selected" : ""  }} value="NEW" >NEW</option>
                     <option {{ old('remarks') == 'REN' ? "selected" : ""  }} value="REN">REN</option>
                     <option {{ old('remarks') == 'MOD' ? "selected" : ""  }} value="MOD">MOD</option>
                     <option {{ old('remarks') == 'DUP' ? "selected" : ""  }} value="DUP">DUP</option>
                     <option {{ old('remarks') == 'REN/MOD' ? "selected" : ""  }} value="REN/MOD">REN/MOD</option>
                     <option {{ old('remarks') == 'REN/DUP' ? "selected" : ""  }} value="REN/DUP">REN/DUP</option>
                     <option {{ old('remarks') == 'MOD/DUP' ? "selected" : ""  }} value="MOD/DUP">MOD/DUP</option>
                     <option {{ old('remarks') == 'REN/MOD/DUP' ? "selected" : ""  }} value="REN/MOD/DUP">REN/MOD/DUP</option>
                  </select>
                  @if ($errors->has('remarks'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('remarks') }}</strong>
                      </span>
                  @endif
               </div> 


                    <button type="submit" class="btn btn-primary">Update Records</button>
                </form>
 
                <div class="table-responsive mt-3">
	 	<table class="table table-bordered" id="rsl-table">
	 		<thead>
	 			<tr>
	 				   <th><input type="checkbox" id="select-all"></th>
	 				<th>ID</th>
	 				<th>Call Sign</th>
	 				<th>Control No</th>
	 				<th>Name of Name of Company</th>
	 				<th>Serial #</th>
	 				<th>Frequency</th>
	 				<th>Service Area</th>
	 				<th>OR #</th>
                    <th>Effectivity From</th>
                    <th>Effectivity To</th>
	 				<th>Action</th>
	 			</tr>
	 		</thead>
	 		<tbody>
	 			{{-- @foreach ($ntc_land_mobiles as $rsl)
	 			<tr>
	 				<td>{{ $rsl->land_id }}</td>
	 				<td>{{ $rsl->callsign }}</td>
	 				<td>{{ $rsl->controlno }}</td>
	 				<td>{{ $rsl->name_of_company }}</td>
	 				<td><a href="/land-mobiles/{{ $rsl->land_id }}/view" class="btn btn-primary btn-sm">View</a></td>
	 			</tr>
	 			@endforeach --}}
	 		</tbody> 
	 	</table>
	 </div>
	</div>
	  
  </div>
</div>

 
 
{{--  <script type="text/javascript">
new DataTable('#example', {
    order: [[3, 'desc']]
});
 </script>
 --}}



@endsection



@push ('scripts')

<script> 
  $(document).ready(function () {
    let selectedIds = new Set(); // ✅ Store selected checkboxes globally

    // ✅ Hide checkboxes and update form on page load
    $('#update-form').hide();
    $('#select-all').prop('checked', false).hide();
    $('.select-row').hide();

    // ✅ Ensure CSRF token is included in all AJAX requests
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    let table = $('#rsl-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("rsl.index") }}',
            data: function(d) {
                d.or_number = $('#search_or_number').val();
            }
        },
        columnDefs: [
            { targets: 0, orderable: false }
        ],
        columns: [
            { data: 'land_id', orderable: false, render: function(data) {
                return `<input type="checkbox" class="select-row" data-id="${data}" style="display: none;">`;
            }},
            { data: 'land_id' },
						{ data: 'callsign'},  
						{data:  'controlno'},  
						{ data: 'name_of_company'},    
						{ data: 'serialno'},    
						{ data: 'freq_duplex'},    
						{ data: 'service_area'},    
						{ data: 'or_number'},    
                        { data: 'effectivity_from'},    
                        { data: 'effectivity_to'},    
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
        drawCallback: function(settings) {
            let search_or_number = $('#search_or_number').val().trim();
            let rowCount = table.rows({ search: 'applied' }).count();
            let rows = table.rows({ search: 'applied' }).nodes();

            if (rowCount > 0 && search_or_number !== '') {
                $(rows).find('.select-row').css('display', 'inline-block');
                $('#select-all').show();

                // ✅ Restore selected checkboxes after page change
                $(rows).each(function () {
                    let checkbox = $(this).find('.select-row');
                    let id = checkbox.data('id');

                    if (selectedIds.has(id)) {
                        checkbox.prop('checked', true);
                    }
                });

                // ✅ Check if "Select All" should be checked
                let allChecked = true;
                table.rows({ search: 'applied' }).every(function() {
                    if (!selectedIds.has(this.data().rlm_id)) {
                        allChecked = false;
                    }
                });

                $('#select-all').prop('checked', allChecked);

            } else {
                $('#select-all').prop('checked', false).hide();
                $('.select-row').css('display', 'none');
            }
        }
    });

    // 🔎 Search OR Number
    $('#search-form').on('submit', function(e) {
        e.preventDefault();
        let search_or_number = $('#search_or_number').val().trim();

        if (!search_or_number) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Please enter an OR Number!'
            });
            return;
        }

        table.ajax.reload();
    });

    // 🔄 Reset search
    $('#reset-search').on('click', function() {
        $('#search_or_number').val('');
        table.ajax.reload();
        $('#update-form').slideUp();
        $('#select-all').prop('checked', false).hide();
        selectedIds.clear();
    });

    // ✅ "Select All" across ALL pages
    $('#select-all').on('click', function() {
        let isChecked = this.checked;

        table.rows({ search: 'applied' }).every(function() {
            let id = this.data().rlm_id;
            if (isChecked) {
                selectedIds.add(id);
            } else {
                selectedIds.delete(id);
            }
        });

        $('.select-row').prop('checked', isChecked);
        $('#update-form').toggle(selectedIds.size > 0);
    });

    // ✅ Persist checkboxes across pagination
    $(document).on('change', '.select-row', function() {
        let id = $(this).data('id');
        if (this.checked) {
            selectedIds.add(id);
        } else {
            selectedIds.delete(id);
        }

        $('#update-form').toggle(selectedIds.size > 0);
        updateSelectAllState();
    });

    function updateSelectAllState() {
        let totalRows = table.data().count();
        let selectedCount = selectedIds.size;
        $('#select-all').prop('checked', selectedCount === totalRows);
    }
 
    $('#update-form').on('submit', function(e) {
        e.preventDefault();

        let selectedRecords = Array.from(selectedIds);
        if (selectedRecords.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Please select at least one record!'
            });
            return;
        }

        // 🔥 CONFIRMATION DIALOG BEFORE UPDATE
        Swal.fire({
            title: 'Are you sure?',
            text: 'Do you want to update the selected records?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("rsl.updateMultiple") }}',
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        selected_ids: selectedRecords,
                        new_or_number: $('#new_or_number').val(),
                        new_or_date: $('#new_or_date').val(),
                        new_amount: $('#new_amount').val(),
                        new_validity_from: $('#effectivity_from').val(),
                        new_validity_to: $('#effectivity_to').val(),
                        remarks: $('#remarks').val()
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: 'Records updated successfully.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            table.ajax.reload();
                            $('#update-form').slideUp();
                            selectedIds.clear();
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong while updating records.'
                        });
                    }
                });
            }
        });
    });

});

</script>

{{-- <script>
$(document).ready(function () {
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $('#rsl-table').DataTable({
    "ordering":'true',
    "order": [0, 'desc'],
      processing: true,
      serverSide: true,
      ajax: '{!! route('rsl.index') !!}',
      columns: [
          { data: 'land_id'},
          { data: 'callsign'},  
          {data:  'controlno'},  
          { data: 'name_of_company'},    
          { data: 'or_number'},    
          { data: 'action', name: 'action', orderable: false, searchable: false },
      ]
    });
 });

 

</script>
 --}}
@endpush
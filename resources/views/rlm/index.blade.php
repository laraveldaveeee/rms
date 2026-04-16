 
@extends('partials.app')

@section('content')
<div id="content" class="content">
    <ol class="breadcrumb pull-right">
        <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
        <li class="breadcrumb-item"><a href="javascript:;">Restricted Land Mobile</a></li>
        <li class="breadcrumb-item active">Update OR Number</li>
    </ol>

    <h1 class="page-header">RLM</h1>
    <div class="alert alert-info alert-bordered fade show m-b-10">
        <h5>NOTE!</h5>
        <strong>
        <ul>
            <li> PLEASE DOUBLE-CHECK THE RLM RENEWAL FILE BEFORE USING SEARCH FILTER OR NUMBER!</li>
            <li> SINCE THERE IS A CHANCE THAT THE EXISTING OR NUMBER THAT APPEARS IN THE SYSTEM DOES NOT APPLY TO EVERYONE WHO WILL RENEW, <br> IT IS BETTER TO CHECK INDIVIDUALLY WHO WILL PROCEED WITH THE RENEWAL.</li>
        </ul>
    </strong>
        
    </div>

    <div class="row">

        <div class="col-md-12">
            <div class="panel p-20">
                <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-search"></i></span> Search OR Number</h4>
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
                        <label for="new_validity">New Validity Date:</label>
                        <input type="date" class="form-control" id="new_validity" name="new_validity" required>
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
                    <table class="table table-hover table-bordered" id="rlm-table">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="select-all"></th>
                                <th>ID</th>
                                <th>License No</th>
                                <th>Fullname</th>
                                <th>OR No</th>
                                <th>OR Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date Expired</th>
                                <th>IP Address</th>
                                <th>Device Tracking</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
//  $(document).ready(function () {
//     let selectedIds = new Set(); // ✅ Store selected checkboxes globally

//     // ✅ Hide checkboxes and update form on page load
//     $('#update-form').hide();
//     $('#select-all').prop('checked', false).hide();
//     $('.select-row').hide();

//     // ✅ Ensure CSRF token is included in all AJAX requests
//     $.ajaxSetup({
//         headers: {
//             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//         }
//     });

//     let table = $('#rlm-table').DataTable({
//         processing: true,
//         serverSide: true,
//         ajax: {
//             url: '{{ route("rlms.index") }}',
//             data: function(d) {
//                 d.or_number = $('#search_or_number').val();
//             }
//         },
//         columnDefs: [
//             { targets: 0, orderable: false } // 🔴 Ensure first column (checkboxes) is NOT sortable
//         ],
//         columns: [
//             { data: 'rlm_id', orderable: false, render: function(data) {
//                 return `<input type="checkbox" class="select-row" data-id="${data}" style="display: none;">`;
//             }},
//             { data: 'rlm_id' },
//             { data: 'licenseno' },
//             { data: 'fullname' },
//             { data: 'or_number' },
//             { data: 'or_date' },
//             { data: 'amount' },
//             { data: 'date_expired' },
//             { data: 'action', name: 'action', orderable: false, searchable: false },
//         ],
//         drawCallback: function(settings) {
//             let search_or_number = $('#search_or_number').val().trim();
//             let rowCount = table.rows({ search: 'applied' }).count();
//             let rows = table.rows({ search: 'applied' }).nodes();

//             if (rowCount > 0 && search_or_number !== '') {
//                 $(rows).find('.select-row').css('display', 'inline-block');
//                 $('#select-all').show();

//                 // ✅ Restore selected checkboxes after page change
//                 $(rows).each(function () {
//                     let checkbox = $(this).find('.select-row');
//                     let id = checkbox.data('id');

//                     if (selectedIds.has(id)) {
//                         checkbox.prop('checked', true);
//                     }
//                 });

//                 // ✅ Check if "Select All" should be checked
//                 let allChecked = true;
//                 table.rows({ search: 'applied' }).every(function() {
//                     if (!selectedIds.has(this.data().rlm_id)) {
//                         allChecked = false;
//                     }
//                 });

//                 $('#select-all').prop('checked', allChecked);

//             } else {
//                 $('#select-all').prop('checked', false).hide();
//                 $('.select-row').css('display', 'none');
//             }
//         }
//     });

//     // 🔎 Search OR Number
//     $('#search-form').on('submit', function(e) {
//         e.preventDefault();
//         let search_or_number = $('#search_or_number').val().trim();

//         if (!search_or_number) {
//             alert('Please enter an OR Number.');
//             return;
//         }

//         table.ajax.url('{{ route("rlms.index") }}?or_number=' + search_or_number).load();
//     });

//     // 🔄 Reset search
//     $('#reset-search').on('click', function() {
//         $('#search_or_number').val('');
//         table.ajax.url('{{ route("rlms.index") }}').load();
//         $('#update-form').slideUp();
//         $('#select-all').prop('checked', false).hide();
//         $('.select-row').css('display', 'none');
//         selectedIds.clear();
//     });

//     // ✅ "Select All" should work across ALL pages
//     $('#select-all').on('click', function() {
//         let isChecked = this.checked;

//         // ✅ Store or remove IDs from selectedIds globally
//         table.rows({ search: 'applied' }).every(function() {
//             let id = this.data().rlm_id;

//             if (isChecked) {
//                 selectedIds.add(id);
//             } else {
//                 selectedIds.delete(id);
//             }
//         });

//         // ✅ Update checkboxes in current page
//         $('.select-row').prop('checked', isChecked);

//         if (isChecked) {
//             $('#update-form').slideDown();
//         } else {
//             $('#update-form').slideUp();
//         }
//     });

//     // ✅ Track individual checkbox selections across pagination
//     $(document).on('change', '.select-row', function() {
//         let id = $(this).data('id');

//         if (this.checked) {
//             selectedIds.add(id);
//         } else {
//             selectedIds.delete(id);
//         }

//         if (selectedIds.size > 0) {
//             $('#update-form').slideDown();
//         } else {
//             $('#update-form').slideUp();
//         }

//         // ✅ Check if "Select All" should be checked
//         let allChecked = true;
//         table.rows({ search: 'applied' }).every(function() {
//             if (!selectedIds.has(this.data().rlm_id)) {
//                 allChecked = false;
//             }
//         });

//         $('#select-all').prop('checked', allChecked);
//     });

//     // 📝 Update Multiple Records
//     $('#update-form').on('submit', function(e) {
//         e.preventDefault();

//         if (selectedIds.size === 0) {
//             alert('Please select at least one record.');
//             return;
//         }

//         $.ajax({
//             url: '{{ route("rlms.updateMultiple") }}',
//             type: 'POST',
//             data: {
//                 _token: $('meta[name="csrf-token"]').attr('content'),
//                 selected_ids: Array.from(selectedIds), // ✅ Convert Set to Array
//                 new_or_number: $('#new_or_number').val(),
//                 new_or_date: $('#new_or_date').val(),
//                 new_amount: $('#new_amount').val(),
//                 new_validity: $('#new_validity').val()
//             },
//             success: function(response) {
//                 alert(response.success);
//                 table.ajax.reload();
//                 $('#update-form').slideUp();
//                 selectedIds.clear();
//             }
//         });
//     });

// });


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

    let table = $('#rlm-table').DataTable({
        processing: true,
        serverSide: true,
        order: [0, 'desc'],
        ajax: {
            url: '{{ route("rlms.index") }}',
            data: function(d) {
                d.or_number = $('#search_or_number').val();
            }
        },
        columnDefs: [
            { targets: 0, orderable: true }
        ],
        columns: [
            { data: 'rlm_id', orderable: true,  render: function(data) {
                return `<input type="checkbox" class="select-row" data-id="${data}" style="display: none;">`;
            }},
            { data: 'rlm_id' },
            { data: 'licenseno' },
            { data: 'fullname' },
            { data: 'or_number' },
            { data: 'or_date' },
            { data: 'amount' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'date_expired' },
            { data: 'ip_address' },
            { data: 'device' },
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

    // 📝 Update Multiple Records (WITH CONFIRMATION)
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
                    url: '{{ route("rlms.updateMultiple") }}',
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        selected_ids: selectedRecords,
                        new_or_number: $('#new_or_number').val(),
                        new_or_date: $('#new_or_date').val(),
                        new_amount: $('#new_amount').val(),
                        new_validity: $('#new_validity').val(),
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
@endpush
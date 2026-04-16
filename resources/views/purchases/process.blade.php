@extends ('partials.app')
@section('content')

 <div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Process Purchase</a></li>
<li class="breadcrumb-item active">Process Purchase </li>
</ol>

<h1 class="page-header">Process Purchase <small></small></h1>

    <div class="row">
 
     <!-- LEFT SIDEBAR - ACTIONS -->
        <div class="col-md-3">
            <!-- Quick Actions Card -->
            <div class="quick-actions">
                <div class="quick-actions-header">
                    <div class="quick-actions-icon">
                        <i class="fa fa-bolt"></i>
                    </div>
                    <h3>Quick Actions</h3>
                    <p>Manage this application</p>
                </div>
                
                <div class="quick-actions-buttons">
                    <a href="/purchase/new-process" class="action-btn action-new">
                        <i class="fa fa-plus-circle"></i>
                        <span>New Process</span>
                    </a>
                    
                     <a href="/purchase/{{ $purchase->purchase_id }}/new2-process" class="action-btn action-duplicate" style="color: white;">
                        <i class="fa fa-copy"></i>
                        <span>Duplicate Process</span>
                    </a>
                </div>
            </div>

            <!-- Navigation Card -->
            <div class="nav-card">
                <a href="/purchase" class="nav-link-back">
                    <i class="fa fa-arrow-left"></i>
                    <span>Back to List</span>
                </a>
            </div>

            <!-- Info Card -->
            <div class="info-card-sidebar">
                <i class="fa fa-info-circle"></i>
                <div>
                    <strong>Application ID</strong>
                    <p>{{ $purchase->purchase_id }}</p>
                </div>
            </div>
        </div>

        

      <div class="col-md-9">
        <div id="app">
	    <div class="row">
	        <div class="col-md-12">
	            <process-purchase-form 
	                :purchase-data="{{ json_encode($purchase) }}" 
	                user-name="{{ Auth::user()->name }}">
	            </process-purchase-form>
	        </div>
	    </div>
	</div>

    </div>


@endsection


@push ('scripts')

<script src="{{ mix('js/app.js') }}"></script>

	  <style>
    /* Modern Minimalist Design */
    * {
        box-sizing: border-box;
    }
    
    /* Quick Actions Sidebar */
    .quick-actions {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 20px;
        padding: 25px 20px;
        margin-bottom: 15px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .quick-actions-icon {
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }
    
    .quick-actions-icon i {
        font-size: 28px;
        color: white;
    }
    
    .quick-actions h3 {
        color: white;
        font-size: 18px;
        margin: 0 0 5px;
        font-weight: 600;
    }
    
    .quick-actions p {
        color: rgba(255,255,255,0.8);
        font-size: 12px;
        margin: 0 0 20px;
    }
    
    .quick-actions-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .action-new {
        background: #10b981;
        color: white;
    }
    
    .action-new:hover {
        background: #059669;
        transform: translateY(-2px);
        color: white;
    }
    
    .action-duplicate {
        background: #3b82f6;
        color: white;
        width: 100%;
    }
    
    .action-duplicate:hover {
        background: #2563eb;
        transform: translateY(-2px);
    }
    
    .nav-card {
        margin-bottom: 15px;
    }
    
    .nav-link-back {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #f3f4f6;
        padding: 12px;
        border-radius: 12px;
        text-decoration: none;
        color: #374151;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .nav-link-back:hover {
        background: #e5e7eb;
        text-decoration: none;
        color: #111827;
    }
    
    .info-card-sidebar {
        background: #fef9e3;
        border-left: 4px solid #f59e0b;
        padding: 15px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .info-card-sidebar i {
        font-size: 24px;
        color: #f59e0b;
    }
    
    .info-card-sidebar strong {
        display: block;
        font-size: 11px;
        color: #92400e;
        text-transform: uppercase;
    }
    
    .info-card-sidebar p {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #78350f;
    }
    
    /* Main Form Card */
    .main-form-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .form-header {
        padding: 25px 30px;
        background: white;
        border-bottom: 1px solid #eef2f6;
    }
    
    .form-header-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .header-icon {
        width: 50px;
        height: 50px;
        background: #f3f4f6;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .header-icon i {
        font-size: 24px;
        color: #3b82f6;
    }
    
    .header-text h2 {
        font-size: 20px;
        margin: 0 0 5px;
        color: #111827;
    }
    
    .header-text p {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
    }
    
    /* Print Documents */
    .print-documents {
        padding: 20px 30px;
        background: #fafbff;
        border-bottom: 1px solid #eef2f6;
    }
    
    .print-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
        font-weight: 600;
        color: #374151;
    }
    
    .print-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .print-doc {
        padding: 8px 16px;
        background: white;
        border-radius: 10px;
        text-decoration: none;
        color: #4b5563;
        font-size: 13px;
        font-weight: 500;
        border: 1px solid #e5e7eb;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .print-doc:hover {
        background: #3b82f6;
        color: white;
        border-color: #3b82f6;
        text-decoration: none;
        transform: translateY(-2px);
    }
    
    /* Form Blocks */
    .form-block {
        padding: 25px 30px;
        border-bottom: 1px solid #f0f2f5;
    }
    
    .block-header {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 25px;
    }
    
    .block-number {
        width: 45px;
        height: 45px;
        background: #3b82f6;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 20px;
    }
    
    .block-title h4 {
        margin: 0 0 5px;
        font-size: 18px;
        font-weight: 600;
        color: #111827;
    }
    
    .block-title p {
        margin: 0;
        font-size: 12px;
        color: #6b7280;
    }
    
    /* Form Fields */
    .form-field {
        margin-bottom: 20px;
    }
    
    .form-field label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        font-size: 13px;
        color: #374151;
    }
    
    .required {
        color: #ef4444;
    }
    
    .field-input {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s;
        font-family: inherit;
    }
    
    .field-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
    }
    
    .field-select {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 12px;
        font-size: 14px;
        background: white;
        cursor: pointer;
    }
    
    .field-select:focus {
        outline: none;
        border-color: #3b82f6;
    }
    
    .input-icon {
        position: relative;
    }
    
    .input-icon i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 14px;
    }
    
    .input-icon .field-input {
        padding-left: 40px;
    }
    
    .field-readonly {
        background: #f9fafb;
        cursor: not-allowed;
    }
    
    /* Trix Editor */
    trix-editor {
        border: 1.5px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px;
        min-height: 100px;
    }
    
    trix-editor:focus {
        border-color: #3b82f6;
        outline: none;
    }
    
    /* Form Actions */
    .form-actions {
        padding: 25px 30px;
        background: #f9fafb;
        display: flex;
        gap: 15px;
        justify-content: flex-end;
    }
    
    .btn-submit {
        background: #10b981;
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-submit:hover {
        background: #059669;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16,185,129,0.2);
    }
    
    .btn-reset {
        background: white;
        color: #6b7280;
        border: 1.5px solid #e5e7eb;
        padding: 12px 28px;
        border-radius: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-reset:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .form-block {
            padding: 20px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .print-buttons {
            flex-direction: column;
        }
        
        .print-doc {
            justify-content: center;
        }
        
        .block-header {
            flex-direction: column;
        }
    }
</style>


@endpush
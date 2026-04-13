@extends('backEnd.superAdmin.layouts.master')
@section('title', 'Edit School')

@section('styles')
<link href="{{asset('public/backEnd/vendors/js/select2/select2.css')}}" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        background-color: var(--sa-bg-dark);
        border: 1px solid var(--sa-border);
        border-radius: 8px;
        height: 40px;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--sa-text-primary);
        font-size: 13px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px;
    }
    .select2-dropdown {
        background-color: var(--sa-bg-card);
        border: 1px solid var(--sa-border);
        color: var(--sa-text-primary);
    }
    .select2-search__field {
        background-color: var(--sa-bg-dark) !important;
        color: var(--sa-text-primary) !important;
        border: 1px solid var(--sa-border) !important;
    }
    .select2-results__option--highlighted[aria-selected] {
        background-color: var(--sa-primary);
    }
</style>
@endsection

@section('content')
<div class="sa-card" style="max-width: 700px;">
    <div class="sa-card-header">
        <span class="sa-card-title">Edit School: {{ $school->school_name }}</span>
        <div style="background: #28a745; color: white; font-size: 14px; font-weight: bold; border-radius: 5px; padding: 2px 10px;">
            LITESPEED CACHE OVERRIDE V4 (NUCLEAR DEBUG ACTIVE)
        </div>
        <a href="{{ route('superadmin.school-list') }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <form action="{{ route('superadmin.school.update', $school->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-12">
                <div class="sa-form-group">
                    <label class="sa-form-label">School Name *</label>
                    <input type="text" name="school_name" class="sa-form-control" value="{{ old('school_name', $school->school_name) }}" required>
                    @error('school_name') <small style="color: var(--sa-danger);">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="sa-form-group">
                    <label class="sa-form-label">Email *</label>
                    <input type="email" name="email" class="sa-form-control" value="{{ old('email', $school->email) }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="sa-form-group">
                    <label class="sa-form-label">Phone</label>
                    <input type="text" name="phone" class="sa-form-control" value="{{ old('phone', $school->phone) }}">
                </div>
            </div>

            <div class="col-md-12">
                <hr style="border-color: rgba(255,255,255,0.05); margin: 20px 0;">
                <h6 style="color: var(--sa-text-muted); margin-bottom: 15px; font-weight: 500;">
                    <i class="fas fa-network-wired" style="margin-right: 8px;"></i> Routing Settings (SaaS)
                </h6>
            </div>
            
            <div class="col-md-6">
                <div class="sa-form-group">
                    <label class="sa-form-label">System Subdomain *</label>
                    <div style="display: flex; align-items: center; background: rgba(0,0,0,0.2); border-radius: 8px; border: 1px solid rgba(255,255,255,0.08); overflow: hidden;">
                        <input type="text" name="domain" class="sa-form-control" value="{{ old('domain', $school->domain) }}" required style="border: none; border-radius: 0; background: transparent; padding-right: 5px; text-align: right;" placeholder="schoolname">
                        <span style="color: var(--sa-text-muted); padding: 0 12px; font-size: 13px; font-family: monospace;">.{{ preg_replace('#^https?://#', '', rtrim(env('APP_URL', 'localhost'), '/')) }}</span>
                    </div>
                    @error('domain') <small style="color: var(--sa-danger);">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="sa-form-group">
                    <label class="sa-form-label">Custom Domain</label>
                    <input type="text" name="custom_domain" class="sa-form-control" value="{{ old('custom_domain', $school->custom_domain) }}" placeholder="e.g., erp.myschool.com">
                    @error('custom_domain') <small style="color: var(--sa-danger);">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="col-md-12">
                <hr style="border-color: rgba(255,255,255,0.05); margin: 20px 0;">
                <h6 style="color: var(--sa-text-muted); margin-bottom: 15px; font-weight: 500;">
                    <i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i> Geographic Location
                </h6>
            </div>

            <div class="col-md-6">
                <div class="sa-form-group">
                    <label class="sa-form-label">State (for Map) *</label>
                    <select name="state_id" id="state_id" class="sa-form-control select2" required>
                        <option value="">Select State</option>
                        @foreach($states as $state)
                            <option value="{{ $state->id }}" {{ $school->state_id == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="sa-form-group">
                    <label class="sa-form-label">District (City) *</label>
                    <select name="city_id" id="city_id" class="sa-form-control select2" required>
                        <option value="">Select District</option>
                        @if($school->city_id)
                            @php 
                                $currentCity = \Illuminate\Support\Facades\DB::table('sm_cities')->where('id', $school->city_id)->first();
                            @endphp
                            @if($currentCity)
                                <option value="{{ $currentCity->id }}" selected>{{ $currentCity->name }}</option>
                            @endif
                        @endif
                    </select>
                </div>
            </div>


            <div class="col-md-12">
                <div class="sa-form-group">
                    <label class="sa-form-label">Address</label>
                    <textarea name="address" class="sa-form-control" rows="3">{{ old('address', $school->address) }}</textarea>
                </div>
            </div>
        </div>
        <div style="display: flex; gap: 12px; margin-top: 12px;">
            <button type="submit" class="sa-btn sa-btn-primary"><i class="fas fa-save"></i> Update School</button>
            <a href="{{ route('superadmin.school-list') }}" class="sa-btn sa-btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="{{asset('public/backEnd/vendors/js/select2/select2.min.js')}}"></script>
<script>
    $(document).ready(function() {
        console.log("Geographic logic initializing...");
        
        // Setup CSRF for all AJAX calls
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Helper to initialize Select2
        function initSelect2(selector) {
            if ($.fn.select2) {
                $(selector).select2({
                    width: '100%',
                    placeholder: "Search and select..."
                });
            }
        }

        initSelect2('.select2');

        $('#state_id').on('change', function() {
            var state_id = $(this).val();
            var citySelect = $('#city_id');
            
            if (state_id) {
                alert("DEBUG: State Selected ID = " + state_id);
                citySelect.empty().append('<option value="">Loading districts...</option>');
                if (citySelect.data('select2')) { citySelect.select2('destroy'); }
                
                $.ajax({
                    // Use root-relative URL to avoid CORS/APP_URL mismatch issues
                    url: "/geo/ajax-get-cities",
                    type: "GET",
                    data: { state_id: state_id },
                    dataType: 'text', // Force text to handle whitespace manually
                    success: function(rawResponse) {
                        alert("DEBUG: success! Raw received length: " + String(rawResponse).length);
                        console.log("Geographic Debug: Received Response", { raw: rawResponse });
                        
                        citySelect.empty().append('<option value="">Select District</option>');
                        let data = [];
                        
                        try {
                            const cleanJson = $.trim(rawResponse);
                            data = JSON.parse(cleanJson);
                            alert("DEBUG: JSON parsed successfully. Found " + data.length + " districts.");
                        } catch (e) {
                            alert("DEBUG: JSON parse FAILED! " + e.message);
                            console.error("Geographic Debug: Parse Failed", e);
                        }

                        if (data && data.length > 0) {
                            $.each(data, function(key, value) {
                                citySelect.append('<option value="' + value.id + '">' + value.name + '</option>');
                            });
                        }
                        initSelect2('#city_id');
                        citySelect.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        alert("DEBUG: AJAX fail! status: " + status + " error: " + error);
                        console.error("Geographic Debug: AJAX Error", { status, error, response: xhr.responseText });
                        if (status !== "abort") {
                            citySelect.empty().append('<option value="">Error loading</option>');
                        }
                    }
                });
            } else {
                citySelect.empty().append('<option value="">Select District</option>');
                if (citySelect.data('select2')) { citySelect.select2('destroy'); }
                initSelect2('#city_id');
            }
        });
    });
</script>
@endsection

<!-- Laravel Blade Template Example -->
<!-- Place this in: resources/views/forms/address-form.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    {{ __('Address Form') }}
                </div>

                <div class="card-body">
                    <form action="{{ route('address.store') }}" method="POST" @submit="handleSubmit">
                        @csrf

                        <!-- Vue Address Selector Component -->
                        <ph-address-selector ref="addressSelector"></ph-address-selector>

                        <!-- Hidden fields for form submission -->
                        <div class="d-none">
                            <input type="hidden" id="region-code" name="region_code">
                            <input type="hidden" id="region-name" name="region_name">
                            <input type="hidden" id="province-code" name="province_code">
                            <input type="hidden" id="province-name" name="province_name">
                            <input type="hidden" id="city-code" name="city_code">
                            <input type="hidden" id="city-name" name="city_name">
                            <input type="hidden" id="barangay-code" name="barangay_code">
                            <input type="hidden" id="barangay-name" name="barangay_name">
                        </div>

                        <!-- Additional form fields -->
                        <div class="form-group mt-4">
                            <label for="fullname">Full Name</label>
                            <input
                                type="text"
                                class="form-control @error('fullname') is-invalid @enderror"
                                id="fullname"
                                name="fullname"
                                value="{{ old('fullname') }}"
                                required
                            >
                            @error('fullname')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                            >
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Submit') }}
                            </button>
                        </div>
                    </form>

                    @if ($errors->any())
                        <div class="alert alert-danger mt-3">
                            <strong>{{ __('Validation Error:') }}</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Make sure Vue instance is created in your app.js
    // This data function runs in your Vue app context
    new Vue({
        el: '#app',
        data() {
            return {
                // Your data here
            }
        },
        methods: {
            handleSubmit(e) {
                // Get selected address from component
                const addressData = this.$refs.addressSelector.selectedAddress;

                // Populate hidden fields
                document.getElementById('region-code').value = addressData.region_code;
                document.getElementById('region-name').value = addressData.region_name;
                document.getElementById('province-code').value = addressData.province_code;
                document.getElementById('province-name').value = addressData.province_name;
                document.getElementById('city-code').value = addressData.city_code;
                document.getElementById('city-name').value = addressData.city_name;
                document.getElementById('barangay-code').value = addressData.barangay_code;
                document.getElementById('barangay-name').value = addressData.barangay_name;

                // Form will submit automatically
            }
        }
    });
</script>
@endsection

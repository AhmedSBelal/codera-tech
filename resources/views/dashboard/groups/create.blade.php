{{-- resources/views/dashboard/groups/create.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.create.create_group'))
@section('page-pretitle', __('dashboard.groups.create.groups'))

@section('page-header')
    <!---->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.create.back_to_groups') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-12">
            <form method="POST" action="{{ route('dashboard.groups.store') }}" id="group-form">
                @csrf

                <!-- ════════════════════════════════════════════════════
                                 Basic Information
                ════════════════════════════════════════════════════ -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.groups.create.group_information') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Code -->
                            <div class="col-md-6">
                                <label for="code" class="form-label">
                                    {{ __('dashboard.groups.create.code') }} <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('code') is-invalid @enderror" id="code"
                                    name="code" value="{{ old('code') }}" required placeholder="GRP-2026-A01">
                                <small class="text-muted">{{ __('dashboard.groups.create.code_help') }}</small>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Course -->
                            <div class="col-md-6">
                                <label for="course_id" class="form-label">
                                    {{ __('dashboard.groups.create.course') }} <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('course_id') is-invalid @enderror" id="course_id"
                                    name="course_id" required>
                                    <option value="">{{ __('dashboard.groups.create.select_course') }}</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                            {{ $course->getTranslation('title', app()->getLocale()) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Branch -->
                            <div class="col-md-6">
                                <label for="branch_id" class="form-label">
                                    {{ __('dashboard.groups.create.branch') }} <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('branch_id') is-invalid @enderror" id="branch_id"
                                    name="branch_id" required>
                                    <option value="">{{ __('dashboard.groups.create.select_branch') }}</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Instructor -->
                            <div class="col-md-6">
                                <label for="assigned_instructor_id" class="form-label">
                                    {{ __('dashboard.groups.create.instructor') }}
                                </label>
                                <select class="form-select @error('assigned_instructor_id') is-invalid @enderror"
                                    id="assigned_instructor_id" name="assigned_instructor_id">
                                    <option value="">{{ __('dashboard.groups.create.select_instructor') }}</option>
                                    @foreach($instructors as $instructor)
                                        <option value="{{ $instructor->id }}" {{ old('assigned_instructor_id') == $instructor->id ? 'selected' : '' }}>
                                            {{ $instructor->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('assigned_instructor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Delivery Mode -->
                            <div class="col-md-4">
                                <label for="delivery_mode" class="form-label">
                                    {{ __('dashboard.groups.create.delivery_mode') }} <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('delivery_mode') is-invalid @enderror" id="delivery_mode"
                                    name="delivery_mode" required>
                                    <option value="">{{ __('dashboard.groups.create.select_delivery_mode') }}</option>
                                    <option value="online" {{ old('delivery_mode') == 'online' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.create.online') }}
                                    </option>
                                    <option value="offline" {{ old('delivery_mode') == 'offline' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.create.offline') }}
                                    </option>
                                    <option value="hybrid" {{ old('delivery_mode') == 'hybrid' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.create.hybrid') }}
                                    </option>
                                </select>
                                @error('delivery_mode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Capacity -->
                            <div class="col-md-4">
                                <label for="capacity" class="form-label">
                                    {{ __('dashboard.groups.create.capacity') }} <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control @error('capacity') is-invalid @enderror"
                                    id="capacity" name="capacity" value="{{ old('capacity', 10) }}" min="1" max="1000"
                                    required>
                                @error('capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-4">
                                <label for="status" class="form-label">
                                    {{ __('dashboard.groups.create.status') }} <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status"
                                    required>
                                    <option value="planned" {{ old('status', 'planned') == 'planned' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.create.planned') }}
                                    </option>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.create.active') }}
                                    </option>
                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.create.completed') }}
                                    </option>
                                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.create.cancelled') }}
                                    </option>
                                    <option value="postponed" {{ old('status') == 'postponed' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.create.postponed') }}
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Start Date -->
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">
                                    {{ __('dashboard.groups.create.start_date') }} <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                    id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- End Date -->
                            <div class="col-md-6">
                                <label for="end_date" class="form-label">
                                    {{ __('dashboard.groups.create.end_date') }}
                                </label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                    id="end_date" name="end_date" value="{{ old('end_date') }}">
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ════════════════════════════════════════════════════
                                 Translations (description & notes only)
                ════════════════════════════════════════════════════ -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.groups.create.group_content') }}</h3>
                        <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                            <li class="nav-item">
                                <a href="#arabic-tab" class="nav-link active" data-bs-toggle="tab">
                                    <i class="ti ti-language me-2"></i>{{ __('dashboard.groups.create.arabic') }}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#english-tab" class="nav-link" data-bs-toggle="tab">
                                    <i class="ti ti-language me-2"></i>{{ __('dashboard.groups.create.english') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <!-- Arabic Tab -->
                            <div class="tab-pane active show" id="arabic-tab">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="ar_description" class="form-label">
                                            {{ __('dashboard.groups.create.description') }}
                                            ({{ __('dashboard.groups.create.arabic') }})
                                        </label>
                                        <textarea
                                            class="form-control @error('translations.0.description') is-invalid @enderror"
                                            id="ar_description" name="translations[0][description]"
                                            rows="3">{{ old('translations.0.description') }}</textarea>
                                        <input type="hidden" name="translations[0][language]" value="ar">
                                        @error('translations.0.description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="ar_notes" class="form-label">
                                            {{ __('dashboard.groups.create.notes') }}
                                            ({{ __('dashboard.groups.create.arabic') }})
                                        </label>
                                        <textarea class="form-control @error('translations.0.notes') is-invalid @enderror"
                                            id="ar_notes" name="translations[0][notes]"
                                            rows="3">{{ old('translations.0.notes') }}</textarea>
                                        @error('translations.0.notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- English Tab -->
                            <div class="tab-pane" id="english-tab">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="en_description" class="form-label">
                                            {{ __('dashboard.groups.create.description') }}
                                            ({{ __('dashboard.groups.create.english') }})
                                        </label>
                                        <textarea
                                            class="form-control @error('translations.1.description') is-invalid @enderror"
                                            id="en_description" name="translations[1][description]"
                                            rows="3">{{ old('translations.1.description') }}</textarea>
                                        <input type="hidden" name="translations[1][language]" value="en">
                                        @error('translations.1.description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="en_notes" class="form-label">
                                            {{ __('dashboard.groups.create.notes') }}
                                            ({{ __('dashboard.groups.create.english') }})
                                        </label>
                                        <textarea class="form-control @error('translations.1.notes') is-invalid @enderror"
                                            id="en_notes" name="translations[1][notes]"
                                            rows="3">{{ old('translations.1.notes') }}</textarea>
                                        @error('translations.1.notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ════════════════════════════════════════════════════
                    Group Discounts
                ═══════════════════════════════════════════════════ -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.groups.create.group_discounts') }}</h3>
                        <div class="card-actions">
                            <button type="button" class="btn btn-primary btn-sm" id="add-discount-btn">
                                <i class="ti ti-plus me-1"></i> {{ __('dashboard.groups.create.add_discount') }}
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="discounts-container">
                            @php
                                $discounts = old('discounts', []);
                                $discountCount = count($discounts);
                            @endphp

                            @foreach($discounts as $index => $discount)
                                <div class="discount-item border rounded p-3 mb-3">
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">{{ __('dashboard.groups.create.discount_type') }} <span class="text-danger">*</span></label>
                                            <select class="form-select" name="discounts[{{ $index }}][type]" required>
                                                <option value="percentage" {{ ($discount['type'] ?? 'percentage') == 'percentage' ? 'selected' : '' }}>{{ __('dashboard.groups.create.percentage') }}</option>
                                                <option value="fixed" {{ ($discount['type'] ?? '') == 'fixed' ? 'selected' : '' }}>{{ __('dashboard.groups.create.fixed') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">{{ __('dashboard.groups.create.discount_value') }} <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" min="0" class="form-control"
                                                name="discounts[{{ $index }}][value]" value="{{ $discount['value'] ?? '' }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">{{ __('dashboard.groups.create.reason') }}</label>
                                            <input type="text" class="form-control" name="discounts[{{ $index }}][reason]"
                                                value="{{ $discount['reason'] ?? '' }}"placeholder="e.g., Summer Campaign">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">{{ __('dashboard.groups.create.valid_from') }}</label>
                                            <input type="datetime-local" class="form-control"
                                                name="discounts[{{ $index }}][valid_from]"
                                                value="{{ !empty($discount['valid_from']) ? \Carbon\Carbon::parse($discount['valid_from'])->format('Y-m-d\TH:i') : '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">{{ __('dashboard.groups.create.valid_to') }}</label>
                                            <input type="datetime-local" class="form-control"
                                                name="discounts[{{ $index }}][valid_to]"
                                                value="{{ !empty($discount['valid_to']) ? \Carbon\Carbon::parse($discount['valid_to'])->format('Y-m-d\TH:i') : '' }}">
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-outline-danger w-100 remove-discount-btn">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check form-switch">
                                                <input type="hidden" name="discounts[{{ $index }}][is_active]" value="0">
                                                <input class="form-check-input" type="checkbox"
                                                    name="discounts[{{ $index }}][is_active]" value="1" 
                                                    {{ ($discount['is_active'] ?? true) ? 'checked' : '' }}
                                                    id="isActive{{ $index }}">
                                                <label class="form-check-label" for="isActive{{ $index }}">
                                                    {{ __('dashboard.groups.create.is_active') }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div id="no-discounts-message" class="text-muted text-center py-3"
                            style="display: {{ $discountCount === 0 ? 'block' : 'none' }};">
                            {{ __('dashboard.groups.create.no_discounts_added') }}
                        </div>
                    </div>
                </div>

                <!-- Template for a new discount row -->
                <template id="discount-template">
                    <div class="discount-item border rounded p-3 mb-3">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">{{ __('dashboard.groups.create.discount_type') }} <span class="text-danger">*</span></label>
                                <select class="form-select" name="discounts[__INDEX__][type]" required>
                                    <option value="percentage">{{ __('dashboard.groups.create.percentage') }}</option>
                                    <option value="fixed">{{ __('dashboard.groups.create.fixed') }}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">{{ __('dashboard.groups.create.discount_value') }} <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control"
                                    name="discounts[__INDEX__][value]" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('dashboard.groups.create.reason') }}</label>
                                <input type="text" class="form-control" name="discounts[__INDEX__][reason]">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">{{ __('dashboard.groups.create.valid_from') }}</label>
                                <input type="datetime-local" class="form-control" name="discounts[__INDEX__][valid_from]">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">{{ __('dashboard.groups.create.valid_to') }}</label>
                                <input type="datetime-local" class="form-control" name="discounts[__INDEX__][valid_to]">
                            </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="button" class="btn btn-outline-danger w-100 remove-discount-btn" 
                                            title="{{ __('dashboard.groups.create.remove_discount') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 7l16 0"/>
                                            <path d="M10 11l0 6"/>
                                            <path d="M14 11l0 6"/>
                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                        </svg>
                                        {{ __('dashboard.groups.create.remove') }}
                                    </button>
                                </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="discounts[__INDEX__][is_active]" value="0">
                                    <input class="form-check-input" type="checkbox" name="discounts[__INDEX__][is_active]"
                                        value="1" checked id="isActive__INDEX__">
                                    <label class="form-check-label" for="isActive__INDEX__">
                                        {{ __('dashboard.groups.create.is_active') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- ════════════════════════════════════════════════════
                                 Form Actions
                ════════════════════════════════════════════════════ -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.groups.create.create_group') }}
                            </button>
                            <a href="{{ route('dashboard.groups.index') }}" class="btn btn-secondary ms-2">
                                <i class="ti ti-x me-2"></i>{{ __('dashboard.groups.create.cancel') }}
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Date validation
        document.getElementById('end_date')?.addEventListener('change', function () {
            const startDate = document.getElementById('start_date').value;
            const endDate = this.value;

            if (startDate && endDate && endDate < startDate) {
                this.setCustomValidity('{{ __("dashboard.groups.create.end_date_before_start") }}');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
    <script>
        // Date validation for group start/end dates
        document.getElementById('end_date')?.addEventListener('change', function () {
            const startDate = document.getElementById('start_date').value;
            const endDate = this.value;

            if (startDate && endDate && endDate < startDate) {
                this.setCustomValidity('{{ __("dashboard.groups.create.end_date_before_start") }}');
            } else {
                this.setCustomValidity('');
            }
        });

        // Discounts management and validation
        document.addEventListener('DOMContentLoaded', function() {
            let discountIndex = {{ $discountCount }};
            const container = document.getElementById('discounts-container');
            const template = document.getElementById('discount-template');
            const addBtn = document.getElementById('add-discount-btn');
            const noDiscountsMsg = document.getElementById('no-discounts-message');
            const form = document.getElementById('group-form');

            function updateNoDiscountsMessage() {
                noDiscountsMsg.style.display = container.children.length === 0 ? 'block' : 'none';
            }

            addBtn?.addEventListener('click', function() {
                let templateHtml = template.innerHTML.replace(/__INDEX__/g, discountIndex);
                container.insertAdjacentHTML('beforeend', templateHtml);
                discountIndex++;
                updateNoDiscountsMessage();
            });

            container?.addEventListener('click', function(e) {
                const removeBtn = e.target.closest('.remove-discount-btn');
                if (removeBtn) {
                    removeBtn.closest('.discount-item').remove();
                    updateNoDiscountsMessage();
                }
            });

            updateNoDiscountsMessage();

            // ════════════════════════════════════════════════════
            // Discount Dates Validation (Front-end)
            // ════════════════════════════════════════════════════
            function validateDiscountDates() {
                let isValid = true;
                const discountItems = document.querySelectorAll('.discount-item');
                
                discountItems.forEach(item => {
                    const validFromInput = item.querySelector('input[name*="[valid_from]"]');
                    const validToInput = item.querySelector('input[name*="[valid_to]"]');
                    
                    // إنشاء أو جلب حاوية الأخطاء
                    let errorDiv = item.querySelector('.discount-date-errors');
                    if (!errorDiv) {
                        errorDiv = document.createElement('div');
                        errorDiv.className = 'discount-date-errors text-danger mt-2';
                        errorDiv.style.fontSize = '0.875em';
                        item.appendChild(errorDiv);
                    }
                    errorDiv.innerHTML = ''; // مسح الأخطاء السابقة

                    if (validFromInput && validFromInput.value && validToInput && validToInput.value) {
                        const fromDate = new Date(validFromInput.value);
                        const toDate = new Date(validToInput.value);
                        const minToDate = new Date(fromDate.getTime() + 5 * 60 * 1000); // 5 دقائق

                        if (toDate <= fromDate) {
                            errorDiv.innerHTML += `<div><i class="ti ti-alert-circle me-1"></i>{{ __('dashboard.groups.validation.valid_to_must_be_after_valid_from') }}</div>`;
                            isValid = false;
                        } else if (toDate < minToDate) {
                            errorDiv.innerHTML += `<div><i class="ti ti-alert-circle me-1"></i>{{ __('dashboard.groups.validation.valid_to_must_be_at_least_5_minutes') }}</div>`;
                            isValid = false;
                        }
                    }
                });
                
                return isValid;
            }

            // التحقق الفوري عند تغيير التواريخ
            document.addEventListener('change', function(e) {
                if (e.target.matches('input[name*="[valid_from]"], input[name*="[valid_to]"]')) {
                    validateDiscountDates();
                }
            });

            // منع إرسال النموذج إذا كانت التواريخ غير صالحة
            form?.addEventListener('submit', function(e) {
                if (!validateDiscountDates()) {
                    e.preventDefault();
                    // التمرير إلى أول خطأ ظهر
                    const firstError = document.querySelector('.discount-date-errors:not(:empty)');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
        });
    </script>
@endpush


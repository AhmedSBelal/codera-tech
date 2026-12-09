{{-- resources/views/dashboard/groups/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.edit.edit_group'))
@section('page-pretitle', __('dashboard.groups.edit.groups'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.show', $group->id) }}" class="btn btn-outline-primary">
        <i class="ti ti-eye me-2"></i>{{ __('dashboard.groups.edit.view_group') }}
    </a>
    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.edit.back_to_groups') }}
    </a>
@endsection

@section('content')
    {{-- ✅ رسالة التحذير من الخروج بدون حفظ --}}
    <div id="unsaved-changes-alert" class="alert alert-warning alert-dismissible d-none mb-3" role="alert">
        <i class="ti ti-alert-triangle me-2"></i>
        {{ __('dashboard.groups.edit.unsaved_changes_warning') ?? 'You have unsaved changes!' }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
    </div>

    <div class="row row-deck row-cards">
        <div class="col-12">
            <form method="POST" action="{{ route('dashboard.groups.update', $group->id) }}" id="group-form">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.groups.edit.group_information') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Code -->
                            <div class="col-md-6">
                                <label for="code" class="form-label">
                                    {{ __('dashboard.groups.create.code') }} <span class="text-danger">*</span>
                                </label>
                                {{-- ✅ إصلاح: إضافة fallback للقيمة الحالية --}}
                                <input type="text" class="form-control @error('code') is-invalid @enderror"
                                    id="code" name="code" value="{{ old('code', $group->code) }}" required
                                    placeholder="GRP-2026-A01">
                                <small class="text-muted">{{ __('dashboard.groups.create.code_help') }}</small>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="course_id" class="form-label">{{ __('dashboard.groups.edit.course') }} <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('course_id') is-invalid @enderror" id="course_id"
                                    name="course_id" required>
                                    <option value="">{{ __('dashboard.groups.edit.select_course') }}</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}"
                                            {{ old('course_id', $group->course_id) == $course->id ? 'selected' : '' }}>
                                            {{ $course->getTranslation('title', app()->getLocale()) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="branch_id" class="form-label">{{ __('dashboard.groups.edit.branch') }} <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('branch_id') is-invalid @enderror" id="branch_id"
                                    name="branch_id" required>
                                    <option value="">{{ __('dashboard.groups.edit.select_branch') }}</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            {{ old('branch_id', $group->branch_id) == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="assigned_instructor_id"
                                    class="form-label">{{ __('dashboard.groups.edit.instructor') }}</label>
                                <select class="form-select @error('assigned_instructor_id') is-invalid @enderror"
                                    id="assigned_instructor_id" name="assigned_instructor_id">
                                    <option value="">{{ __('dashboard.groups.edit.select_instructor') }}</option>
                                    @foreach ($instructors as $instructor)
                                        <option value="{{ $instructor->id }}"
                                            {{ old('assigned_instructor_id', $group->assigned_instructor_id) == $instructor->id ? 'selected' : '' }}>
                                            {{ $instructor->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('assigned_instructor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="delivery_mode"
                                    class="form-label">{{ __('dashboard.groups.edit.delivery_mode') }} <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('delivery_mode') is-invalid @enderror" id="delivery_mode"
                                    name="delivery_mode" required>
                                    <option value="">{{ __('dashboard.groups.edit.select_delivery_mode') }}</option>
                                    <option value="online"
                                        {{ old('delivery_mode', $group->delivery_mode?->value ?? $group->delivery_mode) == 'online' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.edit.online') }}
                                    </option>
                                    <option value="offline"
                                        {{ old('delivery_mode', $group->delivery_mode?->value ?? $group->delivery_mode) == 'offline' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.edit.offline') }}
                                    </option>
                                    <option value="hybrid"
                                        {{ old('delivery_mode', $group->delivery_mode?->value ?? $group->delivery_mode) == 'hybrid' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.edit.hybrid') }}
                                    </option>
                                </select>
                                @error('delivery_mode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="capacity" class="form-label">{{ __('dashboard.groups.edit.capacity') }} <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('capacity') is-invalid @enderror"
                                    id="capacity" name="capacity" value="{{ old('capacity', $group->capacity) }}"
                                    min="1" max="1000" required>
                                {{-- ✅ تحذير لو السعة صغيرة جداً --}}
                                <small id="capacity-warning" class="text-warning d-none">
                                    <i class="ti ti-alert-triangle me-1"></i>
                                    {{ __('dashboard.groups.edit.capacity_warning') ?? 'Capacity is very small' }}
                                </small>
                                @error('capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="status" class="form-label">{{ __('dashboard.groups.edit.status') }} <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status"
                                    name="status" required>
                                    <option value="planned"
                                        {{ old('status', $group->status?->value ?? $group->status) == 'planned' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.edit.planned') }}
                                    </option>
                                    <option value="active"
                                        {{ old('status', $group->status?->value ?? $group->status) == 'active' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.edit.active') }}
                                    </option>
                                    <option value="completed"
                                        {{ old('status', $group->status?->value ?? $group->status) == 'completed' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.edit.completed') }}
                                    </option>
                                    <option value="cancelled"
                                        {{ old('status', $group->status?->value ?? $group->status) == 'cancelled' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.edit.cancelled') }}
                                    </option>
                                    <option value="postponed"
                                        {{ old('status', $group->status?->value ?? $group->status) == 'postponed' ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.edit.postponed') }}
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="start_date" class="form-label">{{ __('dashboard.groups.edit.start_date') }}
                                    <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                    id="start_date" name="start_date"
                                    value="{{ old('start_date', $group->start_date->format('Y-m-d')) }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="end_date"
                                    class="form-label">{{ __('dashboard.groups.edit.end_date') }}</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                    id="end_date" name="end_date"
                                    value="{{ old('end_date', $group->end_date?->format('Y-m-d')) }}">
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Translations (description & notes only) -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.groups.edit.group_content') }}</h3>
                        <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                            <li class="nav-item">
                                <a href="#arabic-tab" class="nav-link active" data-bs-toggle="tab">
                                    <i class="ti ti-language me-2"></i>{{ __('dashboard.groups.edit.arabic') }}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#english-tab" class="nav-link" data-bs-toggle="tab">
                                    <i class="ti ti-language me-2"></i>{{ __('dashboard.groups.edit.english') }}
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
                                            {{ __('dashboard.groups.edit.description') }}
                                            ({{ __('dashboard.groups.edit.arabic') }})
                                        </label>
                                        <textarea class="form-control @error('translations.0.description') is-invalid @enderror" id="ar_description"
                                            name="translations[0][description]" rows="3" dir="rtl">{{ old('translations.0.description', $group->getTranslation('description', 'ar')) }}</textarea>
                                        <input type="hidden" name="translations[0][language]" value="ar">
                                        @error('translations.0.description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="ar_notes" class="form-label">
                                            {{ __('dashboard.groups.edit.notes') }}
                                            ({{ __('dashboard.groups.edit.arabic') }})
                                        </label>
                                        <textarea class="form-control @error('translations.0.notes') is-invalid @enderror" id="ar_notes"
                                            name="translations[0][notes]" rows="3" dir="rtl">{{ old('translations.0.notes', $group->getTranslation('notes', 'ar')) }}</textarea>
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
                                            {{ __('dashboard.groups.edit.description') }}
                                            ({{ __('dashboard.groups.edit.english') }})
                                        </label>
                                        <textarea class="form-control @error('translations.1.description') is-invalid @enderror" id="en_description"
                                            name="translations[1][description]" rows="3" dir="ltr">{{ old('translations.1.description', $group->getTranslation('description', 'en')) }}</textarea>
                                        <input type="hidden" name="translations[1][language]" value="en">
                                        @error('translations.1.description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="en_notes" class="form-label">
                                            {{ __('dashboard.groups.edit.notes') }}
                                            ({{ __('dashboard.groups.edit.english') }})
                                        </label>
                                        <textarea class="form-control @error('translations.1.notes') is-invalid @enderror" id="en_notes"
                                            name="translations[1][notes]" rows="3" dir="ltr">{{ old('translations.1.notes', $group->getTranslation('notes', 'en')) }}</textarea>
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
                        <h3 class="card-title">{{ __('dashboard.groups.edit.group_discounts') }}</h3>
                        <div class="card-actions">
                            <button type="button" class="btn btn-primary btn-sm" id="add-discount-btn">
                                <i class="ti ti-plus me-1"></i> {{ __('dashboard.groups.edit.add_discount') }}
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="discounts-container">
                            @php
                                $discounts =
                                    old('discounts') ?? $group->discounts->map(fn($d) => $d->toArray())->toArray();
                                $discountCount = count($discounts);
                            @endphp

                            @foreach ($discounts as $index => $discount)
                                <div class="discount-item border rounded p-3 mb-3">
                                    @if (!empty($discount['id']))
                                        <input type="hidden" name="discounts[{{ $index }}][id]"
                                            value="{{ $discount['id'] }}">
                                    @endif
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">{{ __('dashboard.groups.edit.discount_type') }}
                                                <span class="text-danger">*</span></label>
                                            {{-- ✅ إضافة is-invalid و @error --}}
                                            <select
                                                class="form-select @error('discounts.' . $index . '.type') is-invalid @enderror"
                                                name="discounts[{{ $index }}][type]" required>
                                                <option value="percentage"
                                                    {{ ($discount['type'] ?? 'percentage') == 'percentage' ? 'selected' : '' }}>
                                                    {{ __('dashboard.groups.edit.percentage') }}</option>
                                                <option value="fixed"
                                                    {{ ($discount['type'] ?? '') == 'fixed' ? 'selected' : '' }}>
                                                    {{ __('dashboard.groups.edit.fixed') }}</option>
                                            </select>
                                            @error('discounts.' . $index . '.type')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">{{ __('dashboard.groups.edit.discount_value') }}
                                                <span class="text-danger">*</span></label>
                                            {{-- ✅ إضافة is-invalid و @error --}}
                                            <input type="number" step="0.01" min="0"
                                                class="form-control @error('discounts.' . $index . '.value') is-invalid @enderror"
                                                name="discounts[{{ $index }}][value]"
                                                value="{{ $discount['value'] ?? '' }}" required>
                                            @error('discounts.' . $index . '.value')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">{{ __('dashboard.groups.edit.reason') }}</label>
                                            <input type="text"
                                                class="form-control @error('discounts.' . $index . '.reason') is-invalid @enderror"
                                                name="discounts[{{ $index }}][reason]"
                                                value="{{ $discount['reason'] ?? '' }}">
                                            @error('discounts.' . $index . '.reason')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">{{ __('dashboard.groups.edit.valid_from') }}</label>
                                            {{-- ✅ إضافة is-invalid و @error --}}
                                            <input type="datetime-local"
                                                class="form-control @error('discounts.' . $index . '.valid_from') is-invalid @enderror"
                                                name="discounts[{{ $index }}][valid_from]"
                                                value="{{ !empty($discount['valid_from']) ? \Carbon\Carbon::parse($discount['valid_from'])->format('Y-m-d\TH:i') : '' }}">
                                            @error('discounts.' . $index . '.valid_from')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">{{ __('dashboard.groups.edit.valid_to') }}</label>
                                            {{-- ✅ إضافة is-invalid و @error --}}
                                            <input type="datetime-local"
                                                class="form-control @error('discounts.' . $index . '.valid_to') is-invalid @enderror"
                                                name="discounts[{{ $index }}][valid_to]"
                                                value="{{ !empty($discount['valid_to']) ? \Carbon\Carbon::parse($discount['valid_to'])->format('Y-m-d\TH:i') : '' }}">
                                            @error('discounts.' . $index . '.valid_to')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end">
                                            <button type="button"
                                                class="btn btn-outline-danger w-100 remove-discount-btn"
                                                title="{{ __('dashboard.groups.create.remove_discount') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M4 7l16 0" />
                                                    <path d="M10 11l0 6" />
                                                    <path d="M14 11l0 6" />
                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                </svg>
                                                {{ __('dashboard.groups.create.remove') }}
                                            </button>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check form-switch">
                                                <input type="hidden" name="discounts[{{ $index }}][is_active]"
                                                    value="0">
                                                <input class="form-check-input" type="checkbox"
                                                    name="discounts[{{ $index }}][is_active]" value="1"
                                                    {{ $discount['is_active'] ?? true ? 'checked' : '' }}
                                                    id="isActive{{ $index }}">
                                                <label class="form-check-label" for="isActive{{ $index }}">
                                                    {{ __('dashboard.groups.edit.is_active') }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div id="no-discounts-message" class="text-muted text-center py-3"
                            style="display: {{ $discountCount === 0 ? 'block' : 'none' }};">
                            {{ __('dashboard.groups.edit.no_discounts_added') }}
                        </div>
                    </div>
                </div>

                <!-- Template for a new discount row -->
                <template id="discount-template">
                    <div class="discount-item border rounded p-3 mb-3">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">{{ __('dashboard.groups.edit.discount_type') }} <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" name="discounts[__INDEX__][type]" required>
                                    <option value="percentage">{{ __('dashboard.groups.edit.percentage') }}</option>
                                    <option value="fixed">{{ __('dashboard.groups.edit.fixed') }}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">{{ __('dashboard.groups.edit.discount_value') }} <span
                                        class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control"
                                    name="discounts[__INDEX__][value]" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('dashboard.groups.edit.reason') }}</label>
                                <input type="text" class="form-control" name="discounts[__INDEX__][reason]">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">{{ __('dashboard.groups.edit.valid_from') }}</label>
                                <input type="datetime-local" class="form-control"
                                    name="discounts[__INDEX__][valid_from]">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">{{ __('dashboard.groups.edit.valid_to') }}</label>
                                <input type="datetime-local" class="form-control" name="discounts[__INDEX__][valid_to]">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-danger w-100 remove-discount-btn"
                                    title="{{ __('dashboard.groups.create.remove_discount') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M4 7l16 0" />
                                        <path d="M10 11l0 6" />
                                        <path d="M14 11l0 6" />
                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                    </svg>
                                    {{ __('dashboard.groups.create.remove') }}
                                </button>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="discounts[__INDEX__][is_active]" value="0">
                                    <input class="form-check-input" type="checkbox"
                                        name="discounts[__INDEX__][is_active]" value="1" checked
                                        id="isActive__INDEX__">
                                    <label class="form-check-label" for="isActive__INDEX__">
                                        {{ __('dashboard.groups.edit.is_active') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Form Actions -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <button type="submit" class="btn btn-primary" id="submit-btn">
                                <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.groups.edit.update_group') }}
                            </button>
                            <a href="{{ route('dashboard.groups.show', $group->id) }}"
                                class="btn btn-outline-primary ms-2 unsaved-check-link">
                                <i class="ti ti-eye me-2"></i>{{ __('dashboard.groups.edit.view_group') }}
                            </a>
                            <a href="{{ route('dashboard.groups.index') }}"
                                class="btn btn-secondary ms-2 unsaved-check-link">
                                <i class="ti ti-x me-2"></i>{{ __('dashboard.groups.edit.cancel') }}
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
        document.addEventListener('DOMContentLoaded', function() {
            // ════════════════════════════════════════════════════
            // 1. المتغيرات الأساسية
            // ════════════════════════════════════════════════════
            const form = document.getElementById('group-form');
            let formModified = false;
            let isSubmitting = false;
            const originalTitle = document.title; // نحفظ العنوان الأصلي

            // ════════════════════════════════════════════════════
            // 2. دالة لتحديث حالة التعديل
            // ════════════════════════════════════════════════════
            function markAsModified() {
                if (formModified) return; // لو بالفعل معدّل، ما نعملش حاجة
                formModified = true;

                // ✅ نظهر banner التحذير
                const alertBox = document.getElementById('unsaved-changes-alert');
                if (alertBox) alertBox.classList.remove('d-none');

                // ✅ نضيف indicator في عنوان الصفحة (tab title)
                if (!document.title.startsWith('⚠')) {
                    document.title = '⚠ ' + document.title;
                }

                // ✅ نغير لون زر الحفظ عشان يلفت الانتباه
                const submitBtn = document.getElementById('submit-btn');
                if (submitBtn) {
                    submitBtn.classList.add('btn-pulse');
                }
            }

            function markAsSaved() {
                formModified = false;

                // نخفي banner التحذير
                const alertBox = document.getElementById('unsaved-changes-alert');
                if (alertBox) alertBox.classList.add('d-none');

                // نرجع العنوان الأصلي
                document.title = originalTitle;

                // نرجع لون زر الحفظ
                const submitBtn = document.getElementById('submit-btn');
                if (submitBtn) {
                    submitBtn.classList.remove('btn-pulse');
                }
            }

            // ════════════════════════════════════════════════════
            // 3. تتبع التغييرات في الفورم
            // ════════════════════════════════════════════════════
            form?.addEventListener('input', markAsModified);

            form?.addEventListener('change', function(e) {
                if (e.target.tagName === 'SELECT' || e.target.type === 'checkbox') {
                    markAsModified();
                }
            });

            // ════════════════════════════════════════════════════
            // 4. ❌ شيلنا beforeunload (اللي كان بيعمل alert وحش)
            // ════════════════════════════════════════════════════
            // مفيش beforeunload تاني!

            // ════════════════════════════════════════════════════
            // 5. دالة SweetAlert2 للتأكيد
            // ════════════════════════════════════════════════════
            function confirmLeave() {
                if (typeof Swal === 'undefined') {
                    return Promise.resolve(
                        confirm(
                            '{{ __('dashboard.groups.edit.confirm_leave') ?? 'You have unsaved changes. Are you sure you want to leave?' }}'
                        )
                    );
                }

                return Swal.fire({
                    title: '{{ __('dashboard.groups.edit.unsaved_changes_title') ?? 'Unsaved Changes' }}',
                    text: '{{ __('dashboard.groups.edit.confirm_leave') ?? 'You have unsaved changes. Are you sure you want to leave?' }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '{{ __('dashboard.groups.edit.yes_leave') ?? 'Yes, leave' }}',
                    cancelButtonText: '{{ __('dashboard.groups.edit.stay_here') ?? 'Stay here' }}',
                    reverseButtons: true,
                    focusCancel: true,
                    allowOutsideClick: false,
                    allowEscapeKey: true,
                }).then((result) => result.isConfirmed);
            }

            // ════════════════════════════════════════════════════
            // 6. ربط الدالة بالروابط الداخلية (Cancel / View Group)
            // ════════════════════════════════════════════════════
            document.querySelectorAll('.unsaved-check-link').forEach(link => {
                link.addEventListener('click', async function(e) {
                    if (!formModified) return;

                    e.preventDefault();
                    const shouldLeave = await confirmLeave();

                    if (shouldLeave) {
                        markAsSaved();
                        window.location.href = this.href;
                    }
                });
            });

            // ════════════════════════════════════════════════════
            // 7. ✅ تحذير عند الضغط على أي رابط في الـ sidebar/navbar
            // ════════════════════════════════════════════════════
            // (اختياري) لو عايز تحذر المستخدم حتى لو ضغط على روابط في الـ sidebar
            document.querySelectorAll('a.sidebar-link, a.nav-link').forEach(link => {
                // نتجاهل الروابط اللي بتفتح في tab جديد أو anchors
                if (link.target === '_blank' || link.getAttribute('href')?.startsWith('#')) return;
                // نتجاهل الروابط اللي جوه الفورم نفسه
                if (link.closest('#group-form')) return;

                link.addEventListener('click', async function(e) {
                    if (!formModified) return;

                    e.preventDefault();
                    const shouldLeave = await confirmLeave();

                    if (shouldLeave) {
                        markAsSaved();
                        window.location.href = this.href;
                    }
                });
            });

            // ════════════════════════════════════════════════════
            // 8. التحقق من تاريخ البداية والنهاية
            // ════════════════════════════════════════════════════
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');

            function validateDates() {
                const start = startDateInput?.value;
                const end = endDateInput?.value;

                if (start && end && end < start) {
                    endDateInput.setCustomValidity('{{ __('dashboard.groups.edit.end_date_before_start') }}');
                    endDateInput.classList.add('is-invalid');
                } else {
                    endDateInput.setCustomValidity('');
                    endDateInput.classList.remove('is-invalid');
                }
            }

            startDateInput?.addEventListener('change', validateDates);
            endDateInput?.addEventListener('change', validateDates);

            // ════════════════════════════════════════════════════
            // 9. تحذير السعة الصغيرة
            // ════════════════════════════════════════════════════
            const capacityInput = document.getElementById('capacity');
            const capacityWarning = document.getElementById('capacity-warning');

            capacityInput?.addEventListener('input', function() {
                const value = parseInt(this.value);
                if (!isNaN(value) && value < 5) {
                    capacityWarning?.classList.remove('d-none');
                } else {
                    capacityWarning?.classList.add('d-none');
                }
            });

            // ════════════════════════════════════════════════════
            // 10. إدارة الخصومات (Discounts)
            // ════════════════════════════════════════════════════
            let discountIndex = {{ $discountCount }};
            const container = document.getElementById('discounts-container');
            const template = document.getElementById('discount-template');
            const addBtn = document.getElementById('add-discount-btn');
            const noDiscountsMsg = document.getElementById('no-discounts-message');

            function updateNoDiscountsMessage() {
                noDiscountsMsg.style.display = container.children.length === 0 ? 'block' : 'none';
            }

            addBtn?.addEventListener('click', function() {
                let templateHtml = template.innerHTML.replace(/__INDEX__/g, discountIndex);
                container.insertAdjacentHTML('beforeend', templateHtml);
                discountIndex++;
                updateNoDiscountsMessage();
                markAsModified();
            });

            // تأكيد قبل حذف خصم
            container?.addEventListener('click', async function(e) {
                const removeBtn = e.target.closest('.remove-discount-btn');
                if (removeBtn) {
                    let shouldDelete = true;
                    if (typeof Swal !== 'undefined') {
                        const result = await Swal.fire({
                            title: '{{ __('dashboard.groups.edit.confirm_delete_discount_title') ?? 'Delete Discount?' }}',
                            text: '{{ __('dashboard.groups.edit.confirm_delete_discount_text') ?? 'This discount will be removed from the group.' }}',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: '{{ __('dashboard.groups.edit.yes_delete') ?? 'Yes, delete' }}',
                            cancelButtonText: '{{ __('dashboard.groups.edit.cancel') ?? 'Cancel' }}',
                        });
                        shouldDelete = result.isConfirmed;
                    } else {
                        shouldDelete = confirm(
                            '{{ __('dashboard.groups.edit.confirm_delete_discount_text') ?? 'This discount will be removed. Continue?' }}'
                        );
                    }

                    if (shouldDelete) {
                        removeBtn.closest('.discount-item').remove();
                        updateNoDiscountsMessage();
                        markAsModified();
                    }
                }
            });

            updateNoDiscountsMessage();

            // ════════════════════════════════════════════════════
            // 11. التحقق من تواريخ الخصومات
            // ════════════════════════════════════════════════════
            function validateDiscountDates() {
                let isValid = true;
                const discountItems = document.querySelectorAll('.discount-item');

                discountItems.forEach(item => {
                    const validFromInput = item.querySelector('input[name*="[valid_from]"]');
                    const validToInput = item.querySelector('input[name*="[valid_to]"]');

                    let errorDiv = item.querySelector('.discount-date-errors');
                    if (!errorDiv) {
                        errorDiv = document.createElement('div');
                        errorDiv.className = 'discount-date-errors text-danger mt-2';
                        errorDiv.style.fontSize = '0.875em';
                        item.appendChild(errorDiv);
                    }
                    errorDiv.innerHTML = '';

                    if (validFromInput?.value && validToInput?.value) {
                        const fromDate = new Date(validFromInput.value);
                        const toDate = new Date(validToInput.value);
                        const minToDate = new Date(fromDate.getTime() + 5 * 60 * 1000);

                        if (toDate <= fromDate) {
                            errorDiv.innerHTML +=
                                `<div><i class="ti ti-alert-circle me-1"></i>{{ __('dashboard.groups.validation.valid_to_must_be_after_valid_from') }}</div>`;
                            validToInput.classList.add('is-invalid');
                            isValid = false;
                        } else if (toDate < minToDate) {
                            errorDiv.innerHTML +=
                                `<div><i class="ti ti-alert-circle me-1"></i>{{ __('dashboard.groups.validation.valid_to_must_be_at_least_5_minutes') }}</div>`;
                            validToInput.classList.add('is-invalid');
                            isValid = false;
                        } else {
                            validToInput.classList.remove('is-invalid');
                        }
                    } else {
                        validToInput?.classList.remove('is-invalid');
                    }

                    // تحقق من قيمة الخصم
                    const typeSelect = item.querySelector('select[name*="[type]"]');
                    const valueInput = item.querySelector('input[name*="[value]"]');
                    if (typeSelect?.value === 'percentage' && valueInput) {
                        const val = parseFloat(valueInput.value);
                        if (!isNaN(val) && val > 100) {
                            valueInput.classList.add('is-invalid');
                            let valueErrorDiv = item.querySelector('.discount-value-error');
                            if (!valueErrorDiv) {
                                valueErrorDiv = document.createElement('div');
                                valueErrorDiv.className = 'discount-value-error text-danger mt-1';
                                valueErrorDiv.style.fontSize = '0.875em';
                                valueInput.parentElement.appendChild(valueErrorDiv);
                            }
                            valueErrorDiv.innerHTML =
                                `<i class="ti ti-alert-circle me-1"></i>{{ __('dashboard.groups.validation.percentage_cannot_exceed_100') ?? 'Percentage cannot exceed 100' }}`;
                            isValid = false;
                        } else {
                            valueInput.classList.remove('is-invalid');
                            const valueErrorDiv = item.querySelector('.discount-value-error');
                            if (valueErrorDiv) valueErrorDiv.remove();
                        }
                    }
                });

                return isValid;
            }

            document.addEventListener('change', function(e) {
                if (e.target.matches(
                        'input[name*="[valid_from]"], input[name*="[valid_to]"], select[name*="[type]"]')) {
                    validateDiscountDates();
                }
            });

            document.addEventListener('input', function(e) {
                if (e.target.matches('input[name*="[value]"]')) {
                    validateDiscountDates();
                }
            });

            // ════════════════════════════════════════════════════
            // 12. منع الإرسال المزدوج + التحقق النهائي
            // ════════════════════════════════════════════════════
            const submitBtn = document.getElementById('submit-btn');
            const originalBtnHtml = submitBtn?.innerHTML;

            form?.addEventListener('submit', function(e) {
                if (!validateDiscountDates()) {
                    e.preventDefault();
                    const firstError = document.querySelector(
                        '.discount-date-errors:not(:empty), .discount-value-error:not(:empty)');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                    return;
                }

                validateDates();
                if (endDateInput?.validationMessage) {
                    e.preventDefault();
                    endDateInput.reportValidity();
                    return;
                }

                if (submitBtn.disabled) {
                    e.preventDefault();
                    return;
                }

                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>{{ __('dashboard.groups.edit.saving') ?? 'Saving...' }}';
                isSubmitting = true;
                markAsSaved(); // ✅ نعتبر إن البيانات اتحفظت
            });

            window.addEventListener('pageshow', function() {
                if (submitBtn && submitBtn.disabled) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                    isSubmitting = false;
                }
            });
        });
    </script>
@endpush

<!-- ✅ CSS للـ pulse animation على زر الحفظ -->
@push('css')
    <style>
        /* Animation لجذب الانتباه لزر الحفظ */
        @keyframes btnPulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(32, 107, 196, 0.7);
            }

            50% {
                box-shadow: 0 0 0 10px rgba(32, 107, 196, 0);
            }
        }

        .btn-pulse {
            animation: btnPulse 2s infinite;
        }

        /* تحسين شكل banner التحذير */
        #unsaved-changes-alert {
            position: sticky;
            top: 0;
            z-index: 100;
            border-left: 4px solid #f59f00;
        }
    </style>
@endpush

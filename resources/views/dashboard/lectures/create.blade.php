{{-- dashboard.lectures.create --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.create.title'))
@section('page-pretitle', __('dashboard.lectures.create.management'))

@section('page-header')
     <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-secondary">
        <x-icon name="arrow-left" class="icon me-2" />
        {{ __('dashboard.lectures.create.back') }}
    </a>
@endsection

{{-- @section('page-actions')
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard.lectures.index') }}" class="btn btn-secondary">
        <x-icon name="arrow-left" class="icon me-2" />
        {{ __('dashboard.lectures.create.back') }}
    </a>
@endsection --}}

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.lectures.create.create_lecture') }}</h3>
                </div>
                <div class="card-body">
                    <form id="lectureForm" method="POST" action="{{ route('dashboard.lectures.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="group_id"
                                class="form-label required">{{ __('dashboard.lectures.create.group') }}</label>
                            <select class="form-select @error('group_id') is-invalid @enderror" id="group_id"
                                name="group_id" required>
                                <option value="">{{ __('dashboard.lectures.create.select_group') }}</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}" @selected(old('group_id', request('group_id')) == $group->id)>
                                        {{ $group->code }}{{ $group->course?->title ? ' - ' . $group->course->title : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('group_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="lecture_number" class="form-label required">
                                    {{ __('dashboard.lectures.create.lecture_number') }}
                                </label>
                                <input type="number" class="form-control @error('lecture_number') is-invalid @enderror"
                                    id="lecture_number" name="lecture_number" value="{{ old('lecture_number') }}"
                                    min="1" max="999" {{-- سيتم تحديثه بالجافاسكريبت --}} required>
                                <div class="form-text text-muted" id="lecture_number_hint">
                                    {{ __('dashboard.lectures.create.lecture_number_hint') }}
                                </div>
                                @error('lecture_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date"
                                    class="form-label required">{{ __('dashboard.lectures.create.date') }}</label>
                                {{-- مفيش min: المحاضرات القديمة مسموحة --}}
                                <input type="date" class="form-control @error('date') is-invalid @enderror"
                                    id="date" name="date" value="{{ old('date') }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_time"
                                    class="form-label required">{{ __('dashboard.lectures.create.start_time') }}</label>
                                <input type="time" class="form-control @error('start_time') is-invalid @enderror"
                                    id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_time"
                                    class="form-label required">{{ __('dashboard.lectures.create.end_time') }}</label>
                                <input type="time" class="form-control @error('end_time') is-invalid @enderror"
                                    id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="instructor_id" class="form-label" id="instructor-label">
                                {{ __('dashboard.lectures.create.instructor') }}
                                <span class="text-danger d-none" id="instructor-star">*</span>
                            </label>
                            <select class="form-select @error('instructor_id') is-invalid @enderror" id="instructor_id"
                                name="instructor_id">
                                <option value="">{{ __('dashboard.lectures.create.select_instructor') }}</option>
                                @foreach ($instructors as $instructor)
                                    <option value="{{ $instructor->id }}" @selected(old('instructor_id') == $instructor->id)>
                                        {{ $instructor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('instructor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="room" class="form-label">{{ __('dashboard.lectures.create.room') }}</label>
                                <input type="text" class="form-control @error('room') is-invalid @enderror"
                                    id="room" name="room" value="{{ old('room') }}" maxlength="255">
                                @error('room')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="meeting_link"
                                    class="form-label">{{ __('dashboard.lectures.create.meeting_link') }}</label>
                                <input type="url" dir="ltr"
                                    class="form-control @error('meeting_link') is-invalid @enderror" id="meeting_link"
                                    name="meeting_link" value="{{ old('meeting_link') }}" maxlength="500">
                                @error('meeting_link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="topics_covered"
                                class="form-label">{{ __('dashboard.lectures.create.topics_covered') }}</label>
                            <textarea class="form-control @error('topics_covered') is-invalid @enderror" id="topics_covered"
                                name="topics_covered" rows="4" maxlength="1000"
                                placeholder="{{ __('dashboard.lectures.create.topics_placeholder') }}">{{ old('topics_covered') }}</textarea>
                            @error('topics_covered')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-check">
                                <input class="form-check-input" type="checkbox" id="delivered" name="delivered"
                                    value="1" @checked(old('delivered'))>
                                <span
                                    class="form-check-label">{{ __('dashboard.lectures.create.mark_as_delivered') }}</span>
                            </label>
                            <div class="form-hint">{{ __('dashboard.lectures.create.delivered_hint') }}</div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                            <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-secondary">
                                {{ __('dashboard.lectures.create.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary" id="saveButton">
                                {{ __('dashboard.lectures.create.save') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.lectures.create.help') }}</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h5>{{ __('dashboard.lectures.create.lecture_number_note') }}</h5>
                        <p class="text-muted">{{ __('dashboard.lectures.create.lecture_number_description') }}</p>
                    </div>
                    <div class="mb-3">
                        <h5>{{ __('dashboard.lectures.create.date_note') }}</h5>
                        <p class="text-muted">{{ __('dashboard.lectures.create.date_description') }}</p>
                    </div>
                    <div class="mb-0">
                        <h5>{{ __('dashboard.lectures.create.instructor_note') }}</h5>
                        <p class="text-muted">{{ __('dashboard.lectures.create.instructor_description') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('lectureForm');
            const saveButton = document.getElementById('saveButton');
            const delivered = document.getElementById('delivered');
            const instructor = document.getElementById('instructor_id');
            const instructorStar = document.getElementById('instructor-star');
            const dateInput = document.getElementById('date');

            const T = {
                title: @json(__('dashboard.common.validation_error')),
                timeError: @json(__('dashboard.lectures.create.time_error')),
                instructorRequired: @json(__('dashboard.lectures.controller.instructor_required_for_delivery')),
                futureDelivered: @json(__('dashboard.lectures.create.future_lecture_cannot_be_delivered')),
                saving: @json(__('dashboard.lectures.create.saving')),
            };

            // المدرّس إجباري لو "تم التسليم"
            function syncInstructorRequired() {
                instructorStar.classList.toggle('d-none', !delivered.checked);
            }
            delivered.addEventListener('change', syncInstructorRequired);
            syncInstructorRequired();

            form.addEventListener('submit', function(e) {
                const errors = [];

                if (document.getElementById('start_time').value >= document.getElementById('end_time')
                    .value) {
                    errors.push(T.timeError);
                }

                if (delivered.checked) {
                    if (!instructor.value) errors.push(T.instructorRequired);

                    const today = new Date();
                    const todayStr = [
                        today.getFullYear(),
                        String(today.getMonth() + 1).padStart(2, '0'),
                        String(today.getDate()).padStart(2, '0'),
                    ].join('-');
                    if (dateInput.value && dateInput.value > todayStr) errors.push(T.futureDelivered);
                }

                if (errors.length) {
                    e.preventDefault();
                    errors.forEach(msg => window.showToast('error', T.title, msg, {
                        timer: 0
                    }));
                    return;
                }

                // منع الضغط المزدوج
                saveButton.disabled = true;
                saveButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>' + T.saving;
            });

            const groupIdSelect = document.getElementById('group_id');
            const lectureNumberInput = document.getElementById('lecture_number');
            const lectureNumberHint = document.getElementById('lecture_number_hint');

            // دالة لجلب الرقم التالي عند تغيير الجروب
            function fetchNextLectureNumber() {
                const groupId = groupIdSelect.value;
                if (!groupId) {
                    lectureNumberInput.value = '';
                    lectureNumberInput.removeAttribute('max');
                    lectureNumberHint.textContent = '';
                    return;
                }

                // عرض حالة تحميل
                lectureNumberInput.placeholder = 'جاري الحساب...';

                fetch(`{{ route('dashboard.lectures.next-number') }}?group_id=${groupId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if (data.is_course_full) {
                                lectureNumberInput.value = '';
                                lectureNumberInput.disabled = true;
                                lectureNumberHint.textContent = data.message;
                                lectureNumberHint.className = 'form-text text-danger fw-bold';
                            } else {
                                lectureNumberInput.value = data.next_number;
                                lectureNumberInput.max = data.max_allowed;
                                lectureNumberInput.disabled = false;
                                lectureNumberHint.textContent =
                                    `الحد الأقصى لهذا الكورس: ${data.max_allowed} محاضرة`;
                                lectureNumberHint.className = 'form-text text-muted';
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching next lecture number:', error);
                        lectureNumberInput.placeholder = 'أدخل الرقم يدوياً';
                    });
            }

            // تشغيل الدالة عند تغيير الجروب
            groupIdSelect.addEventListener('change', fetchNextLectureNumber);

            // تشغيلها مرة واحدة عند التحميل لو كان هناك قيمة مختارة مسبقاً (مثلاً عند العودة بخطأ Validation)
            if (groupIdSelect.value) {
                fetchNextLectureNumber();
            }
        });
    </script>
@endpush

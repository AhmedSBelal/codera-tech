{{-- resources/views/dashboard/backups/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.backups.index.title'))
@section('page-pretitle', __('dashboard.backups.index.pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(App\Enums\Permission::CREATE_BACKUPS->value)
        <div class="btn-list">
            <form action="{{ route('dashboard.backups.create') }}" method="POST" id="create-backup-form">
                @csrf
                <button type="submit" class="btn btn-primary" id="createBackupBtn">
                    <x-icon name="database-export" class="icon me-2" />
                    {{ __('dashboard.backups.index.create_now') }}
                </button>
            </form>
        </div>
    @endcan
@endsection

@section('content')
    <div class="row">
        <div class="col-12">

            {{-- عرض رسائل الخطأ إن وجدت --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <x-icon name="alert-circle" class="icon me-2" />
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="alert alert-info d-flex align-items-center gap-2">
                <x-icon name="info-circle" />
                <div>
                    {{ __('dashboard.backups.index.info_note') }}
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.backups.index.list_title') }}</h3>
                </div>

                 <x-table-filter
                    :action="route('dashboard.backups.index')"
                    searchName="search"
                    :searchPlaceholder="__('dashboard.backups.index.search_placeholder')"
                    :perPageOptions="[10, 25, 50, 100]"
                    :clearRoute="route('dashboard.backups.index')"
                    transPrefix="dashboard.backups.index.filter"
                >
                    {{-- ⬇️ إضافة فلاتر مخصصة متقدمة عبر الـ Slot --}}
                    
                    <!-- فلتر الحالة -->
                    <div class="col-md-3">
                        <label for="filter_status" class="form-label">{{ __('dashboard.backups.index.filter.status') }}</label>
                        <select name="status" id="filter_status" class="form-select tbl-filter-autosubmit">
                            <option value="">{{ __('dashboard.backups.index.filter.all') }}</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('dashboard.backups.index.filter.statuses.completed') }}</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>{{ __('dashboard.backups.index.filter.statuses.failed') }}</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>{{ __('dashboard.backups.index.filter.statuses.processing') }}</option>
                        </select>
                    </div>

                    <!-- فلتر وجهة التخزين -->
                    <div class="col-md-3">
                        <label for="filter_disk" class="form-label">{{ __('dashboard.backups.index.filter.disk') }}</label>
                        <select name="disk" id="filter_disk" class="form-select tbl-filter-autosubmit">
                            <option value="">{{ __('dashboard.backups.index.filter.all_disks') }}</option>
                            <option value="local" {{ request('disk') == 'local' ? 'selected' : '' }}>{{ __('dashboard.backups.index.filter.disks.local') }}</option>
                            <option value="google" {{ request('disk') == 'google' ? 'selected' : '' }}>{{ __('dashboard.backups.index.filter.disks.google') }}</option>
                        </select>
                    </div>

                </x-table-filter>

                <x-data-table
                    id="backups-table"
                    :has-rows="$backups->isNotEmpty()"
                    :empty-title="__('dashboard.backups.index.empty')"
                    :empty-subtitle="__('dashboard.backups.index.empty_subtitle')"
                    :empty-colspan="5" {{-- تم زيادته إلى 5 بسبب إضافة عمود الحالة --}}
                    :showCheckboxes="false"
                >
                    <!-- ── Header ──────────────────────────────────── -->
                    <x-slot:header>
                        <th>{{ __('dashboard.backups.index.headers.name') }}</th>
                        <th>{{ __('dashboard.backups.index.headers.size') }}</th>
                        <th>{{ __('dashboard.backups.index.headers.date') }}</th>
                        <th>{{ __('dashboard.backups.index.headers.status') ?? 'الحالة' }}</th>
                        <th class="w-1">{{ __('dashboard.backups.index.headers.actions') }}</th>
                    </x-slot:header>

                    <!-- ── Empty-state action ──────────────────────── -->
                    <x-slot:emptyAction>
                        <button type="submit" form="create-backup-form" class="btn btn-primary">
                            <x-icon name="database-export" class="icon me-2" />
                            {{ __('dashboard.backups.index.create_now') }}
                        </button>
                    </x-slot:emptyAction>

                    <!-- ── Rows ────────────────────────────────────── -->
                    @foreach($backups as $backup)
                        <tr>
                            <!-- Name -->
                            <td class="text-break">
                                <div class="d-flex align-items-center">
                                    <x-icon name="file-zip" class="icon me-2 text-secondary" />
                                    {{ $backup->filename ?? $backup['name'] ?? 'unknown.zip' }}
                                </div>
                            </td>

                            <!-- Size -->
                            <td>
                                <div class="text-secondary">
                                    {{ number_format(($backup->size ?? $backup['size'] ?? 0) / 1024 / 1024, 2) }} MB
                                </div>
                            </td>

                            <!-- Date -->
                            <td>
                                <div class="text-secondary">
                                    {{ \Carbon\Carbon::parse($backup->created_at ?? $backup['date'])->format('M d, Y h:i A') }}
                                </div>
                            </td>

                             <!-- Status -->
                            <td>
                                @if(isset($backup->status))
                                    {!! $backup->status->badge() !!}
                                @else
                                    <span class="badge bg-secondary-lt text-secondary">{{ __('dashboard.backups.index.status.unknown') }}</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td>
                                <div class="btn-list flex-nowrap">
                                    @can(App\Enums\Permission::DOWNLOAD_BACKUPS->value)
                                        <form action="{{ route('dashboard.backups.download') }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="path" value="{{ $backup->path ?? $backup['path'] }}">
                                            
                                            <button type="submit" class="btn btn-sm btn-icon btn-primary" title="{{ __('dashboard.backups.index.actions.download') }}">
                                                <x-icon name="download" class="icon" />
                                            </button>
                                        </form>
                                    @endcan
                                    @canany([App\Enums\Permission::RESTORE_BACKUPS->value, App\Enums\Permission::DELETE_BACKUPS->value])
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                <x-icon name="dots-vertical" class="icon" />
                                            </button>
                                            <div class="dropdown-menu">
                                                @can(App\Enums\Permission::RESTORE_BACKUPS->value)
                                                    <form method="POST"
                                                        action="{{ route('dashboard.backups.restore') }}"
                                                        class="d-inline restore-backup-form">
                                                        @csrf
                                                        <input type="hidden" name="path" value="{{ $backup->path ?? $backup['path'] }}">
                                                        <button type="submit" class="dropdown-item">
                                                            <x-icon name="refresh" class="icon me-2" />
                                                            {{ __('dashboard.backups.index.actions.restore') }}
                                                        </button>
                                                    </form>
                                                @endcan

                                                <div class="dropdown-divider"></div>

                                                @can(App\Enums\Permission::DELETE_BACKUPS->value)
                                                    <form method="POST"
                                                        action="{{ route('dashboard.backups.destroy') }}"
                                                        class="d-inline delete-backup-form">
                                                        @csrf
                                                        <input type="hidden" name="path" value="{{ $backup->path ?? $backup['path'] }}">
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <x-icon name="trash" class="icon me-2" />
                                                            {{ __('dashboard.backups.index.actions.delete') }}
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </div>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>

                {{-- ✅ 2. استبدال الـ Footer القديم بمكون الـ Pagination الجديد --}}
                <x-pagination :paginator="$backups" />
                
            </div>
        </div>
    </div>
@endsection


@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            {{-- ✅ عرض رسالة الخطأ عبر SweetAlert2 إذا كانت موجودة --}}
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.backups.index.error_title') }}',
                    text: '{{ session('error') }}',
                    confirmButtonText: '{{ __('dashboard.backups.index.ok') }}',
                    confirmButtonColor: '#dc3545'
                });
            @endif

            {{-- ✅ عرض رسالة النجاح عبر SweetAlert2 إذا كانت موجودة --}}
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '{{ __('dashboard.backups.index.success_title') }}',
                    text: '{{ session('success') }}',
                    confirmButtonText: '{{ __('dashboard.backups.index.ok') }}',
                    confirmButtonColor: '#198754'
                });
            @endif

            // Disable create button on submit
            document.getElementById('create-backup-form')?.addEventListener('submit', function () {
                const btn = document.getElementById('createBackupBtn');
                btn.disabled  = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> {{ __('dashboard.backups.index.creating') }}';
            });

            /* ── Restore confirmation with Preview ───────────────────────── */
            document.querySelectorAll('.restore-backup-form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const path = form.querySelector('input[name="path"]').value;
                    const submitBtn = form.querySelector('button[type="submit"]');
                    
                    // إظهار حالة التحميل
                    const originalText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> {{ __('dashboard.backups.index.analyzing') }}';

                    // طلب بيانات المقارنة من السيرفر
                    fetch("{{ route('dashboard.backups.preview_restore') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ path: path })
                    })
                    .then(response => response.json())
                    .then(data => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;

                        if (data.error) {
                            Swal.fire('{{ __('dashboard.backups.index.error_title') }}', data.error, 'error');
                            return;
                        }

                        // عرض نافذة المقارنة التفصيلية
                        Swal.fire({
                            title: '{{ __('dashboard.backups.index.restore_preview.title') }}',
                            html: `
                                <div class="text-start" style="font-size: 14px; line-height: 1.6;">
                                    <p class="text-danger fw-bold">{{ __('dashboard.backups.index.restore_preview.warning') }}</p>
                                    <p class="text-success fw-bold">{{ __('dashboard.backups.index.restore_preview.reassurance') }}</p>
                                    <p class="text-warning fw-bold">{{ __('ملحوظة: عملية الاسترجاع أصبحت الآن فورية (Sync) — الصفحة ستنتظر حتى تنتهي العملية بالكامل، من فضلك لا تغلق المتصفح أو تعيد تحميل الصفحة أثناء ذلك.') }}</p>
                                    
                                    <table class="table table-bordered table-sm mt-3">
                                        <thead class="table-light">
                                            <tr>
                                                <th>{{ __('dashboard.backups.index.restore_preview.headers.statement') }}</th>
                                                <th>{{ __('dashboard.backups.index.restore_preview.headers.current') }}</th>
                                                <th>{{ __('dashboard.backups.index.restore_preview.headers.backup') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>{{ __('dashboard.backups.index.restore_preview.rows.db_size') }}</td>
                                                <td>${data.current.db_size}</td>
                                                <td class="fw-bold text-primary">${data.backup.db_size}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ __('dashboard.backups.index.restore_preview.rows.storage_size') }}</td>
                                                <td>${data.current.storage_size}</td>
                                                <td class="fw-bold text-primary">${data.backup.storage_size}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ __('dashboard.backups.index.restore_preview.rows.file_count') }}</td>
                                                <td>${data.current.file_count}</td>
                                                <td class="fw-bold text-primary">${data.backup.file_count}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <p class="text-muted small mt-2">{{ __('dashboard.backups.index.restore_preview.confirm_question') }}</p>
                                </div>
                            `,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: '{{ __('dashboard.backups.index.confirm_restore') }}',
                            cancelButtonText: '{{ __('dashboard.backups.index.cancel') }}',
                            width: '600px'
                        }).then(result => { 
                            if (result.isConfirmed) {
                                startRestoreProcess(path);
                            }
                        });
                    })
                    .catch(error => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                        Swal.fire('{{ __('dashboard.backups.index.error_title') }}', '{{ __('حدث خطأ أثناء جلب بيانات النسخة الاحتياطية') }}', 'error');
                    });
                });
            });

            /**
             * بدء عملية الاسترجاع — الطلب لسه sync (هيفضل مفتوح لحد ما العملية
             * تخلص بالكامل)، لكن دلوقتي الرد بيوصل كـ Stream: سطر JSON منفصل
             * (NDJSON) فور ما كل خطوة تبدأ/تخلص، فالـ terminal بيتحدث لحظياً
             * بدل ما يستنى الرد الكامل في الآخر.
             */
            function startRestoreProcess(path) {
                Swal.fire({
                    title: 'جاري الاسترجاع... برجاء عدم إغلاق الصفحة',
                    html: '<div id="restore-terminal" class="restore-terminal"><div class="restore-terminal-line running"><span class="restore-spinner"></span> جاري بدء العملية على السيرفر...</div></div>',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    width: '560px',
                    padding: '1.5rem',
                    customClass: { popup: 'restore-terminal-popup' }
                });

                // خريطة key -> {label, status} بنبنيها أول بأول من رسائل الـ stream
                let stepsMap = {};

                fetch("{{ route('dashboard.backups.restore') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ path: path })
                })
                .then(response => {
                    // لو الرد جاي كـ JSON عادي (409/404 من التحقق المبدئي قبل
                    // بدء الـ stream)، نتعامل معاه عادي من غير stream reading.
                    const contentType = response.headers.get('content-type') || '';
                    if (!contentType.includes('application/x-ndjson')) {
                        return response.json().then(body => {
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __('dashboard.backups.index.error_title') }}',
                                text: body.error || 'تعذر بدء عملية الاسترجاع.',
                                confirmButtonText: '{{ __('dashboard.backups.index.ok') }}',
                                confirmButtonColor: '#dc3545'
                            });
                        });
                    }

                    const reader = response.body.getReader();
                    const decoder = new TextDecoder();
                    let buffer = '';

                    function pump() {
                        return reader.read().then(({ done, value }) => {
                            if (done) return;

                            buffer += decoder.decode(value, { stream: true });
                            const lines = buffer.split('\n');
                            buffer = lines.pop(); // آخر سطر ممكن يكون ناقص، سيبه للـ chunk الجاي

                            lines.forEach(line => {
                                if (!line.trim()) return;
                                try {
                                    handleStreamMessage(JSON.parse(line));
                                } catch (e) {
                                    console.error('تعذر تحليل سطر الـ stream:', line, e);
                                }
                            });

                            return pump();
                        });
                    }

                    return pump();
                })
                .catch(() => {
                    Swal.fire('{{ __('dashboard.backups.index.error_title') }}', 'حدث خطأ في الاتصال أثناء تنفيذ عملية الاسترجاع (راجع سجلات النظام).', 'error');
                });

                function handleStreamMessage(msg) {
                    if (msg.type === 'step') {
                        const { key, label, status } = msg.data;
                        stepsMap[key] = { label, status };
                        renderTerminal(stepsMap);
                    } else if (msg.type === 'final') {
                        const body = msg.data;
                        setTimeout(() => {
                            if (body.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{ __('dashboard.backups.index.success_title') }}',
                                    text: body.message,
                                    confirmButtonText: '{{ __('dashboard.backups.index.ok') }}',
                                    confirmButtonColor: '#198754'
                                }).then(() => window.location.reload());
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: '{{ __('dashboard.backups.index.error_title') }}',
                                    text: body.message || 'فشل تنفيذ عملية الاسترجاع',
                                    confirmButtonText: '{{ __('dashboard.backups.index.ok') }}',
                                    confirmButtonColor: '#dc3545'
                                });
                            }
                        }, 300);
                    }
                }
            }

            /** بيرسم كل الخطوات المعروفة لحد اللحظة دي من stepsMap. */
            function renderTerminal(stepsMap) {
                const terminal = document.getElementById('restore-terminal');
                if (!terminal) return;

                const keys = Object.keys(stepsMap);
                if (keys.length === 0) {
                    terminal.innerHTML = '<div class="restore-terminal-line running"><span class="restore-spinner"></span> جاري بدء العملية...</div>';
                    return;
                }

                let html = '';
                keys.forEach(key => {
                    const step = stepsMap[key];
                    let icon = '', cls = '';

                    switch (step.status) {
                        case 'done':
                            icon = '✔';
                            cls = 'done';
                            break;
                        case 'running':
                            icon = '<span class="restore-spinner"></span>';
                            cls = 'running';
                            break;
                        case 'failed':
                            icon = '✘';
                            cls = 'failed';
                            break;
                        default: // pending
                            icon = '•';
                            cls = 'pending';
                    }

                    html += `<div class="restore-terminal-line ${cls}">
                                <span class="restore-icon">${icon}</span>
                                <span class="restore-label">${step.label}</span>
                                ${step.status === 'done' ? '<span class="restore-done-tag">Done</span>' : ''}
                            </div>`;
                });

                terminal.innerHTML = html;
            }

            document.querySelectorAll('.delete-backup-form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    Swal.fire({
                        title: '{{ __('dashboard.backups.index.delete_title') }}',
                        text: '{{ __('dashboard.backups.index.delete_confirm') }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '{{ __('dashboard.backups.index.confirm_delete') }}',
                        cancelButtonText: '{{ __('dashboard.backups.index.cancel') }}',
                    }).then(result => { if (result.isConfirmed) form.submit(); });
                });
            });
        });
    </script>
@endpush

@push('css')
    <style>
    .restore-terminal-popup {
        background: #1e1e1e !important;
    }
    .restore-terminal-popup .swal2-title {
        color: #e6e6e6 !important;
    }
    .restore-terminal {
        background: #0d0d0d;
        border-radius: 8px;
        padding: 16px;
        text-align: left;
        direction: ltr;
        font-family: 'Courier New', Consolas, monospace;
        font-size: 14px;
        max-height: 320px;
        overflow-y: auto;
    }
    .restore-terminal-line {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 0;
        color: #888;
        border-bottom: 1px solid #1f1f1f;
    }
    .restore-terminal-line:last-child {
        border-bottom: none;
    }
    .restore-terminal-line.pending {
        color: #6b6b6b;
    }
    .restore-terminal-line.running {
        color: #f5c518;
    }
    .restore-terminal-line.done {
        color: #4caf50;
    }
    .restore-terminal-line.failed {
        color: #f44336;
    }
    .restore-icon {
        width: 18px;
        display: inline-flex;
        justify-content: center;
        font-weight: bold;
    }
    .restore-label {
        flex: 1;
    }
    .restore-done-tag {
        background: #1b4332;
        color: #4caf50;
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 10px;
        font-weight: bold;
    }
    .restore-spinner {
        display: inline-block;
        width: 12px;
        height: 12px;
        border: 2px solid #f5c518;
        border-top-color: transparent;
        border-radius: 50%;
        animation: restore-spin 0.7s linear infinite;
    }
    @keyframes restore-spin {
        to { transform: rotate(360deg); }
    }
    </style>
@endpush
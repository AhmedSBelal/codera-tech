{{-- resources/views/dashboard/students/partials/_timeline.blade.php --}}
{{-- الاستخدام: @include('dashboard.students.partials._timeline', ['timeline' => $timeline]) --}}

@if ($timeline->isEmpty())
    <div class="text-muted">{{ __('dashboard.students.timeline.empty') }}</div>
@else
    <div class="list-group list-group-flush">
        @foreach ($timeline as $event)
            <div class="list-group-item px-0">
                <div class="row g-3 align-items-start">
                    <div class="col-auto">
                        <span class="avatar avatar-sm bg-{{ $event['color'] }}-lt text-{{ $event['color'] }}">
                            <x-icon name="{{ $event['icon'] }}" class="icon" />
                        </span>
                    </div>
                    <div class="col">
                        <div class="d-flex justify-content-between gap-3">
                            <div class="fw-bold">
                                @if ($event['url'])
                                    <a href="{{ $event['url'] }}" class="text-reset">{{ $event['title'] }}</a>
                                @else
                                    {{ $event['title'] }}
                                @endif
                            </div>
                            <time class="text-muted small text-nowrap" dir="ltr"
                                datetime="{{ $event['at']?->toIso8601String() }}">
                                {{ $event['at']?->format('Y-m-d H:i') ?? '-' }}
                            </time>
                        </div>
                        @if ($event['description'])
                            <div class="text-muted small mt-1">{{ $event['description'] }}</div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
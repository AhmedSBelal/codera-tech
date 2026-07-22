{{-- resources/views/dashboard/expenses/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.expenses.index.edit_expense'))
@section('page-pretitle', $expense->description)

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.expenses.show', $expense) }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.expenses.index.back') }}
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.expenses.index.edit_expense') }}</h3>
            </div>
            <form action="{{ route('dashboard.expenses.update', $expense) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.expenses.index.description') }} <span class="text-danger">*</span></label>
                        <input type="text" name="description" class="form-control @error('description') is-invalid @enderror" 
                               value="{{ old('description', $expense->description) }}" required autofocus>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.expenses.index.amount') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" 
                                       value="{{ old('amount', $expense->amount) }}" step="0.01" min="0.01" required>
                                <span class="input-group-text">EGP</span>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.expenses.index.date') }} <span class="text-danger">*</span></label>
                            <input type="date" name="expense_date" class="form-control @error('expense_date') is-invalid @enderror" 
                                   value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" required>
                            @error('expense_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.expenses.index.category') }} <span class="text-danger">*</span></label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ old('category', $expense->category) === $category ? 'selected' : '' }}>
                                    {{ __('dashboard.expenses.index.category_' . $category) }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.expenses.index.branch') }}</label>
                        <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                            <option value="">{{ __('dashboard.expenses.index.none') }}</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ old('branch_id', $expense->branch_id) == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('branch_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.expenses.index.course') }}</label>
                        <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                            <option value="">{{ __('dashboard.expenses.index.none') }}</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id', $expense->course_id) == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.expenses.index.group') }}</label>
                        <select name="group_id" class="form-select @error('group_id') is-invalid @enderror">
                            <option value="">{{ __('dashboard.expenses.index.none') }}</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}" {{ old('group_id', $expense->group_id) == $group->id ? 'selected' : '' }}>
                                    {{ $group->code }} - {{ $group->course->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('group_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.expenses.index.campaign') }}</label>
                        <select name="campaign_id" class="form-select @error('campaign_id') is-invalid @enderror">
                            <option value="">{{ __('dashboard.expenses.index.none') }}</option>
                            @foreach($campaigns as $campaign)
                                <option value="{{ $campaign->id }}" {{ old('campaign_id', $expense->campaign_id) == $campaign->id ? 'selected' : '' }}>
                                    {{ $campaign->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('campaign_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-check form-switch">
                            <input type="hidden" name="is_recurring" value="0">
                            <input type="checkbox" name="is_recurring" value="1" class="form-check-input" 
                                   {{ old('is_recurring', $expense->is_recurring) ? 'checked' : '' }}>
                            <span class="form-check-label">{{ __('dashboard.expenses.index.is_recurring') }}</span>
                        </label>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-check me-2"></i>{{ __('dashboard.expenses.index.update') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
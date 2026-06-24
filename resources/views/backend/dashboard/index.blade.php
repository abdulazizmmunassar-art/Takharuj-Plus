@extends('backend.layouts.app')
@section('title', 'لوحة التحكم')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-dashboard.css') }}">
@endpush

@section('content')

<div class="pm-dashboard">

    <div class="pm-hero">
        <div>
            <h1 class="pm-hero-title">لوحة التحكم</h1>
            <p class="pm-hero-text">
                مرحباً بك في نظام إدارة مشاريع التخرج 
            </p>
        </div>
    </div>

    <div class="pm-stats">
        <div class="pm-card">
            <div class="pm-card-icon"><i class="bx bx-user"></i></div>
            <div class="pm-card-label">عدد الطلاب</div>
            <div class="pm-card-value" id="studentsCount">{{ $studentsCount }}</div>
            <div class="pm-card-note">إجمالي الطلاب المسجلين</div>
        </div>

        <div class="pm-card">
            <div class="pm-card-icon"><i class="bx bx-briefcase-alt"></i></div>
            <div class="pm-card-label">عدد المشرفين</div>
            <div class="pm-card-value" id="supervisorsCount">{{ $supervisorsCount }}</div>
            <div class="pm-card-note">إجمالي المشرفين الأكاديميين</div>
        </div>

        <div class="pm-card">
            <div class="pm-card-icon"><i class="bx bx-folder-open"></i></div>
            <div class="pm-card-label">عدد المشاريع</div>
            <div class="pm-card-value" id="projectsCount">{{ $projectsCount }}</div>
            <div class="pm-card-note">إجمالي مشاريع التخرج</div>
        </div>

        <div class="pm-card">
            <div class="pm-card-icon"><i class="bx bx-check-circle"></i></div>
            <div class="pm-card-label">نسبة الإنجاز</div>
            <div class="pm-card-value">
                {{ $projectsCount > 0 ? round(($completedProjectsCount / $projectsCount) * 100) : 0 }}%
            </div>
            <div class="pm-card-note">نسبة المشاريع المكتملة</div>
        </div>
    </div>

 <div class="pm-row">
    <div class="pm-panel">
        <div class="pm-panel-head">
            <h3 class="pm-panel-title">حالة المشاريع</h3>
        </div>
        <div class="pm-panel-body pm-chart-box">
            <canvas id="projectsChart"
                data-working="{{ $workingProjectsCount }}"
                data-completed="{{ $completedProjectsCount }}">
            </canvas>
        </div>
    </div>

    <div class="pm-panel">
        <div class="pm-panel-head">
            <h3 class="pm-panel-title">حالة المقترحات</h3>
        </div>
        <div class="pm-panel-body pm-chart-box">
            <canvas id="proposalsChart"
                data-pending="{{ $proposalPendingCount }}"
                data-accepted="{{ $acceptedProposalsCount }}"
                data-rejected="{{ $rejectedProposalsCount }}"
                data-edit="{{ $editProposalsCount }}">
            </canvas>
        </div>
    </div>
</div>
</div>

@endsection
@push('scripts')
<script src="{{ url('assets/js/chart.umd.min.js') }}"></script>
<script src="{{ url('assets/js/dashboard-charts.js') }}"></script>
@endpush
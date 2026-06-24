@extends('backend.layouts.app')
@section('title', 'التقارير والتحليلات')

@push('styles')
<link rel="stylesheet" href="{{ asset('backend-assets/css/reports-dashboard.css') }}">
@endpush

@section('content')
<div class="reports-page">

    <div class="reports-hero">
        <div class="reports-hero-wrap">
            <div>
                <h1 class="reports-title">التقارير والتحليلات</h1>
                <div class="reports-subtitle">مرحباً بك في نظام إدارة تخرج بلس</div>
            </div>

            <div class="reports-actions">
                <button class="reports-btn" onclick="window.print()">🖨️ طباعة</button>
                <a href="#" class="reports-btn">📄 PDF</a>
                <a href="#" class="reports-btn">📊 Excel</a>
            </div>
        </div>
    </div>

    <div class="reports-shortcuts">
        <a href="{{ route('reports.colleges') }}" class="shortcut-card"><div class="shortcut-icon">🏫</div><div class="shortcut-title">تقرير الكليات</div><div class="shortcut-subtitle"></div></a>
        <a href="{{ route('reports.departments') }}" class="shortcut-card"><div class="shortcut-icon">🏢</div><div class="shortcut-title">تقرير الأقسام</div><div class="shortcut-subtitle"></div></a>
        <a href="{{ route('reports.students') }}" class="shortcut-card"><div class="shortcut-icon">👨‍🎓</div><div class="shortcut-title">تقرير الطلاب</div><div class="shortcut-subtitle"></div></a>
        <a href="{{ route('reports.supervisors') }}" class="shortcut-card"><div class="shortcut-icon">👨‍🏫</div><div class="shortcut-title">تقرير المشرفين</div><div class="shortcut-subtitle"></div></a>
        <a href="{{ route('reports.projects') }}" class="shortcut-card"><div class="shortcut-icon">📁</div><div class="shortcut-title">تقرير المشاريع</div><div class="shortcut-subtitle"></div></a>
        <a href="{{ route('reports.proposals') }}" class="shortcut-card"><div class="shortcut-icon">📝</div><div class="shortcut-title">تقرير المقترحات</div><div class="shortcut-subtitle"></div></a>
        <a href="{{ route('reports.teams') }}" class="shortcut-card"><div class="shortcut-icon">👥</div><div class="shortcut-title">تقرير الفرق</div><div class="shortcut-subtitle"></div></a>
        <a href="{{ route('reports.join_requests') }}" class="shortcut-card"><div class="shortcut-icon">📨</div><div class="shortcut-title">طلبات الانضمام</div><div class="shortcut-subtitle"></div></a>
        <a href="{{ route('reports.previous_projects') }}" class="shortcut-card"><div class="shortcut-icon">📚</div><div class="shortcut-title">المشاريع السابقة</div><div class="shortcut-subtitle"></div></a>
        <a href="{{ route('reports.project_followup') }}" class="shortcut-card"><div class="shortcut-icon">📌</div><div class="shortcut-title">متابعة المشاريع</div><div class="shortcut-subtitle"></div></a>
    </div>

    <div class="reports-stats">
        <div class="stat-card"><div class="stat-label">عدد الكليات</div><div class="stat-value">{{ $collegesCount }}</div></div>
        <div class="stat-card"><div class="stat-label">عدد الأقسام</div><div class="stat-value">{{ $departmentsCount }}</div></div>
        <div class="stat-card"><div class="stat-label">عدد الطلاب</div><div class="stat-value">{{ $studentsCount }}</div></div>
        <div class="stat-card"><div class="stat-label">عدد المشرفين</div><div class="stat-value">{{ $supervisorsCount }}</div></div>
        <div class="stat-card"><div class="stat-label">عدد المشاريع</div><div class="stat-value">{{ $projectsCount }}</div></div>
        <div class="stat-card"><div class="stat-label">عدد المقترحات</div><div class="stat-value">{{ $proposalsCount }}</div></div>
    </div>

    <div class="reports-charts">
        <div class="chart-card">
            <div class="chart-card-head">
                <h3 class="chart-card-title">حالة مقترحات المشاريع</h3>
                <div class="chart-card-subtitle">توضيح حالات المقترحات الحالية بالأرقام</div>
            </div>
            <div class="chart-card-body">
                <div class="proposal-grid">
                    <div class="proposal-box proposal-pending">
                        <div class="label">جديد</div>
                        <div class="value">{{ $proposalStats['pending'] ?? 0 }}</div>
                    </div>
                    <div class="proposal-box proposal-accepted">
                        <div class="label">مقبول</div>
                        <div class="value">{{ $proposalStats['accepted'] ?? 0 }}</div>
                    </div>
                    <div class="proposal-box proposal-rejected">
                        <div class="label">مرفوض</div>
                        <div class="value">{{ $proposalStats['rejected'] ?? 0 }}</div>
                    </div>
                    <div class="proposal-box proposal-edit">
                        <div class="label">تعديل</div>
                        <div class="value">{{ $proposalStats['edit'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-card-head">
                <h3 class="chart-card-title">توزيع المشاريع حسب الكليات</h3>
                <div class="chart-card-subtitle">عدد المشاريع الحالية في كل كلية</div>
            </div>
            <div class="chart-card-body">
                <div class="college-list">
                    @forelse($projectsByCollege as $college => $total)
                        @php
                            $max = max((int)($maxCollegeProjects ?? 0), 1);
                            $width = ($total / $max) * 100;
                        @endphp
                        <div class="college-item">
                            <div class="college-name">{{ $college }}</div>
                            <div class="college-bar-wrap">
                                <div class="college-bar" style="width: {{ $width }}%;"></div>
                            </div>
                            <div class="college-value">{{ $total }}</div>
                        </div>
                    @empty
                        <div class="college-item">
                            <div class="college-name">لا توجد بيانات</div>
                            <div class="college-bar-wrap">
                                <div class="college-bar" style="width: 0%;"></div>
                            </div>
                            <div class="college-value">0</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
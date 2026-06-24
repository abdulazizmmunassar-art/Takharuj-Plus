@extends('backend.layouts.app')

@section('title', 'لوحة تحكم رئيس القسم')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/head-dashboard.css') }}">
@endpush

@section('content')

<div class="head-dashboard">

    <div class="head-dashboard__hero">
        <div>
            <span class="head-dashboard__badge">بوابة رئيس القسم</span>
            <h1 class="head-dashboard__title">لوحة تحكم رئيس القسم</h1>
            <p class="head-dashboard__subtitle">
                متابعة شاملة للطلاب والفرق والمشاريع داخل القسم بشكل سريع ومنظم.
            </p>
        </div>

        <div class="head-dashboard__hero-icon">
            <i class="bx bx-buildings"></i>
        </div>
    </div>

    <div class="head-dashboard__stats">

        <div class="head-card head-card--primary">
            <div class="head-card__icon">
                <i class="bx bx-building-house"></i>
            </div>
            <div class="head-card__content">
                <div class="head-card__label">الكلية</div>
                <div class="head-card__value head-card__value--small">
                    {{ $headCollegeName ?? '--' }}
                </div>
            </div>
        </div>

        <div class="head-card head-card--info">
            <div class="head-card__icon">
                <i class="bx bx-category"></i>
            </div>
            <div class="head-card__content">
                <div class="head-card__label">القسم</div>
                <div class="head-card__value head-card__value--small">
                    {{ $headDepartmentName ?? '--' }}
                </div>
            </div>
        </div>

        <div class="head-card head-card--success">
            <div class="head-card__icon">
                <i class="bx bx-user"></i>
            </div>
            <div class="head-card__content">
                <div class="head-card__label">عدد الطلاب</div>
                <div class="head-card__value">
                    {{ $headStudentsCount ?? 0 }}
                </div>
                <div class="head-card__note">طلاب القسم</div>
            </div>
        </div>

        <div class="head-card head-card--warning">
            <div class="head-card__icon">
                <i class="bx bx-group"></i>
            </div>
            <div class="head-card__content">
                <div class="head-card__label">عدد الفرق</div>
                <div class="head-card__value">
                    {{ $headTeamsCount ?? 0 }}
                </div>
                <div class="head-card__note">فرق مشاريع التخرج</div>
            </div>
        </div>

        <div class="head-card head-card--purple">
            <div class="head-card__icon">
                <i class="bx bx-folder-open"></i>
            </div>
            <div class="head-card__content">
                <div class="head-card__label">عدد المشاريع</div>
                <div class="head-card__value">
                    {{ $headProjectsCount ?? 0 }}
                </div>
                <div class="head-card__note">مشاريع القسم</div>
            </div>
        </div>

    </div>

    <div class="head-dashboard__grid">

        <div class="head-panel">
            <div class="head-panel__head">
                <h3 class="head-panel__title">أحدث المشاريع في القسم</h3>
            </div>

            <div class="head-panel__body">
                @if(isset($latestHeadProjects) && $latestHeadProjects->count())
                    <div class="head-projects">
                        @foreach($latestHeadProjects as $project)
                            <div class="head-project-card">
                                <div class="head-project-card__top">
                                    <div class="head-project-card__icon">
                                        <i class="bx bx-folder"></i>
                                    </div>

                                    <div class="head-project-card__status">
                                        @if(is_null($project->status))
                                            <span class="head-badge head-badge--secondary">قيد المراجعة</span>
                                        @elseif((int)$project->status === 0)
                                            <span class="head-badge head-badge--warning">قيد العمل</span>
                                        @elseif((int)$project->status === 1)
                                            <span class="head-badge head-badge--success">تم إنجاز المشروع</span>
                                        @else
                                            <span class="head-badge head-badge--secondary">قيد المراجعة</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="head-project-card__title">
                                    {{ $project->title ?? '--' }}
                                </div>

                                <div class="head-project-card__meta">
                                    <span>
                                        <i class="bx bx-user"></i>
                                        قائد الفريق:
                                        {{ optional($project->team_leader)->name ?? '--' }}
                                    </span>

                                    <span>
                                        <i class="bx bx-calendar"></i>
                                        {{ $project->created_at ? $project->created_at->format('Y-m-d') : '--' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="head-empty">
                        لا توجد مشاريع لعرضها حالياً
                    </div>
                @endif
            </div>
        </div>

        <div class="head-panel">
            <div class="head-panel__head">
                <h3 class="head-panel__title">الوصول السريع</h3>
            </div>

            <div class="head-panel__body">
                <div class="head-links">

                    @if(Route::has('students.index'))
                        <a href="{{ route('students.index') }}" class="head-link">
                            <span class="head-link__icon"><i class="bx bx-user"></i></span>
                            <div>
                                <div class="head-link__title">الطلاب</div>
                                <div class="head-link__desc">عرض طلاب القسم</div>
                            </div>
                        </a>
                    @endif

                    @if(Route::has('team.management'))
                        <a href="{{ route('team.management') }}" class="head-link">
                            <span class="head-link__icon"><i class="bx bx-group"></i></span>
                            <div>
                                <div class="head-link__title">إدارة الفرق</div>
                                <div class="head-link__desc">متابعة فرق مشاريع التخرج</div>
                            </div>
                        </a>
                    @endif

                    @if(Route::has('project_proposal.index'))
                        <a href="{{ route('project_proposal.index') }}" class="head-link">
                            <span class="head-link__icon"><i class="bx bx-file"></i></span>
                            <div>
                                <div class="head-link__title">المقترحات</div>
                                <div class="head-link__desc">مراجعة مقترحات المشاريع</div>
                            </div>
                        </a>
                    @endif

                    @if(Route::has('projects.index'))
                        <a href="{{ route('projects.index') }}" class="head-link">
                            <span class="head-link__icon"><i class="bx bx-folder-open"></i></span>
                            <div>
                                <div class="head-link__title">المشاريع</div>
                                <div class="head-link__desc">متابعة مشاريع القسم</div>
                            </div>
                        </a>
                    @endif

                    @if(Route::has('project_discussion.index'))
                        <a href="{{ route('project_discussion.index') }}" class="head-link">
                            <span class="head-link__icon"><i class="bx bx-message-rounded-dots"></i></span>
                            <div>
                                <div class="head-link__title">مناقشة المشاريع</div>
                                <div class="head-link__desc">متابعة الملفات والملاحظات</div>
                            </div>
                        </a>
                    @endif

                </div>
            </div>
        </div>

    </div>

</div>

@endsection
@extends('backend.layouts.app')

@section('title', 'لوحة تحكم المشرف')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/supervisor-dashboard.css') }}">@endpush

@section('content')
<div class="supervisor-dashboard">

    <div class="supervisor-dashboard__hero">
        <div class="supervisor-dashboard__hero-content">
            <div>
                <span class="supervisor-dashboard__welcome-badge">بوابة المشرف</span>
                <h1 class="supervisor-dashboard__title">مرحباً، {{ $supervisor->name ?? auth()->user()->name ?? 'المشرف' }}</h1>
                <p class="supervisor-dashboard__subtitle">
                    يمكنك من هنا متابعة المشاريع والطلاب المرتبطين بك والوصول السريع إلى أهم المهام.
                </p>
            </div>

            <div class="supervisor-dashboard__hero-icon">
                <i class="bx bx-briefcase-alt-2"></i>
            </div>
        </div>
    </div>

    @if(($supervisorProjectsCount ?? 0) == 0)
        <div class="supervisor-alert supervisor-alert-warning">
            ⚠️ لا توجد مشاريع مرتبطة بك حتى الآن
        </div>
    @endif

    @if(($pendingProjectsCount ?? 0) > 0)
        <div class="supervisor-alert supervisor-alert-danger">
            ⚠️ لديك {{ $pendingProjectsCount }} مشروع بحاجة إلى متابعة
        </div>
    @endif

    <div class="supervisor-dashboard__stats">
        <div class="supervisor-card supervisor-card--primary">
            <div class="supervisor-card__icon">
                <i class="bx bx-folder"></i>
            </div>
            <div class="supervisor-card__content">
                <div class="supervisor-card__label">عدد المشاريع</div>
                <div class="supervisor-card__value">{{ $supervisorProjectsCount ?? 0 }}</div>
                <div class="supervisor-card__note">المشاريع المرتبطة بك</div>
            </div>
        </div>

        <div class="supervisor-card supervisor-card--success">
            <div class="supervisor-card__icon">
                <i class="bx bx-group"></i>
            </div>
            <div class="supervisor-card__content">
                <div class="supervisor-card__label">عدد الطلاب</div>
                <div class="supervisor-card__value">{{ $supervisorStudentsCount ?? 0 }}</div>
                <div class="supervisor-card__note">الطلاب التابعون لمشاريعك</div>
            </div>
        </div>

        <div class="supervisor-card supervisor-card--warning">
            <div class="supervisor-card__icon">
                <i class="bx bx-time-five"></i>
            </div>
            <div class="supervisor-card__content">
                <div class="supervisor-card__label">مشاريع قيد المتابعة</div>
                <div class="supervisor-card__value">{{ $pendingProjectsCount ?? 0 }}</div>
                <div class="supervisor-card__note">تحتاج مراجعة أو متابعة</div>
            </div>
        </div>

        <div class="supervisor-card supervisor-card--info">
            <div class="supervisor-card__icon">
                <i class="bx bx-check-shield"></i>
            </div>
            <div class="supervisor-card__content">
                <div class="supervisor-card__label">حالة الحساب</div>
                <div class="supervisor-card__value">نشط</div>
                <div class="supervisor-card__note">يمكنك استخدام الخدمات المصرح بها</div>
            </div>
        </div>
    </div>

    <div class="supervisor-dashboard__grid">
        <div class="supervisor-panel">
            <div class="supervisor-panel__head">
                <h3 class="supervisor-panel__title">المعلومات الشخصية</h3>
            </div>
            <div class="supervisor-panel__body">
                <div class="supervisor-info-list">
                    <div class="supervisor-info-list__item">
                        <span class="supervisor-info-list__label">الاسم الكامل</span>
                        <span class="supervisor-info-list__value">{{ $supervisor->name ?? auth()->user()->name ?? '--' }}</span>
                    </div>

                    <div class="supervisor-info-list__item">
                        <span class="supervisor-info-list__label">البريد الإلكتروني</span>
                        <span class="supervisor-info-list__value">{{ auth()->user()->email ?? '--' }}</span>
                    </div>

                    <div class="supervisor-info-list__item">
                        <span class="supervisor-info-list__label">نوع الحساب</span>
                        <span class="supervisor-info-list__value">مشرف</span>
                    </div>

                    <div class="supervisor-info-list__item">
                        <span class="supervisor-info-list__label">آخر دخول</span>
                        <span class="supervisor-info-list__value">{{ now()->format('Y-m-d h:i A') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="supervisor-panel">
            <div class="supervisor-panel__head">
                <h3 class="supervisor-panel__title">الوصول السريع</h3>
            </div>
            <div class="supervisor-panel__body">
                <div class="supervisor-quick-links">

                    @if(Route::has('projects.index'))
                    <a href="{{ route('projects.index') }}" class="supervisor-quick-link">
                        <span class="supervisor-quick-link__icon"><i class="bx bx-folder"></i></span>
                        <div class="supervisor-quick-link__content">
                            <div class="supervisor-quick-link__title">المشاريع</div>
                            <div class="supervisor-quick-link__desc">عرض المشاريع المرتبطة بك</div>
                        </div>
                    </a>
                    @endif

                    @if(Route::has('students.index'))
                    <a href="{{ route('students.index') }}" class="supervisor-quick-link">
                        <span class="supervisor-quick-link__icon"><i class="bx bx-group"></i></span>
                        <div class="supervisor-quick-link__content">
                            <div class="supervisor-quick-link__title">الطلاب</div>
                            <div class="supervisor-quick-link__desc">متابعة الطلاب المرتبطين بك</div>
                        </div>
                    </a>
                    @endif

                    @if(Route::has('projects.discussion'))
                    <a href="{{ route('projects.discussion') }}" class="supervisor-quick-link">
                        <span class="supervisor-quick-link__icon"><i class="bx bx-message-rounded-dots"></i></span>
                        <div class="supervisor-quick-link__content">
                            <div class="supervisor-quick-link__title">مناقشة المشاريع</div>
                            <div class="supervisor-quick-link__desc">متابعة المناقشات الخاصة بالمشاريع</div>
                        </div>
                    </a>
                    @endif

                    @if(Route::has('project.chat.page'))
                    <a href="{{ route('project.chat.page') }}" class="supervisor-quick-link">
                        <span class="supervisor-quick-link__icon"><i class="bx bx-chat"></i></span>
                        <div class="supervisor-quick-link__content">
                            <div class="supervisor-quick-link__title">شات المشروع</div>
                            <div class="supervisor-quick-link__desc">التواصل مع الفرق والطلاب</div>
                        </div>
                    </a>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <div class="supervisor-dashboard__grid supervisor-dashboard__grid--bottom">
        <div class="supervisor-panel">
            <div class="supervisor-panel__head">
                <h3 class="supervisor-panel__title">آخر المشاريع</h3>
            </div>
            <div class="supervisor-panel__body">
                @if(isset($latestSupervisorProjects) && $latestSupervisorProjects->count())
                    <div class="supervisor-project-list">
                        @foreach($latestSupervisorProjects as $project)
                            <div class="supervisor-project-item">
                                <div class="supervisor-project-item__icon">
                                    <i class="bx bx-folder-open"></i>
                                </div>
                                <div class="supervisor-project-item__content">
                                    <div class="supervisor-project-item__title">{{ $project->title ?? '--' }}</div>
                                    <div class="supervisor-project-item__meta">
                                        الحالة:
                                        @if(is_null($project->status))
                                            <span class="badge badge-secondary">قيد المراجعة</span>
                                        @elseif((int)$project->status === 0)
                                            <span class="badge badge-warning">قيد العمل</span>
                                        @elseif((int)$project->status === 1)
                                            <span class="badge badge-success">تم إنجاز المشروع</span>
                                        @else
                                            <span class="badge badge-secondary">قيد المراجعة</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="supervisor-empty-state">لا توجد مشاريع لعرضها حالياً</div>
                @endif
            </div>
        </div>

        <div class="supervisor-panel">
            <div class="supervisor-panel__head">
                <h3 class="supervisor-panel__title">ملاحظات مهمة</h3>
            </div>
            <div class="supervisor-panel__body">
                <div class="supervisor-notes">
                    <div class="supervisor-note supervisor-note--info">
                        <i class="bx bx-info-circle"></i>
                        <span>تعرض هذه الصفحة ملخصًا سريعًا للمشاريع والطلاب المرتبطين بك.</span>
                    </div>

                    <div class="supervisor-note supervisor-note--warning">
                        <i class="bx bx-error-circle"></i>
                        <span>ظهور الروابط والخدمات يعتمد على الصلاحيات الممنوحة لك من قبل الأدمن.</span>
                    </div>

                    <div class="supervisor-note supervisor-note--success">
                        <i class="bx bx-check-circle"></i>
                        <span>يمكن تطوير هذه اللوحة لاحقًا لعرض التنبيهات والمهام والتقييمات.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
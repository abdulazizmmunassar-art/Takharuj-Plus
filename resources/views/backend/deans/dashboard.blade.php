@extends('backend.layouts.app')

@section('title', 'لوحة تحكم العميد')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/dean-dashboard.css') }}">
@endpush

@section('content')
<div class="dean-dashboard">

    <div class="dean-dashboard__hero">
        <div class="dean-dashboard__hero-content">
            <div>
                <span class="dean-dashboard__welcome-badge">بوابة العميد</span>
                <h1 class="dean-dashboard__title">مرحباً، {{ $dean->name ?? auth()->user()->name ?? 'العميد' }}</h1>
                <p class="dean-dashboard__subtitle">
                    من هنا يمكنك متابعة الكلية التابعة لك، الأقسام، الطلاب، والمشاريع المرتبطة بها.
                </p>
            </div>

            <div class="dean-dashboard__hero-icon">
                <i class="bx bx-building-house"></i>
            </div>
        </div>
    </div>

    @if(($deanProjectsCount ?? 0) == 0)
        <div class="dean-alert dean-alert-warning">
            ⚠️ لا توجد مشاريع مرتبطة بالكلية حتى الآن
        </div>
    @endif

    <div class="dean-dashboard__stats">
        <div class="dean-card dean-card--primary">
            <div class="dean-card__icon">
                <i class="bx bx-buildings"></i>
            </div>
            <div class="dean-card__content">
                <div class="dean-card__label">الكلية</div>
                <div class="dean-card__value">{{ $deanCollegeName ?? '--' }}</div>
                <div class="dean-card__note">الكلية المرتبطة بحسابك</div>
            </div>
        </div>

        <div class="dean-card dean-card--success">
            <div class="dean-card__icon">
                <i class="bx bx-network-chart"></i>
            </div>
            <div class="dean-card__content">
                <div class="dean-card__label">عدد الأقسام</div>
                <div class="dean-card__value">{{ $deanDepartmentsCount ?? 0 }}</div>
                <div class="dean-card__note">الأقسام التابعة للكلية</div>
            </div>
        </div>

        <div class="dean-card dean-card--warning">
            <div class="dean-card__icon">
                <i class="bx bx-group"></i>
            </div>
            <div class="dean-card__content">
                <div class="dean-card__label">عدد الطلاب</div>
                <div class="dean-card__value">{{ $deanStudentsCount ?? 0 }}</div>
                <div class="dean-card__note">الطلاب ضمن الكلية</div>
            </div>
        </div>

        <div class="dean-card dean-card--info">
            <div class="dean-card__icon">
                <i class="bx bx-folder"></i>
            </div>
            <div class="dean-card__content">
                <div class="dean-card__label">عدد المشاريع</div>
                <div class="dean-card__value">{{ $deanProjectsCount ?? 0 }}</div>
                <div class="dean-card__note">المشاريع المرتبطة بالكلية</div>
            </div>
        </div>
    </div>

    <div class="dean-dashboard__grid">
        <div class="dean-panel">
            <div class="dean-panel__head">
                <h3 class="dean-panel__title">المعلومات الشخصية</h3>
            </div>
            <div class="dean-panel__body">
                <div class="dean-info-list">
                    <div class="dean-info-list__item">
                        <span class="dean-info-list__label">الاسم الكامل</span>
                        <span class="dean-info-list__value">{{ $dean->name ?? auth()->user()->name ?? '--' }}</span>
                    </div>

                    <div class="dean-info-list__item">
                        <span class="dean-info-list__label">البريد الإلكتروني</span>
                        <span class="dean-info-list__value">{{ auth()->user()->email ?? '--' }}</span>
                    </div>

                    <div class="dean-info-list__item">
                        <span class="dean-info-list__label">الكلية</span>
                        <span class="dean-info-list__value">{{ $deanCollegeName ?? '--' }}</span>
                    </div>

                    <div class="dean-info-list__item">
                        <span class="dean-info-list__label">آخر دخول</span>
                        <span class="dean-info-list__value">{{ now()->format('Y-m-d h:i A') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="dean-panel">
            <div class="dean-panel__head">
                <h3 class="dean-panel__title">الوصول السريع</h3>
            </div>
            <div class="dean-panel__body">
                <div class="dean-quick-links">

                    @if(Route::has('department_management.index'))
                    <a href="{{ route('department_management.index') }}" class="dean-quick-link">
                        <span class="dean-quick-link__icon"><i class="bx bx-sitemap"></i></span>
                        <div class="dean-quick-link__content">
                            <div class="dean-quick-link__title">الأقسام</div>
                            <div class="dean-quick-link__desc">متابعة الأقسام التابعة للكلية</div>
                        </div>
                    </a>
                    @endif
                @if(Route::has('project_proposal.index'))
                <a href="{{ route('project_proposal.index') }}" class="dean-quick-link">
                        <span class="dean-quick-link__icon"><i class="bx bx-buildings"></i></span>
                        <div class="dean-quick-link__content">
                            <div class="dean-quick-link__title">مقترحات التخرج</div>
                            <div class="dean-quick-link__desc">عرض بيانات المقترحات</div>
                        </div>
                    </a>
                    @endif

                    @if(Route::has('projects.index'))
                    <a href="{{ route('projects.index') }}" class="dean-quick-link">
                        <span class="dean-quick-link__icon"><i class="bx bx-folder"></i></span>
                        <div class="dean-quick-link__content">
                            <div class="dean-quick-link__title">المشاريع</div>
                            <div class="dean-quick-link__desc">عرض المشاريع المرتبطة بالكلية</div>
                        </div>
                    </a>
                    @endif

                    @if(Route::has('reports.index'))
                    <a href="{{ route('reports.index') }}" class="dean-quick-link">
                        <span class="dean-quick-link__icon"><i class="bx bx-line-chart"></i></span>
                        <div class="dean-quick-link__content">
                            <div class="dean-quick-link__title">التقارير</div>
                            <div class="dean-quick-link__desc">الوصول إلى التقارير المتاحة</div>
                        </div>
                    </a>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <div class="dean-dashboard__grid dean-dashboard__grid--bottom">
        <div class="dean-panel">
            <div class="dean-panel__head">
                <h3 class="dean-panel__title">آخر المشاريع</h3>
            </div>
            <div class="dean-panel__body">
                @if(isset($latestDeanProjects) && $latestDeanProjects->count())
                    <div class="dean-project-list">
                        @foreach($latestDeanProjects as $project)
                            <div class="dean-project-item">
                                <div class="dean-project-item__icon">
                                    <i class="bx bx-folder-open"></i>
                                </div>
                                <div class="dean-project-item__content">
                                    <div class="dean-project-item__title">{{ $project->title ?? '--' }}</div>
                                    <div class="dean-project-item__meta">
                                        الحالة:
                                        {{ isset($project->status) ? ($project->status ? 'نشط' : 'غير نشط') : '--' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="dean-empty-state">لا توجد مشاريع لعرضها حالياً</div>
                @endif
            </div>
        </div>

     /*   <div class="dean-panel">
            <div class="dean-panel__head">
                <h3 class="dean-panel__title">ملاحظات مهمة</h3>
            </div>
            <div class="dean-panel__body">
                <div class="dean-notes">
                    <div class="dean-note dean-note--info">
                        <i class="bx bx-info-circle"></i>
                        <span>تعرض هذه الصفحة ملخصًا سريعًا لبيانات الكلية والأقسام والطلاب والمشاريع.</span>
                    </div>

                    <div class="dean-note dean-note--warning">
                        <i class="bx bx-error-circle"></i>
                        <span>ظهور الروابط والخدمات يعتمد على الصلاحيات الممنوحة لك من قبل الأدمن.</span>
                    </div>

                    <div class="dean-note dean-note--success">
                        <i class="bx bx-check-circle"></i>
                        <span>يمكن تطوير هذه اللوحة لاحقًا لإضافة رسوم بيانية وتقارير مباشرة.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>*/
@endsection
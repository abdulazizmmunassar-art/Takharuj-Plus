@extends('backend.layouts.app')

@section('title', 'لوحة تحكم الطالب')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/student-dashboard.css') }}">
@endpush

@section('content')
<div class="student-dashboard">

    <div class="student-dashboard__hero">
        <div class="student-dashboard__hero-content">
            <div>
                <span class="student-dashboard__welcome-badge">بوابة الطالب</span>
                <h1 class="student-dashboard__title">
                    مرحباً، {{ $student->name ?? auth()->user()->name ?? 'الطالب' }}
                </h1>
                <p class="student-dashboard__subtitle">
                    يمكنك من هنا متابعة بياناتك الأكاديمية ومشروع التخرج والفريق والمشرف بشكل مباشر.
                </p>
            </div>

            <div class="student-dashboard__hero-icon">
                <i class="bx bx-user-circle"></i>
            </div>
        </div>
    </div>
    @if($projectTitle == '--')
    <div class="student-alert student-alert-warning">
        ⚠️ لم يتم ربطك بأي مشروع حتى الآن
    </div>
@endif

@if($proposalStatus == 'مرفوض')
    <div class="student-alert student-alert-danger">
        ❌ تم رفض المقترح - يرجى التعديل وإعادة الإرسال
    </div>
@endif

@if($proposalStatus == 'تعديل')
    <div class="student-alert student-alert-warning">
        ✏️ المقترح يحتاج تعديل
    </div>
@endif

    <div class="student-dashboard__stats">
        <div class="student-card student-card--primary">
            <div class="student-card__icon">
                <i class="bx bx-user"></i>
            </div>
            <div class="student-card__content">
                <div class="student-card__label">اسم الطالب</div>
                <div class="student-card__value">{{ $student->name ?? auth()->user()->name ?? '--' }}</div>
                <div class="student-card__note">   </div>
            </div>
        </div>

        <div class="student-card student-card--success">
            <div class="student-card__icon">
                <i class="bx bx-book"></i>
            </div>
            <div class="student-card__content">
                <div class="student-card__label">الرقم الأكاديمي</div>
                <div class="student-card__value">{{ $student->academic_number ?? '--' }}</div>
                <div class="student-card__note"> </div>
            </div>
        </div>

        <div class="student-card student-card--warning">
            <div class="student-card__icon">
                <i class="bx bx-group"></i>
            </div>
            <div class="student-card__content">
                <div class="student-card__label]">دورك داخل الفريق</div>
                <div class="student-card__value">{{ $teamRole ?? '--' }}</div>
                <div class="student-card__note">  </div>
            </div>
        </div>

        <div class="student-card student-card--info">
            <div class="student-card__icon">
                <i class="bx bx-check-shield"></i>
            </div>
            <div class="student-card__content">
                <div class="student-card__label">حالة المقترح</div>
                <div class="student-card__value">{{ $proposalStatus ?? '--' }}</div>
                <div class="student-card__note">آخر حالة معروفة للمقترح</div>
            </div>
        </div>
    </div>

    <div class="student-dashboard__grid">
        <div class="student-panel">
            <div class="student-panel__head">
                <h3 class="student-panel__title">البيانات الأكاديمية</h3>
            </div>
            <div class="student-panel__body">
                <div class="student-info-list">
                    <div class="student-info-list__item">
                        <span class="student-info-list__label">الكلية</span>
                        <span class="student-info-list__value">{{ $collegeName ?? '--' }}</span>
                    </div>

                    <div class="student-info-list__item">
                        <span class="student-info-list__label">القسم</span>
                        <span class="student-info-list__value">{{ $departmentName ?? '--' }}</span>
                    </div>

                    <div class="student-info-list__item">
                        <span class="student-info-list__label">البريد الإلكتروني</span>
                        <span class="student-info-list__value">{{ auth()->user()->email ?? '--' }}</span>
                    </div>

                    <div class="student-info-list__item">
                        <span class="student-info-list__label">آخر دخول</span>
                        <span class="student-info-list__value">{{ now()->format('Y-m-d h:i A') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="student-panel">
            <div class="student-panel__head">
                <h3 class="student-panel__title">الوصول السريع</h3>
            </div>
            <div class="student-panel__body">
                <div class="student-quick-links">

                    @if(Route::has('project_proposal.index'))
                    <a href="{{ route('project_proposal.index') }}" class="student-quick-link">
                        <span class="student-quick-link__icon"><i class="bx bx-bulb"></i></span>
                        <div class="student-quick-link__content">
                            <div class="student-quick-link__title">مقترحات المشاريع</div>
                            <div class="student-quick-link__desc">متابعة المقترحات</div>
                        </div>
                    </a>
                    @endif

                    @if(Route::has('projects.discussion'))
                    <a href="{{ route('projects.discussion') }}" class="student-quick-link">
                        <span class="student-quick-link__icon"><i class="bx bx-message-rounded-dots"></i></span>
                        <div class="student-quick-link__content">
                            <div class="student-quick-link__title">مناقشة المشروع</div>
                            <div class="student-quick-link__desc">الدخول إلى المناقشات</div>
                        </div>
                    </a>
                    @endif

               

                </div>
            </div>
        </div>
    </div>

    <div class="student-dashboard__grid student-dashboard__grid--bottom">
        <div class="student-panel">
            <div class="student-panel__head">
                <h3 class="student-panel__title">معلومات المشروع</h3>
            </div>
            <div class="student-panel__body">
                <div class="student-info-list">
                    <div class="student-info-list__item">
                        <span class="student-info-list__label">اسم المشروع</span>
                        <span class="student-info-list__value">{{ $projectTitle ?? '--' }}</span>
                    </div>

                    <div class="student-info-list__item">
                        <span class="student-info-list__label">حالة المشروع</span>
                        <span class="student-info-list__value">{{ $projectStatus ?? '--' }}</span>
                    </div>

                    <div class="student-info-list__item">
                        <span class="student-info-list__label">المشرف</span>
                        <span class="student-info-list__value">{{ $supervisorName ?? '--' }}</span>
                    </div>

                    <div class="student-info-list__item">
                        <span class="student-info-list__label">عنوان المقترح</span>
                        <span class="student-info-list__value">{{ $proposalTitle ?? '--' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="student-panel">
            <div class="student-panel__head">
                <h3 class="student-panel__title">أعضاء الفريق</h3>
            </div>
            <div class="student-panel__body">
                @if(isset($teamMembers) && $teamMembers->count())
                    <div class="student-team-list">
                        @foreach($teamMembers as $member)
                            <div class="student-team-member">
                                <div class="student-team-member__icon">
                                    <i class="bx bx-user"></i>
                                </div>
                                <div class="student-team-member__content">
                                    <div class="student-team-member__name">{{ $member->name ?? '--' }}</div>
                                    <div class="student-team-member__meta">
                                        {{ $member->team_leader ? 'قائد الفريق' : 'عضو فريق' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="student-empty-state">لا توجد بيانات فريق متاحة حالياً</div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
@extends('backend.layouts.app')
@push('styles')
<style>
    body .content .content-wrapper .content-body.default-setting .pm-wrap,
    body .content .content-wrapper .content-body .pm-wrap {
        width: 100% !important;
        max-width: 100% !important;
        padding: 20px 0 !important;
        display: block !important;
        box-sizing: border-box !important;
    }

    body .content .content-wrapper .content-body.default-setting .pm-grid,
    body .content .content-wrapper .content-body .pm-grid {
        display: grid !important;
        grid-template-columns: minmax(260px, 300px) minmax(0, 1fr) minmax(260px, 320px) !important;
        gap: 18px !important;
        align-items: start !important;
        width: 100% !important;
        direction: rtl !important;
    }

    body .content .content-wrapper .content-body.default-setting .pm-card,
    body .content .content-wrapper .content-body .pm-card {
        background: #fff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 18px !important;
        overflow: hidden !important;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06) !important;
        min-width: 0 !important;
    }

    .pm-topbar {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 12px !important;
        margin-bottom: 16px !important;
        flex-wrap: wrap !important;
    }

    .pm-page-title {
        font-size: 24px !important;
        font-weight: 800 !important;
        color: #111827 !important;
        margin: 0 !important;
    }

    .pm-page-subtitle {
        font-size: 13px !important;
        color: #6b7280 !important;
        margin-top: 4px !important;
    }

    .pm-back {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 10px 16px !important;
        background: #374151 !important;
        color: #fff !important;
        text-decoration: none !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        white-space: nowrap !important;
    }

    .pm-head {
        background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%) !important;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 16px 18px !important;
    }

    .pm-head-title {
        margin: 0 !important;
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #111827 !important;
    }

    .pm-head-sub {
        margin-top: 5px !important;
        font-size: 13px !important;
        color: #6b7280 !important;
    }

    .pm-chat-box {
        height: 60vh !important;
        min-height: 420px !important;
        max-height: 700px !important;
        overflow-y: auto !important;
        background: linear-gradient(rgba(255,255,255,0.55), rgba(255,255,255,0.55)), #efeae2 !important;
        padding: 18px !important;
        scroll-behavior: smooth !important;
    }

    .pm-row {
        display: flex !important;
        margin-bottom: 16px !important;
        width: 100% !important;
    }

    .pm-row.mine {
        justify-content: flex-start !important;
    }

    .pm-row.other {
        justify-content: flex-end !important;
    }

    .pm-bubble {
        max-width: 82% !important;
        border-radius: 18px !important;
        padding: 12px 14px !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.06) !important;
        word-break: break-word !important;
        overflow-wrap: anywhere !important;
    }

    .pm-row.mine .pm-bubble {
        background: #dcf8c6 !important;
        border-top-left-radius: 6px !important;
    }

    .pm-row.other .pm-bubble {
        background: #ffffff !important;
        border-top-right-radius: 6px !important;
    }

    .pm-name {
        font-size: 12px !important;
        font-weight: 800 !important;
        color: #374151 !important;
        margin-bottom: 6px !important;
        display: block !important;
    }

    .pm-text {
        font-size: 14px !important;
        line-height: 1.8 !important;
        color: #111827 !important;
        white-space: pre-wrap !important;
        display: block !important;
    }

    .pm-time {
        margin-top: 8px !important;
        font-size: 11px !important;
        color: #6b7280 !important;
        display: block !important;
        text-align: left !important;
    }

    .pm-file {
        margin-top: 10px !important;
    }

    .pm-file a {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 8px 12px !important;
        background: #2563eb !important;
        color: #fff !important;
        text-decoration: none !important;
        border-radius: 10px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
    }

    .pm-foot {
        background: #f8fafc !important;
        border-top: 1px solid #e5e7eb !important;
        padding: 14px !important;
    }

    .pm-form {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        width: 100% !important;
    }

    .pm-attach {
        width: 48px !important;
        height: 48px !important;
        min-width: 48px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 50% !important;
        background: #fff !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer !important;
        font-size: 20px !important;
        margin: 0 !important;
    }

    .pm-input {
        flex: 1 !important;
        min-width: 0 !important;
        height: 48px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 28px !important;
        padding: 0 18px !important;
        outline: none !important;
        font-size: 14px !important;
        background: #fff !important;
    }

    .pm-send {
        height: 48px !important;
        min-width: 90px !important;
        border: none !important;
        border-radius: 28px !important;
        background: linear-gradient(135deg, #16a34a, #15803d) !important;
        color: #fff !important;
        font-weight: 800 !important;
        padding: 0 18px !important;
        cursor: pointer !important;
        white-space: nowrap !important;
    }

    .pm-selected-file {
        margin-top: 10px !important;
        font-size: 12px !important;
        color: #4b5563 !important;
        background: #eef2ff !important;
        border: 1px solid #c7d2fe !important;
        padding: 8px 10px !important;
        border-radius: 10px !important;
        display: none;
        word-break: break-word !important;
    }

    .pm-info {
        padding: 18px !important;
    }

    .pm-item {
        margin-bottom: 16px !important;
    }

    .pm-label {
        display: block !important;
        font-size: 13px !important;
        color: #6b7280 !important;
        margin-bottom: 5px !important;
        font-weight: 700 !important;
    }

    .pm-value {
        font-size: 14px !important;
        color: #111827 !important;
        font-weight: 700 !important;
        line-height: 1.8 !important;
        word-break: break-word !important;
        overflow-wrap: anywhere !important;
    }

    .pm-members {
        margin: 0 !important;
        padding-right: 18px !important;
    }

    .pm-members li {
        margin-bottom: 6px !important;
        color: #1f2937 !important;
    }

    .pm-task-card {
        border: 1px solid #e5e7eb !important;
        border-radius: 14px !important;
        padding: 14px !important;
        margin-bottom: 12px !important;
        background: #fafafa !important;
    }

    .pm-task-title {
        font-weight: 800 !important;
        margin-bottom: 7px !important;
        color: #111827 !important;
        font-size: 15px !important;
        word-break: break-word !important;
    }

    .pm-task-meta {
        font-size: 12px !important;
        color: #6b7280 !important;
        margin-bottom: 8px !important;
        line-height: 1.7 !important;
        word-break: break-word !important;
    }

    .pm-task-status {
        display: inline-block !important;
        padding: 5px 10px !important;
        border-radius: 999px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
    }

    .pm-task-new { background: #fef3c7 !important; color: #92400e !important; }
    .pm-task-done { background: #d1fae5 !important; color: #065f46 !important; }
    .pm-task-fail { background: #fee2e2 !important; color: #991b1b !important; }

    .pm-task-form input,
    .pm-task-form textarea,
    .pm-task-form select {
        width: 100% !important;
        border: 1px solid #d1d5db !important;
        border-radius: 12px !important;
        padding: 10px 12px !important;
        margin-bottom: 10px !important;
        background: #fff !important;
        box-sizing: border-box !important;
    }

    .pm-task-form textarea {
        resize: vertical !important;
        min-height: 90px !important;
    }

    .pm-task-form button {
        width: 100% !important;
        border: none !important;
        border-radius: 12px !important;
        padding: 11px !important;
        background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
        color: #fff !important;
        font-weight: 800 !important;
    }

    .pm-task-actions {
        margin-top: 12px !important;
        display: flex !important;
        gap: 8px !important;
        flex-wrap: wrap !important;
    }

    .pm-task-actions button {
        flex: 1 1 120px !important;
        border: none !important;
        border-radius: 10px !important;
        padding: 9px !important;
        color: #fff !important;
        font-weight: 800 !important;
    }

    .pm-btn-done { background: #16a34a !important; }
    .pm-btn-fail { background: #dc2626 !important; }

    .pm-empty {
        background: #fff8d6 !important;
        border: 1px solid #f2e49b !important;
        color: #7a6200 !important;
        border-radius: 12px !important;
        padding: 14px 16px !important;
        text-align: center !important;
        font-weight: 600 !important;
    }

    /* شاشات متوسطة */
    @media (max-width: 1399px) {
        body .content .content-wrapper .content-body.default-setting .pm-grid,
        body .content .content-wrapper .content-body .pm-grid {
            grid-template-columns: minmax(240px, 280px) minmax(0, 1fr) minmax(240px, 280px) !important;
            gap: 14px !important;
        }

        .pm-chat-box {
            height: 56vh !important;
        }
    }

    /* تابلت */
    @media (max-width: 1199px) {
        body .content .content-wrapper .content-body.default-setting .pm-grid,
        body .content .content-wrapper .content-body .pm-grid {
            grid-template-columns: 1fr 1fr !important;
        }

        .pm-grid > .pm-card:nth-child(2) {
            grid-column: 1 / -1 !important;
            order: 1 !important;
        }

        .pm-grid > .pm-card:nth-child(1) {
            order: 2 !important;
        }

        .pm-grid > .pm-card:nth-child(3) {
            order: 3 !important;
        }

        .pm-chat-box {
            height: 500px !important;
            min-height: 500px !important;
        }
    }

    /* جوال */
    @media (max-width: 767px) {
        body .content .content-wrapper .content-body.default-setting .pm-wrap,
        body .content .content-wrapper .content-body .pm-wrap {
            padding: 10px 0 !important;
        }

        body .content .content-wrapper .content-body.default-setting .pm-grid,
        body .content .content-wrapper .content-body .pm-grid {
            grid-template-columns: 1fr !important;
            gap: 12px !important;
        }

        .pm-grid > .pm-card:nth-child(1),
        .pm-grid > .pm-card:nth-child(2),
        .pm-grid > .pm-card:nth-child(3) {
            order: initial !important;
            grid-column: auto !important;
        }

        .pm-page-title {
            font-size: 20px !important;
        }

        .pm-head-title {
            font-size: 16px !important;
        }

        .pm-chat-box {
            height: 420px !important;
            min-height: 420px !important;
            padding: 14px !important;
        }

        .pm-bubble {
            max-width: 92% !important;
        }

        .pm-form {
            gap: 8px !important;
        }

        .pm-send {
            min-width: 76px !important;
            padding: 0 14px !important;
        }

        .pm-back {
            width: 100% !important;
            justify-content: center !important;
        }
    }
</style>
@endpush

@section('content')

<div class="pm-wrap">
    @include('flash::message')

    <div class="pm-topbar">
        <div>
            <h2 class="pm-page-title">مناقشة المشروع</h2>
            <div class="pm-page-subtitle">واجهة المحادثة والمهام الخاصة بالمشروع</div>
        </div>

        @if(auth()->user()->hasRole('students'))
            <a href="javascript:history.back()" class="pm-back">↩ رجوع</a>
        @else
            <a href="{{ route('projects.index') }}" class="pm-back">↩ رجوع</a>
        @endif
    </div>

    <div class="pm-grid">

        <div class="pm-card">
            <div class="pm-head">
                <div class="pm-head-title">بيانات المشروع</div>
                <div class="pm-head-sub">معلومات أساسية عن المشروع والفريق</div>
            </div>

            <div class="pm-info">
                <div class="pm-item">
                    <span class="pm-label">قائد الفريق</span>
                    <div class="pm-value">{{ optional($project->team_leader)->name ?? '--' }}</div>
                </div>

                <div class="pm-item">
                    <span class="pm-label">عنوان المشروع</span>
                    <div class="pm-value">{{ $project->title ?? '--' }}</div>
                </div>

                @if(isset($project->details))
                    <div class="pm-item">
                        <span class="pm-label">تفاصيل المشروع</span>
                        <div class="pm-value">{{ $project->details }}</div>
                    </div>
                @endif

                <div class="pm-item">
                    <span class="pm-label">أعضاء الفريق</span>
                    <div class="pm-value">
                        <ul class="pm-members">
                            @forelse($teamMembers as $member)
                                <li>{{ optional($member->students)->name ?? '--' }}</li>
                            @empty
                                <li>لا يوجد أعضاء</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="pm-card">
            <div class="pm-head">
                <div class="pm-head-title">شات المشروع</div>
                <div class="pm-head-sub">{{ $project->title }}</div>
            </div>

            <div class="pm-chat-box" id="pm-chat-box">
                @forelse($project->messages as $msg)
                    @php $isMine = auth()->id() == $msg->user_id; @endphp

                    <div class="pm-row {{ $isMine ? 'mine' : 'other' }}">
                        <div class="pm-bubble">
                            <div class="pm-name">{{ optional($msg->user)->name ?? 'مستخدم' }}</div>

                            @if(!empty($msg->message))
                                <div class="pm-text">{{ $msg->message }}</div>
                            @endif

                            @if(!empty($msg->file))
                                <div class="pm-file">
                                    <a href="{{ asset('files/chat/'.$msg->file) }}" download>
                                        📎 تحميل الملف
                                    </a>
                                </div>
                            @endif

                            <div class="pm-time">
                                {{ $msg->created_at ? $msg->created_at->format('Y-m-d h:i A') : '' }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="pm-empty">لا توجد رسائل بعد. ابدأ أول محادثة الآن.</div>
                @endforelse
            </div>

            <div class="pm-foot">
                <form action="{{ route('projects.chat.store', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="pm-form">
                        <label class="pm-attach" title="إرفاق ملف">
                            📎
                            <input type="file" name="file" id="pm-file-input" hidden>
                        </label>

                        <input type="text" name="message" class="pm-input" placeholder="اكتب رسالتك هنا...">

                        <button type="submit" class="pm-send">إرسال</button>
                    </div>

                    <div id="pm-selected-file" class="pm-selected-file"></div>
                </form>
            </div>
        </div>

        <div class="pm-card">
            <div class="pm-head">
                <div class="pm-head-title">مهام المشروع</div>
                <div class="pm-head-sub">متابعة تكاليف الفريق وحالة الإنجاز</div>
            </div>

            <div class="pm-info">
                @if($isSupervisor)
                    <form class="pm-task-form" action="{{ route('projects.tasks.store', $project->id) }}" method="POST">
                        @csrf
                        <input type="text" name="title" placeholder="عنوان المهمة" required>
                        <textarea name="details" rows="3" placeholder="تفاصيل المهمة"></textarea>
                        <input type="date" name="due_date">
                        <input type="time" name="due_time">
                        <button type="submit">إضافة مهمة</button>
                    </form>
                    <hr>
                @endif

                @forelse($project->tasks as $task)
                    <div class="pm-task-card">
                        <div class="pm-task-title">{{ $task->title }}</div>

                        @if(!empty($task->details))
                            <div class="pm-task-meta">{{ $task->details }}</div>
                        @endif

                        <div class="pm-task-meta">
                            @if($task->due_date)
                                التاريخ: {{ $task->due_date->format('Y-m-d') }}
                            @endif
                            @if($task->due_time)
                                | الوقت: {{ $task->due_time }}
                            @endif
                        </div>

                        <div class="pm-task-meta">
                            بواسطة: {{ optional($task->creator)->name ?? '--' }}
                        </div>

                        @if($task->status == 0)
                            <span class="pm-task-status pm-task-new">جديدة</span>
                        @elseif($task->status == 1)
                            <span class="pm-task-status pm-task-done">تمت المهمة</span>
                        @elseif($task->status == 2)
                            <span class="pm-task-status pm-task-fail">لم تتم المهمة</span>
                        @endif

                        @if(!$isSupervisor)
                            <form action="{{ route('projects.tasks.status', [$project->id, $task->id]) }}" method="POST">
                                @csrf
                                <div class="pm-task-actions">
                                    <button type="submit" name="status" value="1" class="pm-btn-done">تمت</button>
                                    <button type="submit" name="status" value="2" class="pm-btn-fail">لم تتم</button>
                                </div>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="pm-empty">لا توجد مهام بعد.</div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const box = document.getElementById('pm-chat-box');
        if (box) {
            box.scrollTop = box.scrollHeight;
        }

        const fileInput = document.getElementById('pm-file-input');
        const fileBox = document.getElementById('pm-selected-file');

        if (fileInput && fileBox) {
            fileInput.addEventListener('change', function () {
                if (this.files.length > 0) {
                    fileBox.style.display = 'block';
                    fileBox.textContent = 'الملف المختار: ' + this.files[0].name;
                } else {
                    fileBox.style.display = 'none';
                    fileBox.textContent = '';
                }
            });
        }
    });
</script>

@endsection
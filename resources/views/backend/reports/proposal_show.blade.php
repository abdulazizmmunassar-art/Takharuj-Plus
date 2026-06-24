@extends('backend.layouts.app')
@section('title', 'تفاصيل المقترح')

@section('content')
<div class="content-header row">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class="mb-0">تفاصيل المقترح</h3>
    </div>
</div>

<div class="content-body">
    <section class="invoice-page">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h4 class="card-title mb-1">تقرير تفصيلي للمقترح</h4>

                <div class="d-flex flex-wrap">
                    <a href="{{ route('reports.proposals') }}" class="btn btn-secondary mr-1 mb-1">
                        رجوع
                    </a>

                    <button onclick="window.print()" class="btn btn-primary mr-1 mb-1">
                        طباعة
                    </button>

                    <a href="{{ route('project_proposal.show', $proposal->id) }}" class="btn btn-success mb-1" target="_blank">
                        PDF / عرض كامل
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6">
                   <h6>عنوان / وصف المقترح</h6>
                    <div class="border rounded p-2 bg-light">
    {!! nl2br(e(strip_tags($proposal->details ?? '-'))) !!}
                    </div>
                    </div>

                    <div class="col-md-6">
                        <h6>قائد الفريق</h6>
                        <p>{{ optional($proposal->team_leader)->name ?? '-' }}</p>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                     <h6>المشرف</h6>
<p>
    @if(in_array((int) $proposal->status, [1, 3]))
        {{ optional($proposal->supervisor)->name ?? '--' }}
    @else
        --
    @endif
</p>
                    </div>

                    <div class="col-md-6">
                        <h6>الحالة</h6>
                        <p>
                            @if((int)$proposal->status === 0)
                                <span class="badge badge-warning">قيد المراجعة</span>
                            @elseif((int)$proposal->status === 1)
                                <span class="badge badge-success">تم قبول المقترح</span>
                            @elseif((int)$proposal->status === 2)
                                <span class="badge badge-danger">تم رفض المقترح</span>
                            @elseif((int)$proposal->status === 3)
                                <span class="badge badge-info">قبول مع التعديل</span>
                            @else
                                <span class="badge badge-secondary">غير محدد</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-12">
                        <h6>أعضاء الفريق</h6>
                        <ul class="list-group">
                            @forelse($teamMembers as $member)
                                <li class="list-group-item">
                                    {{ $member->name }}
                                    @if((int)$member->id === (int)$proposal->team_leader_id)
                                        <span class="badge badge-primary ml-1">قائد الفريق</span>
                                    @endif
                                </li>
                            @empty
                                <li class="list-group-item">لا يوجد أعضاء</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="row mb-2 mt-2">
                    <div class="col-12">
                       <h6>تفاصيل المقترح</h6>
<div class="border rounded p-2 bg-light">
    {!! nl2br(e(strip_tags($proposal->details ?? '-'))) !!}
</div>
                    </div>
                </div>

                <div class="row mb-2 mt-2">
                    <div class="col-12">
                        <h6>ملاحظات العميد / رئيس القسم</h6>
                        <div class="border rounded p-2 bg-light">
    {!! nl2br(e(strip_tags($proposal->details ?? '-'))) !!}
                </div>
                    </div>
                </div>

                @if(!empty($proposal->file))
                <div class="row mt-2">
                    <div class="col-12">
                        <h6>ملف المقترح</h6>
                        <a href="{{ asset('files/' . $proposal->file) }}" class="btn btn-outline-primary" download>
                            تحميل الملف
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
@extends('backend.layouts.app')
@section('title', 'تفاصيل مناقشة المشروع')
@section('content')

<div class="content-header row">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class="pr-1 mb-0">تفاصيل مناقشة المشروع</h3>
    </div>
</div>

<div class="content">
    <div class="row">

        <!-- تفاصيل المناقشة الحالية -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>تفاصيل المناقشة الحالية</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th style="width: 220px;">قائد الفريق</th>
                                    <td>{{ optional($projectDiscussion->team_leader)->name ?? '--' }}</td>
                                </tr>

                                <tr>
                                    <th>عنوان المناقشة</th>
                                    <td>{{ $projectDiscussion->title ?? '--' }}</td>
                                </tr>

                                <tr>
                                    <th>التفاصيل</th>
                                    <td>{!! $projectDiscussion->details ?? '--' !!}</td>
                                </tr>

                                <tr>
                                    <th>المشرف</th>
                                    <td>{{ optional($projectDiscussion->supervisor)->name ?? '--' }}</td>
                                </tr>

                                <tr>
                                    <th>ملاحظات المشرف</th>
                                    <td>{!! $projectDiscussion->supervisor_details ?: '--' !!}</td>
                                </tr>

                                <tr>
                                    <th>الحالة</th>
                                    <td>
                                        @if($projectDiscussion->status == 0)
                                            <span class="badge badge-warning">قيد المراجعة</span>
                                        @elseif($projectDiscussion->status == 1)
                                            <span class="badge badge-success">تم الإطلاع</span>
                                        @elseif($projectDiscussion->status == 2)
                                            <span class="badge badge-info">تحتاج تعديل</span>
                                        @else
                                            <span class="badge badge-secondary">--</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>الملف الحالي</th>
                                    <td>
                                        @if(!empty($projectDiscussion->file))
                                            <a href="{{ asset('files/'.$projectDiscussion->file) }}" class="btn btn-primary btn-sm" download>
                                                تحميل الملف
                                            </a>
                                        @else
                                            --
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>تاريخ الرفع</th>
                                    <td>{{ $projectDiscussion->created_at ? $projectDiscussion->created_at->format('Y-m-d h:i A') : '--' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- قرار المشرف / العميد -->
            @if(auth()->user()->hasRole(['admin', 'dean', 'head_department', 'supervisor']))
                <div class="card">
                    <div class="card-header">
                        <h4>قرار بخصوص هذه المناقشة</h4>
                    </div>
                    <div class="card-body">
                        {!! Form::model($projectDiscussion, ['route' => ['project_discussion.update', $projectDiscussion->id], 'method' => 'patch']) !!}

                        <div class="form-group">
                            {!! Form::label('status', 'الحالة:') !!}
                            {!! Form::select('status', [
                                1 => 'تم الإطلاع',
                                2 => 'تحتاج تعديل'
                            ], $projectDiscussion->status, ['class' => 'form-control', 'required']) !!}
                        </div>

                        <div class="form-group">
                            {!! Form::label('supervisor_details', 'ملاحظات المشرف / الإدارة:') !!}
                            {!! Form::textarea('supervisor_details', $projectDiscussion->supervisor_details, [
                                'class' => 'form-control',
                                'rows' => 5,
                                'required'
                            ]) !!}
                        </div>

                        <button type="submit" class="btn btn-primary">حفظ القرار</button>
                        <a href="{{ route('project_discussion.index') }}" class="btn btn-secondary">رجوع</a>

                        {!! Form::close() !!}
                    </div>
                </div>
            @endif
        </div>

        <!-- جميع الملفات والمناقشات الخاصة بنفس الفريق -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>جميع الملفات المرفوعة لهذا الفريق</h4>
                </div>
                <div class="card-body">
                    @if($allDiscussions->count() > 0)
                        @foreach($allDiscussions as $discussion)
                            <div class="border rounded p-2 mb-2">
                                <div><strong>{{ $discussion->title }}</strong></div>
                                <div class="text-muted" style="font-size: 12px;">
                                    {{ $discussion->created_at ? $discussion->created_at->format('Y-m-d h:i A') : '--' }}
                                </div>

                                <div class="mt-2">
                                    @if(!empty($discussion->file))
                                        <a href="{{ asset('files/'.$discussion->file) }}" class="btn btn-sm btn-outline-primary" download>
                                            تحميل الملف
                                        </a>
                                    @endif

                                    <a href="{{ route('project_discussion.show', $discussion->id) }}" class="btn btn-sm btn-outline-info">
                                        فتح التفاصيل
                                    </a>
                                </div>

                                <div class="mt-2">
                                    @if($discussion->status == 0)
                                        <span class="badge badge-warning">قيد المراجعة</span>
                                    @elseif($discussion->status == 1)
                                        <span class="badge badge-success">تم الإطلاع</span>
                                    @elseif($discussion->status == 2)
                                        <span class="badge badge-info">تحتاج تعديل</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="alert alert-warning mb-0">
                            لا توجد ملفات مرفوعة لهذا الفريق.
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
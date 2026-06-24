<!-- Title Field -->
<div class="form-group col-sm-12">
    {!! Form::label('title', 'عنوان المقترح:') !!}
    {!! Form::text('title', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Details Field -->
<div class="form-group col-sm-12">
    {!! Form::label('details', 'تفاصيل المقترح:') !!}
    {!! Form::textarea('details', null, ['class' => 'form-control', 'required', 'rows' => 6]) !!}
</div>

<!-- Current Notes -->
<div class="form-group col-sm-12">
    {!! Form::label('current_notes', 'ملاحظات العميد / رئيس القسم:') !!}
    <div class="alert alert-warning">
        {!! $projectProposal->user_details ?: 'لا توجد ملاحظات' !!}
    </div>
</div>

<!-- File Field -->
<div class="form-group col-sm-12">
    {!! Form::label('file', 'رفع ملف جديد:') !!}
    <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx">
    @if(!empty($projectProposal->file))
        <small class="text-muted d-block mt-2">
            الملف الحالي:
            <a href="{{ asset('files/'.$projectProposal->file) }}" target="_blank">عرض / تحميل</a>
        </small>
    @endif
</div>
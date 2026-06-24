<!-- Current Status -->
<div class="form-group col-sm-12">
    <label>الحالة الحالية:</label>
    <div class="alert alert-info">
        @if($projectProposal->status == 0)
            قيد المراجعة
        @elseif($projectProposal->status == 1)
            تم قبول المقترح
        @elseif($projectProposal->status == 2)
            تم رفض المقترح
        @elseif($projectProposal->status == 3)
            قبول مع التعديل
        @else
            --
        @endif
    </div>
</div>

<!-- Status Field -->
<div class="form-group col-sm-12">
    <div class="row">
        <div class="col-sm-2">
            {!! Form::label('status', 'القرار الجديد:') !!}
        </div>
        <div class="form-group col-sm-10">
            @php
                $List = [
                    1 => 'قبول المقترح',
                    2 => 'رفض المقترح',
                    3 => 'قبول مع التعديل',
                ];
            @endphp

            {!! Form::select('status', $List, old('status', $projectProposal->status), [
                'class' => 'form-control select2',
                'required',
                'id' => 'status'
            ]) !!}
        </div>
    </div>
</div>

<!-- Supervisor Field -->
<div class="form-group col-sm-12" id="supervisors-div" hidden>
    <div class="row">
        <div class="col-sm-2">
            {!! Form::label('supervisors_id', 'المشرف:') !!}
        </div>
        <div class="form-group col-sm-10">
            @php
                $List = [0 => trans("lang.select")] + App\Models\supervisor::pluck('name', 'id')->toArray();
            @endphp

            {!! Form::select('supervisors_id', $List, old('supervisors_id'), [
                'class' => 'form-control select2',
                'id' => 'supervisors_id'
            ]) !!}
        </div>
    </div>
</div>

<!-- User Details Field -->
<div class="form-group col-sm-12">
    {!! Form::label('user_details', 'ملاحظات / سبب القرار:') !!}
    {!! Form::textarea('user_details', old('user_details', $projectProposal->user_details), [
        'class' => 'form-control summernote',
        'required',
        'maxlength' => 65535
    ]) !!}
</div>

@push('scripts')
<script type="text/javascript">
    $(document).ready(function () {
        function toggleSupervisorField() {
            var status = $('#status').val();

            if (status === '1') {
                $('#supervisors-div').removeAttr('hidden');
                $('#supervisors_id').attr('required', 'required');
            } else {
                $('#supervisors-div').attr('hidden', true);
                $('#supervisors_id').removeAttr('required');
                $('#supervisors_id').val(0).trigger('change');
            }
        }

        $('#status').on('change', function () {
            toggleSupervisorField();
        });

        toggleSupervisorField();
    });
</script>
@endpush
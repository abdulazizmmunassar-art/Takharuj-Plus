@php
    $isEdit = isset($team);

    $selectedCollege = old('colleges_id', $selectedCollegeId ?? 0);
    $selectedDepartment = old('department_management_id', $selectedDepartmentId ?? 0);

    $oldMembers = old('members');

    if ($oldMembers) {
        $currentMemberIds = collect($oldMembers)->map(fn($id) => (int)$id)->unique()->values()->toArray();
    } else {
        $currentMemberIds = $currentMemberIds ?? [];
    }

    $leaderValue = old('team_leader_id', $leader->id ?? ($team->team_leader_id ?? null));

    $currentMembers = \App\Models\students::whereIn('id', $currentMemberIds)
        ->orderBy('name')
        ->get();
@endphp

<input type="hidden" name="colleges_id" id="selected_college_id" value="{{ $selectedCollege }}">
<input type="hidden" name="department_management_id" id="selected_department_id" value="{{ $selectedDepartment }}">

<div class="col-md-6 col-12">
    <div class="form-group">
        {!! Form::label('college_filter', 'الكلية') !!}
        {!! Form::select('college_filter', $colleges ?? [0 => 'اختر الكلية'], $selectedCollege, [
            'class' => 'form-control select2',
            'id' => 'college_filter'
        ]) !!}
    </div>
</div>

<div class="col-md-6 col-12">
    <div class="form-group">
        {!! Form::label('department_filter', 'القسم') !!}
        {!! Form::select('department_filter', $departments ?? [0 => 'اختر القسم'], $selectedDepartment, [
            'class' => 'form-control select2',
            'id' => 'department_filter'
        ]) !!}
    </div>
</div>

<div class="col-12">
    <div class="alert alert-light-primary">
        يمكنك البحث داخل القوائم باسم الطالب أو بالرقم الأكاديمي.
    </div>
</div>

<div class="col-md-6 col-12">
    <div class="form-group">
        {!! Form::label('team_leader_id', 'قائد الفريق') !!}
        <select name="team_leader_id" id="team_leader_id" class="form-control select2" required>
            <option value="">اختر قائد الفريق</option>
            @foreach($currentMembers as $member)
                <option value="{{ $member->id }}" {{ (int)$leaderValue === (int)$member->id ? 'selected' : '' }}>
                    {{ $member->name }} - {{ $member->academic_number }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">قائد الفريق يجب أن يكون من ضمن أعضاء الفريق.</small>
    </div>
</div>

<div class="col-md-6 col-12">
    <div class="form-group">
        {!! Form::label('new_member_id', 'إضافة عضو جديد') !!}
        <select id="new_member_id" class="form-control select2">
            <option value="">اختر الطالب</option>
        </select>
        <small class="text-muted">اختر طالبًا ثم اضغط إضافة.</small>
    </div>
</div>

<div class="col-12 mb-2">
    <button type="button" class="btn btn-success" id="add_member_btn">
        <i class="bx bx-plus"></i> إضافة الطالب للفريق
    </button>
</div>

<div class="col-12">
    <div class="card border">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">أعضاء الفريق الحاليين</h5>
                <small class="text-muted">
                    لا يمكن الحفظ إذا كان قائد الفريق فارغًا أو إذا خالف العدد حدود القسم.
                </small>
            </div>
            <span class="badge badge-primary" id="members_count_badge">
                {{ count($currentMemberIds) }} عضو
            </span>
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>اسم الطالب</th>
                        <th>الرقم الأكاديمي</th>
                        <th width="120">الإجراء</th>
                    </tr>
                </thead>
                <tbody id="members_table_body">
                    @forelse($currentMembers as $member)
                        <tr data-id="{{ $member->id }}">
                            <td>
                                {{ $member->name }}
                                <input type="hidden" name="members[]" value="{{ $member->id }}">
                            </td>
                            <td>{{ $member->academic_number }}</td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-member">
                                    حذف
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr id="empty_members_row">
                            <td colspan="3" class="text-center text-muted">لا يوجد أعضاء</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function () {
        $('#college_filter, #department_filter, #team_leader_id, #new_member_id').select2({
            width: '100%'
        });

        function refreshMembersCount() {
            let count = $('#members_table_body input[name="members[]"]').length;
            $('#members_count_badge').text(count + ' عضو');
            return count;
        }

        function refreshLeaderOptions() {
            let currentLeader = $('#team_leader_id').val();
            let html = '<option value="">اختر قائد الفريق</option>';

            $('#members_table_body tr[data-id]').each(function () {
                let id = $(this).data('id');
                let name = $(this).find('td:first').text().trim();
                let academic = $(this).find('td:eq(1)').text().trim();

                html += '<option value="' + id + '">' + name + ' - ' + academic + '</option>';
            });

            $('#team_leader_id').html(html);

            if (currentLeader && $('#members_table_body tr[data-id="' + currentLeader + '"]').length) {
                $('#team_leader_id').val(currentLeader);
            }

            $('#team_leader_id').trigger('change.select2');
        }

        function loadDepartments(collegeId, selectedDepartmentId = '') {
            if (!collegeId || collegeId == 0) {
                $('#department_filter').html('<option value="0">اختر القسم</option>').trigger('change');
                return;
            }

            $.ajax({
                url: "{{ url('LoadAjaxdepartment_management') }}/" + collegeId,
                success: function (result) {
                    let html = '<option value="0">اختر القسم</option>' + result;
                    $('#department_filter').html(html);

                    if (selectedDepartmentId) {
                        $('#department_filter').val(selectedDepartmentId).trigger('change');
                    } else {
                        $('#department_filter').trigger('change');
                    }
                }
            });
        }

        function loadStudents() {
            let collegeId = $('#college_filter').val();
            let departmentId = $('#department_filter').val();

            $('#selected_college_id').val(collegeId);
            $('#selected_department_id').val(departmentId);

            $.ajax({
                url: "{{ url('LoadAjaxteamStudents') }}",
                data: {
                    college_id: collegeId,
                    department_id: departmentId,
                    team_id: "{{ $isEdit ? $team->id : 0 }}"
                },
                success: function (result) {
                    $('#new_member_id').html(result);
                    disableCurrentMembersInAddList();
                }
            });
        }

        function disableCurrentMembersInAddList() {
            $('#new_member_id option').prop('disabled', false);

            $('#members_table_body input[name="members[]"]').each(function () {
                let id = $(this).val();
                $('#new_member_id option[value="' + id + '"]').prop('disabled', true);
            });

            $('#new_member_id').val('').trigger('change.select2');
        }

        $('#add_member_btn').on('click', function () {
            let selected = $('#new_member_id option:selected');
            let id = selected.val();

            if (!id) {
                alert('  تم اضافة الطالب');
                return;
            }

            if ($('#members_table_body tr[data-id="' + id + '"]').length) {
                alert('هذا الطالب موجود بالفعل في الفريق');
                return;
            }

            $('#empty_members_row').remove();

            let text = selected.text();
            let parts = text.split('-');
            let name = parts[0] ? parts[0].trim() : text;
            let academic = parts[1] ? parts[1].trim() : '--';

            let row = `
                <tr data-id="${id}">
                    <td>
                        ${name}
                        <input type="hidden" name="members[]" value="${id}">
                    </td>
                    <td>${academic}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-member">
                            حذف
                        </button>
                    </td>
                </tr>
            `;

            $('#members_table_body').append(row);
            refreshMembersCount();
            refreshLeaderOptions();
            disableCurrentMembersInAddList();
        });

        $(document).on('click', '.remove-member', function () {
            let row = $(this).closest('tr');
            let removedId = row.data('id');
            let leaderId = $('#team_leader_id').val();

            if (leaderId && parseInt(leaderId) === parseInt(removedId)) {
                $('#team_leader_id').val('').trigger('change');
            }

            row.remove();

            if (refreshMembersCount() === 0) {
                $('#members_table_body').html(`
                    <tr id="empty_members_row">
                        <td colspan="3" class="text-center text-muted">لا يوجد أعضاء</td>
                    </tr>
                `);
            }

            refreshLeaderOptions();
            disableCurrentMembersInAddList();
        });

        $('#college_filter').on('change', function () {
            loadDepartments($(this).val());
            setTimeout(function () {
                loadStudents();
            }, 300);
        });

        $('#department_filter').on('change', function () {
            loadStudents();
        });

        $('form').on('submit', function (e) {
            let leaderId = $('#team_leader_id').val();
            let membersCount = refreshMembersCount();

            if (!leaderId) {
                e.preventDefault();
                alert('لا يمكن حفظ التعديل بدون اختيار قائد الفريق');
                return false;
            }

            if (membersCount === 0) {
                e.preventDefault();
                alert('لا يمكن حفظ فريق بدون أعضاء');
                return false;
            }
        });

        let currentCollege = "{{ $selectedCollege }}";
        let currentDepartment = "{{ $selectedDepartment }}";

        if (currentCollege && currentCollege != 0) {
            loadDepartments(currentCollege, currentDepartment);

            setTimeout(function () {
                loadStudents();
            }, 500);
        }

        refreshMembersCount();
        refreshLeaderOptions();
        disableCurrentMembersInAddList();
    });
</script>
@endpush
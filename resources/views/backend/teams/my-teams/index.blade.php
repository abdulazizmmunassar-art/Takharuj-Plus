@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">فريقي</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>اسم الفريق</th>
                <th>الكلية</th>
                <th>القسم</th>
                <th>الأعضاء</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teams as $team)
                <tr>
                    <td>{{ $team->name }}</td>
                    <td>{{ $team->college->name ?? '-' }}</td>
                    <td>{{ $team->department->name ?? '-' }}</td>
                    <td>
                        @foreach($team->members as $member)
                            <span class="badge bg-success">{{ $member->name }}</span>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">لا يوجد فريق مرتبط بك</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $teams->links() }}
</div>
@endsection
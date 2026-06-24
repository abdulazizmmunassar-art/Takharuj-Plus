@extends('backend.layouts.app')
@section('title', 'مناقشات المشاريع')

@section('content')

<div class="content-header row">
    <div class="content-header-left col-12 mb-2 mt-1">
        <h3 class="pr-1 mb-0">مناقشات المشاريع</h3>

        <div class="row breadcrumbs-top">
            <div class="col-lg-8 col-md-8 col-xs-12">
                <div class="breadcrumb-wrapper col-12">
                    <ol class="breadcrumb p-0 mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminHome') }}">
                                <i class="bx bx-home-alt"></i>&nbsp;لوحة التحكم
                            </a>
                        </li>
                        <li class="breadcrumb-item active">مناقشات المشاريع</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content-body">
    <section id="project-chat-list-section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h4 class="card-title mb-1">قائمة المشاريع</h4>

                <div class="d-flex align-items-center" style="gap:10px;">
                    <select id="projectStatusFilter" class="form-control">
                        <option value="">كل الحالات</option>
                        <option value="قيد العمل">قيد العمل</option>
                        <option value="تم إنجاز المشروع">تم إنجاز المشروع</option>
                    </select>
                </div>
            </div>

            <div class="card-body">
                @include('flash::message')

                @push('third_party_stylesheets')
                    @include('backend.layouts.datatables_css')
                @endpush

                <div class="table-responsive">
                    {!! $dataTable->table(['width' => '100%', 'class' => 'table table-striped table-bordered']) !!}
                </div>

                @push('third_party_scripts')
                    @include('backend.layouts.datatables_js')
                    {!! $dataTable->scripts() !!}

                    <script>
                        $(document).ready(function () {
                            $('#projectStatusFilter').on('change', function () {
                                window.LaravelDataTables['project-chat-list-table']
                                    .column(5)
                                    .search(this.value)
                                    .draw();
                            });
                        });
                    </script>
                @endpush
            </div>
        </div>
    </section>
</div>

@endsection
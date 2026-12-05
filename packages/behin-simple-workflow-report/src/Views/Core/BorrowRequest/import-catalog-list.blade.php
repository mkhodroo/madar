@extends('behin-layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Import Catalog List</h1>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">Upload Excel File</div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('import_success'))
                <div class="alert alert-success">
                    {{ session('import_success') }}
                </div>
            @endif

            @if (session('import_warning'))
                <div class="alert alert-warning">
                    {{ session('import_warning') }}
                </div>
            @endif

            <form action="{{ route('simpleWorkflowReport.borrow-requests.import-catalog-list') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">فایل اکسل (.xlsx)</label>
                    <input type="file" name="file" class="form-control" accept=".xlsx, .xls" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label"> انتخاب ستونMapping</label>
                    <small class="text-muted">ستون‌های لازم: کالا, تعداد, درخواست‌کننده (اختیاری)</small>
                </div>
                
                <button class="btn btn-primary" type="submit">Import Excel</button>
                <a href="{{ route('simpleWorkflowReport.borrow-requests.catalog-list.index') }}" class="btn btn-outline-primary">مدیریت کاتالوگ‌های ثبت‌شده</a>
                <a href="{{ route('simpleWorkflowReport.borrow-requests.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection

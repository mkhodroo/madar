@extends('behin-layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-3">ورود نقشه‌ها از اکسل</h1>
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card"><div class="card-header">بارگذاری فایل اکسل</div><div class="card-body">
    <p>فایل باید ستون <code>NAME</code> را داشته باشد. ستون‌های <code>NUMBER</code> و <code>DESCRIPTION</code> اختیاری هستند.</p>
        <form action="{{ route('simpleWorkflowReport.maps.import') }}" method="POST" enctype="multipart/form-data">@csrf
            <div class="mb-3"><label class="form-label" for="file">فایل اکسل (.xlsx یا .xls)</label><input id="file" type="file" name="file" class="form-control" accept=".xlsx,.xls" required></div>
            <button class="btn btn-primary" type="submit">ورود از اکسل</button>
            <a href="{{ route('simpleWorkflowReport.maps.index') }}" class="btn btn-outline-primary">مدیریت نقشه‌ها</a>
        </form>
    </div></div>
</div>
@endsection

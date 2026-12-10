@extends('behin-layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-3">مدیریت نقشه‌ها</h1>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @php($values = $editing ?? null)
    <div class="card mb-4"><div class="card-header">{{ $values ? 'ویرایش نقشه' : 'ثبت نقشه جدید' }}</div><div class="card-body">
        <form method="POST" action="{{ $values ? route('simpleWorkflowReport.maps.update', $values->id) : route('simpleWorkflowReport.maps.store') }}" class="row g-3">
            @csrf @if ($values) @method('PUT') @endif
            <div class="col-md-3"><label class="form-label" for="number">شماره</label><input id="number" name="number" class="form-control" value="{{ old('number', $values?->number) }}"></div>
            <div class="col-md-4"><label class="form-label" for="name">نام *</label><input id="name" name="name" class="form-control" value="{{ old('name', $values?->name) }}" required></div>
            <div class="col-md-8"><label class="form-label" for="description">توضیحات</label><textarea id="description" name="description" class="form-control" rows="2">{{ old('description', $values?->description) }}</textarea></div>
            <div class="col-12"><button class="btn btn-primary">{{ $values ? 'ذخیره تغییرات' : 'ثبت نقشه' }}</button>
                @if ($values)<a class="btn btn-secondary" href="{{ route('simpleWorkflowReport.maps.index') }}">انصراف از ویرایش</a>@endif
                <a class="btn btn-outline-secondary" href="{{ route('simpleWorkflowReport.maps.import.index') }}">ورود از اکسل</a></div>
        </form>
    </div></div>
    <div class="card"><div class="card-header">فهرست نقشه‌ها ({{ $maps->total() }})</div><div class="table-responsive"><table class="table table-striped table-hover mb-0">
        <thead><tr><th>شماره</th><th>نام</th><th>توضیحات</th><th>عملیات</th></tr></thead><tbody>
        @forelse ($maps as $map)<tr><td>{{ $map->number }}</td><td>{{ $map->name }}</td><td>{{ $map->description }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('simpleWorkflowReport.maps.edit', $map->id) }}">ویرایش</a></td></tr>
        @empty<tr><td colspan="4" class="text-center">هنوز نقشه‌ای ثبت نشده است.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $maps->links() }}</div></div>
</div>
@endsection

@extends('behin-layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-3">مدیریت کاتالوگ‌ها</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @php($values = isset($editing) ? $editing : null)
    <div class="card mb-4">
        <div class="card-header">{{ $values ? 'ویرایش کاتالوگ' : 'ثبت کاتالوگ جدید' }}</div>
        <div class="card-body">
            <form method="POST" action="{{ $values ? route('simpleWorkflowReport.borrow-requests.catalog-list.update', $values->id) : route('simpleWorkflowReport.borrow-requests.catalog-list.store') }}" class="row g-3">
                @csrf
                @if ($values) @method('PUT') @endif
                @foreach ([
                    'case_id' => 'شناسه پرونده', 'case_number' => 'شماره پرونده', 'number' => 'شماره کالا',
                    'name' => 'نام', 'categories' => 'دسته‌ها', 'model' => 'مدل',
                    'description' => 'توضیحات', 'category' => 'دسته‌بندی'
                ] as $field => $label)
                    <div class="col-md-3">
                        <label class="form-label" for="{{ $field }}">{{ $label }}{{ $field === 'name' ? ' *' : '' }}</label>
                        @if ($field === 'description' || $field === 'categories')
                            <textarea id="{{ $field }}" name="{{ $field }}" class="form-control" rows="2">{{ old($field, $values?->$field) }}</textarea>
                        @else
                            <input id="{{ $field }}" name="{{ $field }}" class="form-control" value="{{ old($field, $values?->$field) }}" {{ $field === 'name' ? 'required' : '' }}>
                        @endif
                    </div>
                @endforeach
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">{{ $values ? 'ذخیره تغییرات' : 'ثبت کاتالوگ' }}</button>
                    @if ($values)<a class="btn btn-secondary" href="{{ route('simpleWorkflowReport.borrow-requests.catalog-list.index') }}">انصراف از ویرایش</a>@endif
                    <a class="btn btn-outline-secondary" href="{{ route('simpleWorkflowReport.borrow-requests.import-catalog-list.index') }}">ورود از اکسل</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">فهرست کاتالوگ‌ها ({{ $catalogs->total() }})</div>
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
            <thead><tr><th>شناسه پرونده</th><th>شماره پرونده</th><th>شماره</th><th>نام</th><th>دسته‌ها</th><th>مدل</th><th>توضیحات</th><th>دسته‌بندی</th><th>عملیات</th></tr></thead>
                <tbody>
                @forelse ($catalogs as $catalog)
                    <tr>
                        <td>{{ $catalog->case_id }}</td><td>{{ $catalog->case_number }}</td><td>{{ $catalog->number }}</td><td>{{ $catalog->name }}</td><td>{{ $catalog->categories }}</td>
                        <td>{{ $catalog->model }}</td><td>{{ $catalog->description }}</td><td>{{ $catalog->category }}</td>
                        <td><a class="btn btn-sm btn-outline-primary" href="{{ route('simpleWorkflowReport.borrow-requests.catalog-list.edit', $catalog->id) }}">ویرایش</a></td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center">هنوز کاتالوگی ثبت نشده است.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $catalogs->links() }}</div>
    </div>
</div>
@endsection

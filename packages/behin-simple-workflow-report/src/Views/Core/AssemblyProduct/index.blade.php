@extends('behin-layouts.app')

@section('title', 'محصولات مونتاژی')

@section('content')
    <div class="container-fluid" dir="rtl">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">محصولات مونتاژی</h3>
                @if (access('مدیریت محصولات مونتاژی'))
                    <a href="{{ route('simpleWorkflowReport.assembly-products.create') }}" class="btn btn-primary btn-sm">ثبت محصول مونتاژی</a>
                @endif
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead><tr><th>نام محصول</th><th>قطعات موردنیاز</th><th style="width: 150px">عملیات</th></tr></thead>
                    <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>
                                <ul class="mb-0">
                                    @foreach ($product->parts as $part)
                                        <li>{{ $part->part_name }}: {{ number_format($part->quantity) }} عدد</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('simpleWorkflowReport.assembly-products.edit', $product) }}" class="btn btn-sm btn-outline-primary">ویرایش</a>
                                <form action="{{ route('simpleWorkflowReport.assembly-products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('این محصول مونتاژی حذف شود؟')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">هنوز محصولی ثبت نشده است.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

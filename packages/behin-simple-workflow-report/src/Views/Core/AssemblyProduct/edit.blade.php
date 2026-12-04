@extends('behin-layouts.app')

@section('title', $isEdit ? 'ویرایش محصول مونتاژی' : 'ثبت محصول مونتاژی')

@section('content')
    <div class="container-fluid" dir="rtl">
        <div class="card">
            <div class="card-header"><h3 class="card-title mb-0">{{ $isEdit ? 'ویرایش محصول مونتاژی' : 'ثبت محصول مونتاژی' }}</h3></div>
            <div class="card-body">
                @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
                <form method="POST" action="{{ $isEdit ? route('simpleWorkflowReport.assembly-products.update', $product) : route('simpleWorkflowReport.assembly-products.store') }}">
                    @csrf
                    @if ($isEdit) @method('PUT') @endif
                    <div class="mb-4">
                        <label for="name" class="form-label">نام محصول مونتاژی</label>
                        <input id="name" name="name" class="form-control" value="{{ old('name', $product->name) }}" required maxlength="255">
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">قطعات موردنیاز</h5>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="add-part">افزودن قطعه</button>
                    </div>
                    <div id="parts-list">
                        @php
                            $oldParts = old('parts');
                            $parts = $oldParts !== null ? $oldParts : $product->parts->map(fn ($part) => ['part_name' => $part->part_name, 'quantity' => $part->quantity])->all();
                            if (count($parts) === 0) $parts = [['part_name' => '', 'quantity' => 1]];
                        @endphp
                        @foreach ($parts as $index => $part)
                            <div class="row g-2 align-items-end mb-2 part-row">
                                <div class="col-md-7"><label class="form-label">نام قطعه</label><input name="parts[{{ $index }}][part_name]" class="form-control" value="{{ $part['part_name'] ?? '' }}" required maxlength="255"></div>
                                <div class="col-md-3"><label class="form-label">تعداد</label><input type="number" name="parts[{{ $index }}][quantity]" class="form-control" value="{{ $part['quantity'] ?? 1 }}" required min="1"></div>
                                <div class="col-md-2"><button type="button" class="btn btn-outline-danger remove-part w-100">حذف قطعه</button></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-success">ذخیره</button>
                        <a href="{{ route('simpleWorkflowReport.assembly-products.index') }}" class="btn btn-secondary">بازگشت</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        (() => {
            const list = document.getElementById('parts-list');
            const addButton = document.getElementById('add-part');
            const reindex = () => list.querySelectorAll('.part-row').forEach((row, index) => {
                row.querySelectorAll('input').forEach(input => input.name = input.name.replace(/parts\[\d+\]/, `parts[${index}]`));
            });
            addButton.addEventListener('click', () => {
                const index = list.querySelectorAll('.part-row').length;
                const row = document.createElement('div');
                row.className = 'row g-2 align-items-end mb-2 part-row';
                row.innerHTML = `<div class="col-md-7"><label class="form-label">نام قطعه</label><input name="parts[${index}][part_name]" class="form-control" required maxlength="255"></div><div class="col-md-3"><label class="form-label">تعداد</label><input type="number" name="parts[${index}][quantity]" class="form-control" value="1" required min="1"></div><div class="col-md-2"><button type="button" class="btn btn-outline-danger remove-part w-100">حذف قطعه</button></div>`;
                list.appendChild(row);
            });
            list.addEventListener('click', event => {
                if (event.target.classList.contains('remove-part') && list.querySelectorAll('.part-row').length > 1) {
                    event.target.closest('.part-row').remove();
                    reindex();
                }
            });
        })();
    </script>
@endsection

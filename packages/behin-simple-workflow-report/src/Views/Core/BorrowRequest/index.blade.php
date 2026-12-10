@extends('behin-layouts.app')

@section('title', 'مدیریت امانت انبار')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!access('انبار گردانی کالاهای امانی'))

        <div class="row mb-3">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">ثبت درخواست جدید</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('simpleWorkflowReport.borrow-requests.store') }}"
                            class="row g-2">
                            @csrf
                            <div class="col-12">
                                <label class="form-label d-block">روش انتخاب کالا</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="item_source" id="item_source_manual" value="manual">
                                    <label class="form-check-label" for="item_source_manual">نام کالا</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="item_source" id="item_source_catalog" value="catalog" checked>
                                    <label class="form-check-label" for="item_source_catalog">کاتالوگ</label>
                                </div>
                                @if (access('امکان درخواست نقشه از انبار در کالای امانی'))
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="item_source" id="item_source_map" value="map">
                                        <label class="form-check-label" for="item_source_map">نقشه</label>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <div id="manual_item_field" class="d-none">
                                    <label class="form-label" for="item_name">نام کالا</label>
                                    <input name="item_name" id="item_name" class="form-control" disabled>
                                </div>
                                <div id="catalog_item_field">
                                    @include('SimpleWorkflowView::Core.Form.field-generator', [
                                        'fieldName' => 'catalog_search',
                                        'fieldId' => 'catalog_search',
                                        'fieldClass' => 'col-sm-12 text-center',
                                        'readOnly' => false,
                                        'required' => false,
                                        'fieldValue' => null,
                                        'fieldValueAlt' => null,
                                    ])
                                </div>
                                @if (access('مدیریت نقشه‌ها'))
                                    <div id="map_item_field" class="d-none">
                                        @include('SimpleWorkflowView::Core.Form.field-generator', [
                                            'fieldName' => 'map_search',
                                            'fieldId' => 'map_search',
                                            'fieldClass' => 'col-sm-12 text-center',
                                            'readOnly' => false,
                                            'required' => false,
                                            'fieldValue' => null,
                                            'fieldValueAlt' => null,
                                        ])
                                    </div>
                                @endif
                            </div>
                            <script>
                                (() => {
                                    const manualChoice = document.getElementById('item_source_manual');
                                    const catalogChoice = document.getElementById('item_source_catalog');
                                    const mapChoice = document.getElementById('item_source_map');
                                    const manualField = document.getElementById('manual_item_field');
                                    const catalogField = document.getElementById('catalog_item_field');
                                    const mapField = document.getElementById('map_item_field');
                                    const itemName = document.getElementById('item_name');

                                    const updateItemSource = () => {
                                        const useManual = manualChoice.checked;
                                        const useMap = mapChoice?.checked;
                                        manualField.classList.toggle('d-none', !useManual);
                                        catalogField.classList.toggle('d-none', useManual || useMap);
                                        mapField?.classList.toggle('d-none', !useMap);
                                        itemName.disabled = !useManual;
                                        itemName.required = useManual;
                                        const quantity = document.querySelector('input[name="quantity"]');
                                        if (quantity) quantity.required = useManual;
                                        catalogField.querySelectorAll('input, select, textarea').forEach((field) => field.disabled = useManual || useMap);
                                        mapField?.querySelectorAll('input, select, textarea').forEach((field) => field.disabled = !useMap);
                                    };

                                    manualChoice.addEventListener('change', updateItemSource);
                                    catalogChoice.addEventListener('change', updateItemSource);
                                    mapChoice?.addEventListener('change', updateItemSource);
                                    updateItemSource();
                                })();
                            </script>
                            <div class="col-md-2">
                                <label class="form-label">تعداد</label>
                                <input name="quantity" class="form-control" type="number" min="1" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">شناسه کالا (اختیاری)</label>
                                <input name="item_id" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">شماره پرونده (اختیاری)</label>
                                <input name="case_number" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">شناسه پرونده (اختیاری)</label>
                                <input name="case_id" class="form-control" type="number">
                            </div>
                            <div class="col-md-2 align-self-end">
                                <button class="btn btn-primary" type="submit">ثبت درخواست</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header">وضعیت‌ها</div>
                    <ul class="list-group list-group-flush">
                        @foreach ($statuses as $statusKey => $status)
                            <li class="list-group-item">
                                <strong>{{ $status['label'] }}</strong>
                                <div class="text-muted small">{{ $status['description'] }}</div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">درخواست‌های من</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>شماره کالا</th>
                            <th>کالا</th>
                            <th>تعداد</th>
                            <th>وضعیت</th>
                            <th>تاریخ تحویل</th>
                            <th>تاریخ بازگشت مورد انتظار</th>
                            <th>اقدامات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($myRequests as $request)
                            <tr>
                                <td>
                                    <div>{{ $request->item_number ?? '' }}</div>
                                </td>
                                <td>
                                    <div>{{ $request->item_name }}</div>
                                    @if ($request->item_id)
                                        <div class="text-muted small">شناسه: {{ $request->item_id }}</div>
                                    @endif
                                </td>
                                <td>{{ $request->quantity }}</td>
                                <td>
                                    <span
                                        class="badge bg-secondary">{{ $statuses[$request->status]['label'] ?? $request->status }}</span>
                                    <div class="text-muted small">{{ $statuses[$request->status]['description'] ?? '' }}
                                    </div>
                                    @if ($request->status === 'not_available' && $request->not_available_note)
                                        <div class="text-muted small">توضیح انبار: {{ $request->not_available_note }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($request->delivered_at_alt)
                                        {{ toJalali((int) $request->delivered_at_alt)->format('Y-m-d') }}
                                    @else
                                        ـ
                                    @endif
                                </td>
                                <td>
                                    @if ($request->expected_return_date_alt)
                                        {{ toJalali((int) $request->expected_return_date_alt)->format('Y-m-d') }}
                                    @else
                                        ـ
                                    @endif
                                </td>
                                <td>
                                    @if ($request->status === 'delivered')
                                        <form method="POST"
                                            action="{{ route('simpleWorkflowReport.borrow-requests.mark-returned', $request) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-success" type="submit">تحویل دادم</button>
                                        </form>
                                    @elseif ($request->status === 'pending_return_confirmation')
                                        <span class="text-muted">در انتظار تایید انبار</span>
                                    @elseif ($request->status === 'returned')
                                        <span class="text-success">بسته شد</span>
                                    @elseif ($request->status === 'not_available')
                                        <span class="text-danger">کالا در انبار موجود نیست</span>
                                    @else
                                        <span class="text-muted">در انتظار انبار</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">درخواستی ثبت نشده است.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif


    @if (access('انبار گردانی کالاهای امانی'))
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">در انتظار تحویل از انبار</div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>شماره کالا</th>
                                    <th>کالا</th>
                                    <th>درخواست‌کننده</th>
                                    <th>تعداد</th>
                                    <th>تحویل</th>
                                    <th>موجود نیست</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendingDeliveries as $request)
                                    <tr>
                                        <td>{{ $request->item_number ?? '' }}</td>
                                        <td>{{ $request->item_name }}</td>
                                        <td>{{ getUserInfo($request->requester_id)->name }}</td>
                                        <td>{{ $request->quantity }}</td>
                                        <td>
                                            <form method="POST"
                                                action="{{ route('simpleWorkflowReport.borrow-requests.deliver', $request) }}"
                                                class="row g-1">
                                                @csrf
                                                <div class="col-md-6">
                                                    <input type="text" name="delivered_at"
                                                        class="form-control persian-datetime" placeholder="تاریخ تحویل"
                                                        required>
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="text" name="expected_return_date"
                                                        class="form-control persian-datetime"
                                                        placeholder="تاریخ بازگشت احتمالی">
                                                </div>
                                                <div class="col-12 mt-2">
                                                    <button class="btn btn-sm btn-primary" type="submit">ثبت تحویل</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td>
                                            <form method="POST"
                                                action="{{ route('simpleWorkflowReport.borrow-requests.not-available', $request) }}"
                                                class="row g-1">
                                                @csrf
                                                <div class="col-12">
                                                    <input type="text" name="note" class="form-control"
                                                        placeholder="توضیح (اختیاری)" maxlength="500">
                                                </div>
                                                <div class="col-12 mt-2">
                                                    <button class="btn btn-sm btn-outline-danger w-100" type="submit"
                                                        onclick="return confirm('ثبت «موجود نیست» برای این کالا انجام شود؟ این وضعیت در سوابق درخواست ذخیره می‌شود.')">
                                                        موجود نیست
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">درخواستی برای تحویل وجود ندارد.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">درخواست‌های تحویل داده شده (در حال امانت)</div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>کالا</th>
                                    <th>تحویل</th>
                                    <th>بازگشت احتمالی</th>
                                    <th>به‌روزرسانی</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($deliveredRequests as $request)
                                    <tr>
                                        <td>
                                            <div>{{ $request->item_name }}</div>
                                            <div class="text-muted small">درخواست‌کننده:
                                                {{ getUserInfo($request->requester_id)?->name ?? '' }}</div>
                                        </td>
                                        <td>{{ $request->delivered_at ?? '' }}</td>
                                        <td>{{ $request->expected_return_date ?? '' }}</td>
                                        <td>
                                            <form method="POST"
                                                action="{{ route('simpleWorkflowReport.borrow-requests.deliver', $request) }}"
                                                class="row g-1">
                                                @csrf
                                                <div class="col-12">
                                                    <input type="text" name="delivered_at"
                                                        class="form-control persian-datetime" placeholder="تاریخ تحویل"
                                                        value="{{ $request->delivered_at ?? ($request->delivered_at ? toJalali($request->delivered_at)->format('Y-m-d') : '') }}"
                                                        required>
                                                </div>
                                                <div class="col-12 mt-1">
                                                    <input type="text" name="expected_return_date"
                                                        class="form-control persian-datetime"
                                                        placeholder="تاریخ بازگشت احتمالی"
                                                        value="{{ $request->expected_return_date ?? ($request->expected_return_date ? toJalali($request->expected_return_date)->format('Y-m-d') : '') }}">
                                                </div>
                                                <div class="col-12 mt-2">
                                                    <button class="btn btn-sm btn-outline-primary w-100"
                                                        type="submit">ویرایش تاریخ‌ها</button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">درخواست تحویل داده‌شده‌ای برای
                                            ویرایش وجود ندارد.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">در انتظار تایید بازگشت</div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>کالا</th>
                                    <th>تعداد</th>
                                    <th>درخواست کننده</th>
                                    <th>تاریخ اعلام بازگشت</th>
                                    <th>تایید</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($waitingReturnConfirmation as $request)
                                    <tr>
                                        <td>{{ $request->item_name }}</td>
                                        <td>{{ $request->quantity }}</td>
                                        <td>{{ getUserInfo($request->requester_id)->name ?? '' }}</td>
                                        <td>
                                            @if ($request->actual_return_date)
                                                {{ $request->actual_return_date }}
                                            @else
                                                ـ
                                            @endif
                                        </td>
                                        <td>
                                            <form method="POST"
                                                action="{{ route('simpleWorkflowReport.borrow-requests.confirm-return', $request) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-success" type="submit">تحویل گرفتم</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">درخواستی در انتظار تایید نیست.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">کالاهای اعلام‌شده «موجود نیست»</div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>کالا</th>
                                    <th>تعداد</th>
                                    <th>درخواست کننده</th>
                                    <th>تاریخ اعلام</th>
                                    <th>ثبت توسط</th>
                                    <th>توضیح</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($notAvailableRequests as $request)
                                    <tr>
                                        <td>
                                            <div>{{ $request->item_name }}</div>
                                            @if ($request->item_id)
                                                <div class="text-muted small">شناسه: {{ $request->item_id }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $request->quantity }}</td>
                                        <td>{{ getUserInfo($request->requester_id)?->name ?? '' }}</td>
                                        <td>{{ $request->not_available_at ?: 'ـ' }}</td>
                                        <td>{{ getUserInfo($request->not_available_by)?->name ?? 'ـ' }}</td>
                                        <td>{{ $request->not_available_note ?: 'ـ' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">کالایی به‌عنوان موجود نیست ثبت
                                            نشده
                                            است.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

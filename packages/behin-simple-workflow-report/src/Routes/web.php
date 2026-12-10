<?php

use Behin\SimpleWorkflow\Controllers\Core\ConditionController;
use Behin\SimpleWorkflow\Controllers\Core\FieldController;
use Behin\SimpleWorkflow\Controllers\Core\FormController;
use Behin\SimpleWorkflow\Controllers\Core\InboxController;
use Behin\SimpleWorkflow\Controllers\Core\RoutingController;
use Behin\SimpleWorkflow\Controllers\Core\ScriptController;
use Behin\SimpleWorkflow\Controllers\Core\TaskActorController;
use Behin\SimpleWorkflow\Controllers\Core\TaskController;
use Behin\SimpleWorkflow\Models\Core\Cases;
use Behin\SimpleWorkflow\Models\Core\Variable;
use Behin\SimpleWorkflowReport\Controllers\Core\ChequeReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\ExpiredController;
use Behin\SimpleWorkflowReport\Controllers\Core\ExternalAndInternalReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\FinReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\GoodsInReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\MapaCenterController;
use Behin\SimpleWorkflowReport\Controllers\Core\MissionsReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\ProcessController;
use Behin\SimpleWorkflowReport\Controllers\Core\RewardPenaltyController;
use Behin\SimpleWorkflowReport\Controllers\Core\ReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\RoleReportFormController;
use Behin\SimpleWorkflowReport\Controllers\Core\SummaryReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\TimeoffController;
use Behin\SimpleWorkflowReport\Controllers\Core\BorrowRequestController;
use Behin\SimpleWorkflowReport\Controllers\Core\ConsumablePartAdditionalInfoController;
use Behin\SimpleWorkflowReport\Controllers\Core\ConsumablePartController;
use Behin\SimpleWorkflowReport\Controllers\Core\CounterPartyController;
use Behin\SimpleWorkflowReport\Controllers\Core\CreditorReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\DailyReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\DailyReportReminderSummaryController;
use Behin\SimpleWorkflowReport\Controllers\Core\EmployeeSalaryReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\FinancialTransactionController;
use Behin\SimpleWorkflowReport\Controllers\Core\OnCreditReportController;
use Behin\SimpleWorkflowReport\Controllers\Core\PartController;
use Behin\SimpleWorkflowReport\Controllers\Core\PersonelActivityController;
use Behin\SimpleWorkflowReport\Controllers\Core\PettyCashController;
use Behin\SimpleWorkflowReport\Controllers\Core\PhonebookController;
use Behin\SimpleWorkflowReport\Controllers\Scripts\TotalTimeoff;
use Behin\SimpleWorkflowReport\Controllers\Scripts\UserTimeoffs;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;
use Behin\SimpleWorkflowReport\Controllers\Core\ImportCatalogListController;
use Behin\SimpleWorkflowReport\Controllers\Core\ConsumablePartStatusHistoryController;
use Behin\SimpleWorkflowReport\Controllers\Core\AssemblyProductController;
use Behin\SimpleWorkflowReport\Controllers\Core\MapImportController;

Route::name('simpleWorkflowReport.')->prefix('workflow-report')->middleware(['web', 'auth'])->group(function () {
    Route::get('index', [ReportController::class, 'index'])->name('index');
    Route::resource('report', ReportController::class);
    Route::resource('summary-report', SummaryReportController::class);
    Route::resource('role', RoleReportFormController::class);
    Route::resource('fin-report', FinReportController::class);
    Route::resource('external-internal', ExternalAndInternalReportController::class);

//کالای امانی
    Route::prefix('borrow-requests')->name('borrow-requests.')->group(function () {
        Route::get('', [BorrowRequestController::class, 'index'])->name('index');
        Route::post('', [BorrowRequestController::class, 'store'])->name('store');
        Route::get('report', [BorrowRequestController::class, 'report'])->name('report');
        Route::get('report/export', [BorrowRequestController::class, 'export'])->name('report.export')->middleware('access:خروجی اکسل گزارش امانات');
        Route::post('{borrowRequest}/deliver', [BorrowRequestController::class, 'deliver'])->name('deliver');
        Route::post('{borrowRequest}/not-available', [BorrowRequestController::class, 'markNotAvailable'])->name('not-available');
        Route::post('{borrowRequest}/mark-returned', [BorrowRequestController::class, 'markReturned'])->name('mark-returned');
        Route::post('{borrowRequest}/confirm-return', [BorrowRequestController::class, 'confirmReturn'])->name('confirm-return');

        //import catalog list view page
        Route::get('import-catalog-list', [ImportCatalogListController::class, 'index'])->name('import-catalog-list.index');
        //import catalog list from excel
        Route::post('import-catalog-list', [ImportCatalogListController::class, 'importCatalogListFromExcel'])->name('import-catalog-list');
        Route::get('catalog-list', [ImportCatalogListController::class, 'catalogIndex'])->name('catalog-list.index');
        Route::get('catalog-list/{catalogId}/edit', [ImportCatalogListController::class, 'editCatalog'])->name('catalog-list.edit');
        Route::post('catalog-list', [ImportCatalogListController::class, 'storeCatalog'])->name('catalog-list.store');
        Route::put('catalog-list/{catalogId}', [ImportCatalogListController::class, 'updateCatalog'])->name('catalog-list.update');
    });


    Route::prefix('maps')->name('maps.')->controller(MapImportController::class)->group(function () {
        Route::get('import', 'importIndex')->name('import.index');
        Route::post('import', 'import')->name('import');
        Route::get('', 'index')->name('index');
        Route::get('{mapId}/edit', 'edit')->name('edit');
        Route::post('', 'store')->name('store');
        Route::put('{mapId}', 'update')->name('update');
    });

    Route::post('external-internal/search', [ExternalAndInternalReportController::class, 'search'])->name('external-internal.search');
    Route::get('external-internal-archive', [ExternalAndInternalReportController::class, 'archive'])->name('external-internal-archive');

    Route::post('counter-party/merge', [CounterPartyController::class, 'merge'])->name('counter-party.merge');
    Route::resource('counter-party', CounterPartyController::class);
    Route::resource('phonebook', PhonebookController::class)->except(['show']);

    Route::resource('assembly-products', AssemblyProductController::class)->except(['show'])->middleware('access:مدیریت محصولات مونتاژی');

    Route::get('goods-in', [GoodsInReportController::class, 'index'])->name('goods-in.index')->middleware('access:گزارش ورود کالاها در نگهبانی');
    Route::get('missions', [MissionsReportController::class, 'index'])->name('missions.index')->middleware('access:گزارش ماموریت');
    Route::get('missions/export', [MissionsReportController::class, 'export'])->name('missions.export')->middleware('access:گزارش ماموریت');
    Route::delete('missions/{mission}', [MissionsReportController::class, 'destroy'])->name('missions.destroy')->middleware('access:حذف ماموریت');


    Route::name('fin.')->prefix('fin')->middleware('access:گزارش درآمد تقریبی')->group(function () {
        Route::get('', [FinReportController::class, 'index'])->name('index');
        Route::get('total-cost', [FinReportController::class, 'totalCost'])->name('totalCost');
        Route::get('all-payments/{year?}/{month?}/{user?}', [FinReportController::class, 'allPayments'])->name('allPayments');
    });
    Route::get('total-payment', [FinReportController::class, 'totalPayment'])->name('totalPayment')->middleware('access:گزارش درآمد تقریبی');
    Route::get('total-timeoff', function () {
        return Excel::download(new TotalTimeoff, 'total_timeoff.xlsx');
    })->name('totalTimeoff');

    Route::get('user-timeoffs/{userId?}', function ($userId = null) {
        return Excel::download(new UserTimeoffs($userId), 'timeoff_report.xlsx');
    })->name('userTimeoffs');

    Route::post('timeoff/update', [TimeoffController::class, 'update'])->name('timeoff.update');

    Route::get('employee-salaries', [EmployeeSalaryReportController::class, 'index'])->name('employee-salaries.index')->middleware('access:گزارش لیست حقوق پرسنل');
    Route::post('employee-salaries', [EmployeeSalaryReportController::class, 'update'])->name('employee-salaries.update')->middleware('access:گزارش لیست حقوق پرسنل');

    Route::resource('expired-tasks', ExpiredController::class);

    Route::name('process.')->prefix('process')->group(function () {
        Route::prefix('{processId}')->group(function () {
            Route::post('update', [ProcessController::class, 'update'])->name('update');
            Route::get('export', [ProcessController::class, 'export'])->name('export');
        });
    });


    Route::resource('mapa-center', MapaCenterController::class);
    Route::get('mapa-center/archive-show/{mapa_center}', [MapaCenterController::class, 'archiveShow'])->name('mapa-center.archive-show');
    Route::put('mapa-center/update-case-info/{mapa_center}', [MapaCenterController::class, 'updateCaseInfo'])->name('mapa-center.update-case-info');
    Route::post('mapa-center/exclude-device/{mapa_center}', [MapaCenterController::class, 'excludeDevice'])->name('mapa-center.exclude-device');
    Route::post('mapa-center/install-part/{mapa_center}', [MapaCenterController::class, 'installPart'])->name('mapa-center.install-part');
    Route::get('mapa-center/delete-install-part/{id}', [MapaCenterController::class, 'deleteInstallPart'])->name('mapa-center.delete-install-part');
    Route::get('mapa-center-archive', [MapaCenterController::class, 'archive'])->name('mapa-center-archive');

    Route::resource('cheque-report', ChequeReportController::class)->middleware('access:گزارش چک ها');
    Route::patch('cheque-report/{id}/update-from-on-credit', [ChequeReportController::class, 'updateFromOnCredit'])->name('cheque-report.updateFromOnCredit')->middleware('access:گزارش چک ها');
    Route::resource('on-credit-report', OnCreditReportController::class)->middleware('access:گزارش حساب دفتری');
    Route::get('on-credit-report-show-all', [OnCreditReportController::class, 'showAll'])->name('on-credit-report.showAll')->middleware('access:گزارش حساب دفتری');
    Route::resource('petty-cash', PettyCashController::class)->except(['show', 'create'])->middleware('access:گزارش تنخواه');
    Route::get('petty-cash/export', [PettyCashController::class, 'export'])->name('petty-cash.export')->middleware('access:گزارش تنخواه');
    Route::resource('personel-activity', PersonelActivityController::class)->middleware('access:گزارش اقدامات پرسنل');
    Route::get('personel-activity/{user_id}/show-inboxes/{from?}/{to?}', [PersonelActivityController::class, 'showInboxes'])->name('personel-activity.showInboxes')->middleware('access:گزارش اقدامات پرسنل');
    Route::get('personel-activity/{user_id}/show-dones/{from?}/{to?}', [PersonelActivityController::class, 'showDones'])->name('personel-activity.showDones')->middleware('access:گزارش اقدامات پرسنل');

    Route::get('daily-report', [DailyReportController::class, 'index'])->name('daily-report.index')->middleware('access:گزارش روزانه');
    Route::get('daily-report/reminder-summary', [DailyReportReminderSummaryController::class, 'index'])->name('daily-report.reminder-summary')->middleware('access:گزارش جرایم پیامک ها');
    Route::get('daily-report/reminder-summary/export', [DailyReportReminderSummaryController::class, 'export'])->name('daily-report.reminder-summary.export')->middleware('access:گزارش جرایم پیامک ها');
    Route::get('rewards-penalties', [RewardPenaltyController::class, 'index'])->name('rewards-penalties.index')->middleware('access:گزارش جرایم پیامک ها');
    Route::post('rewards-penalties', [RewardPenaltyController::class, 'store'])->name('rewards-penalties.store')->middleware('access:گزارش جرایم پیامک ها');
    Route::get('daily-report/{user_id}/show-internal/{from?}/{to?}', [DailyReportController::class, 'showInternal'])->name('daily-report.show-internal')->middleware('access:گزارش روزانه');
    Route::get('daily-report/{user_id}/show-external/{from?}/{to?}', [DailyReportController::class, 'showExternal'])->name('daily-report.show-external')->middleware('access:گزارش روزانه');
    Route::get('daily-report/{user_id}/show-mapa-center/{from?}/{to?}', [DailyReportController::class, 'showMapaCenter'])->name('daily-report.show-mapa-center')->middleware('access:گزارش روزانه');
    Route::get('daily-report/{user_id}/show-external-as-assistant/{from?}/{to?}', [DailyReportController::class, 'showExternalAsAssistant'])->name('daily-report.show-external-as-assistant')->middleware('access:گزارش روزانه');
    Route::get('daily-report/{user_id}/show-other-daily-report/{from?}/{to?}', [DailyReportController::class, 'showOtherDailyReport'])->name('daily-report.show-other-daily-report')->middleware('access:گزارش روزانه');

    Route::resource('creditor', CreditorReportController::class)->middleware('access:گزارش لیست طلبکاران');
    Route::get('creditor/{counterparty}/export', [CreditorReportController::class, 'export'])->name('creditor.export')->middleware('access:گزارش لیست طلبکاران');
    Route::get('creditor/{counterparty}/show-add-tasvie', [CreditorReportController::class, 'showAddTasvie'])->name('creditor.showAddTasvie')->middleware('access:گزارش لیست طلبکاران');
    Route::post('creditor/add-tasvie', [CreditorReportController::class, 'addTasvie'])->name('creditor.addTasvie')->middleware('access:گزارش لیست طلبکاران');
    Route::get('creditor/{counterparty}/show-add-talab', [CreditorReportController::class, 'showAddTalab'])->name('creditor.showAddTalab')->middleware('access:گزارش لیست طلبکاران');
    Route::post('creditor/add-talab', [CreditorReportController::class, 'addTalab'])->name('creditor.addTalab')->middleware('access:گزارش لیست طلبکاران');
    Route::delete('creditor/delete/{id}', [CreditorReportController::class, 'delete'])->name('creditor.delete')->middleware('access:گزارش لیست طلبکاران');

    Route::get('financial-transactions/user', [FinancialTransactionController::class, 'userIndex'])->name('financial-transactions.user')->middleware('access:گزارش دفتر معین');
    Route::get('financial-transactions/open-user-salary-advances/{counterparty}', [FinancialTransactionController::class, 'openUserSalaryAdvances'])->name('financial-transactions.openUserSalaryAdvances')->middleware('access:گزارش دفتر معین');
    Route::post('/financial-transactions/openUserSalaryAdvances/bulk', [FinancialTransactionController::class, 'openUserSalaryAdvancesBulk'])->name('financial-transactions.openUserSalaryAdvancesBulk');

    Route::get('financial-transactions/close-user-salary-advances/{counterparty}', [FinancialTransactionController::class, 'closeUserSalaryAdvances'])->name('financial-transactions.closeUserSalaryAdvances')->middleware('access:گزارش دفتر معین');
    Route::get('financial-transactions/user/export', [FinancialTransactionController::class, 'userExport'])->name('financial-transactions.user.export')->middleware('access:گزارش دفتر معین');
    Route::resource('financial-transactions', FinancialTransactionController::class)->middleware('access:گزارش دفتر معین');
    Route::get('financial-transactions/{counterparty}/show-add-credit', [FinancialTransactionController::class, 'showAddCredit'])->name('financial-transactions.showAddCredit')->middleware('access:گزارش دفتر معین');
    Route::get('financial-transactions/{counterparty?}/export', [FinancialTransactionController::class, 'export'])->name('financial-transactions.export')->middleware('access:گزارش دفتر معین');
    Route::post('financial-transactions/add-credit', [FinancialTransactionController::class, 'addCredit'])->name('financial-transactions.addCredit')->middleware('access:گزارش دفتر معین');
    Route::get('financial-transactions/{counterparty}/show-add-debit/{onlyAssignedUsers?}', [FinancialTransactionController::class, 'showAddDebit'])->name('financial-transactions.showAddDebit')->middleware('access:گزارش دفتر معین');
    Route::post('financial-transactions/add-debit', [FinancialTransactionController::class, 'addDebit'])->name('financial-transactions.addDebit')->middleware('access:گزارش دفتر معین');


    Route::name('consumable-parts.')
        ->prefix('consumable-parts')
        ->group(function () {

            Route::get('', [ConsumablePartController::class, 'index'])->name('index-root')->middleware('access:درخواست قطعات مصرفی');
            Route::get('index', [ConsumablePartController::class, 'index'])->name('index')->middleware('access:درخواست قطعات مصرفی');
            Route::get('create', [ConsumablePartController::class, 'create'])->name('create')->middleware('access:دریافت کالا از انبار');
            Route::post('store', [ConsumablePartController::class, 'store'])->name('store')->middleware('access:دریافت کالا از انبار');
            Route::get('buying-list-in', [ConsumablePartController::class, 'buyingListIn'])->name('buyingListIn')->middleware('access:مدیریت لیست خرید داخلی');
            Route::get('buying-list-out', [ConsumablePartController::class, 'buyingListOut'])->name('buyingListOut')->middleware('access:مدیریت لیست خرید خارجی');
            Route::get('report', [ConsumablePartController::class, 'report'])->name('report')->middleware('access:گزارش قطعات درخواستی از انبار');
            Route::get('report/export', [ConsumablePartController::class, 'export'])->name('report.export')->middleware('access:خروجی اکسل گزارش قطعات مصرفی');
            Route::get('export-requests', [ConsumablePartController::class, 'exportRequests'])->name('export-requests')->middleware('access:خروجی اکسل درخواست های قطعات مصرفی');
            Route::get('export-buying-in', [ConsumablePartController::class, 'exportBuyingIn'])->name('export-buying-in')->middleware('access:خروجی اکسل لیست خرید داخلی');
            Route::get('export-buying-out', [ConsumablePartController::class, 'exportBuyingOut'])->name('export-buying-out')->middleware('access:خروجی اکسل لیست خرید خارجی');
            Route::name('additional-info.')->prefix('additional-info/{consumablePart}')->group(function(){
                Route::get('show', [ConsumablePartAdditionalInfoController::class, 'show'])->name('show');
                Route::put('update', [ConsumablePartAdditionalInfoController::class, 'update'])->name('update');
            });
            Route::put('{consumablePart}/deliver', [ConsumablePartController::class, 'deliver'])->name('deliver')->middleware('access:درخواست قطعات مصرفی');
            Route::put('{consumablePart}/store-external-buying-info', [ConsumablePartController::class, 'storeExternalBuyingInfo'])->name('store-external-buying-info')->middleware('access:مدیریت لیست خرید خارجی');
            Route::get('{consumablePart}/delete', [ConsumablePartController::class, 'destroy'])->name('delete')->middleware('access:گزارش قطعات درخواستی از انبار');
            Route::get('{consumablePart}/edit', [ConsumablePartController::class, 'edit'])->name('edit')->middleware('access:ویرایش قطعات درخواستی از انبار');
            Route::put('{consumablePart}/update', [ConsumablePartController::class, 'update'])->name('update')->middleware('access:ویرایش قطعات درخواستی از انبار');
        });

    Route::name('consumable-part-history.')
        ->prefix('consumable-part-history')
        ->group(function () {
            Route::get('{consumablePartId}/show', [ConsumablePartStatusHistoryController::class, 'show'])->name('show');
        });

    Route::name('parts.')
        ->prefix('parts')
        ->group(function () {
            Route::get('{part}/edit', [PartController::class, 'edit'])->name('edit')->middleware('access:ویرایش قطعات پذیرش شده');
            Route::put('{part}/update', [PartController::class, 'update'])->name('update')->middleware('access:ویرایش قطعات پذیرش شده');
            Route::delete('report/{report}', [PartController::class, 'destroyReport'])->name('report.destroy')->middleware('access:حذف گزارش روزانه داخلی');
        });
});

Route::get('workflow-report/daily-report/send-reminder', [DailyReportController::class, 'sendReminder'])->middleware(['web'])->name('simpleWorkflowReport.daily-report.send-reminder');

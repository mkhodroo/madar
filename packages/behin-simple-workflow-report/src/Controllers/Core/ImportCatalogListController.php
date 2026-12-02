<?php

namespace Behin\SimpleWorkflowReport\Controllers\Core;

use App\Http\Controllers\Controller;
use BehinUserRoles\Models\User;
use Behin\SimpleWorkflow\Jobs\SendPushNotification;
use Behin\SimpleWorkflow\Models\Entities\Borrow_requests;
use Behin\SimpleWorkflowReport\Exports\BorrowRequestsExport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Morilog\Jalali\Jalalian;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Behin\SimpleWorkflow\Models\Entities\Catalog_list;

class ImportCatalogListController extends Controller
{
    public function index()
    {
        return view('SimpleWorkflowReportView::Core.BorrowRequest.import-catalog-list');
    }

    public function importCatalogListFromExcel(Request $request)
    {
        
        $file = $request->file('file');

        $rows = Excel::toArray([], $file)[0];

        // استخراج سرستون‌ها
        $headers = array_map(function ($header) {
            return strtoupper(trim(str_replace('*', '', $header)));
        }, array_shift($rows));

        // تبدیل هر ردیف به آرایه associative
        foreach ($rows  as $row) {
            $item = array_combine($headers, $row);
            $catalog = Catalog_list::updateOrCreate(
                [
                    'name' => $item['NAME'],
                    'description' => $item['DESCRIPTION'],
                    'number' => $item['NUMBER'],
                    'category' => $item['CATEGORIES'],
                    'model' => $item['MODEL'],
                ],
                [
                    'name' => $item['NAME'],
                    'description' => $item['DESCRIPTION'],
                    'number' => $item['NUMBER'],
                    'category' => $item['CATEGORIES'],
                    'model' => $item['MODEL'],
                ]
            );
        }
        return redirect()->back()->with('success', 'فایل اکسل ');
    }
}

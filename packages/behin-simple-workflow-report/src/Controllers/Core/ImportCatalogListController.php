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

    public function catalogIndex()
    {
        $catalogs = Catalog_list::query()->orderBy('name')->paginate(25);
        return view('SimpleWorkflowReportView::Core.BorrowRequest.catalog-list', compact('catalogs'));
    }

    public function editCatalog($catalogId)
    {
        $catalogs = Catalog_list::query()->orderBy('name')->paginate(25);
        $editing = Catalog_list::query()->findOrFail($catalogId);
        return view('SimpleWorkflowReportView::Core.BorrowRequest.catalog-list', compact('catalogs', 'editing'));
    }

    public function storeCatalog(Request $request)
    {
        $data = $this->validatedCatalog($request);
        $catalog = new Catalog_list();
        $catalog->forceFill($data)->save();

        return redirect()->route('simpleWorkflowReport.borrow-requests.catalog-list.index')->with('success', 'کاتالوگ با موفقیت ثبت شد.');
    }

    public function updateCatalog(Request $request, $catalogId)
    {
        $data = $this->validatedCatalog($request);
        $catalog = Catalog_list::query()->findOrFail($catalogId);
        $catalog->forceFill($data)->save();

        return redirect()->route('simpleWorkflowReport.borrow-requests.catalog-list.index')->with('success', 'کاتالوگ با موفقیت ویرایش شد.');
    }

    private function validatedCatalog(Request $request): array
    {
        return $request->validate([
            'case_id' => 'nullable|string|max:255',
            'case_number' => 'nullable|string|max:255',
            'number' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'categories' => 'nullable|string',
            'model' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
        ]);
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

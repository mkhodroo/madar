<?php

namespace Behin\SimpleWorkflowReport\Controllers\Core;

use App\Http\Controllers\Controller;
use Behin\SimpleWorkflow\Models\Entities\Map_catalog as MapCatalog;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MapImportController extends Controller
{
    public function importIndex()
    {
        return view('SimpleWorkflowReportView::Core.Map.import');
    }

    public function index()
    {
        $maps = MapCatalog::query()->orderBy('name')->paginate(25);
        return view('SimpleWorkflowReportView::Core.Map.index', compact('maps'));
    }

    public function edit($mapId)
    {
        $maps = MapCatalog::query()->orderBy('name')->paginate(25);
        $editing = MapCatalog::query()->findOrFail($mapId);
        return view('SimpleWorkflowReportView::Core.Map.index', compact('maps', 'editing'));
    }

    public function store(Request $request)
    {
        MapCatalog::create($this->validated($request));
        return redirect()->route('simpleWorkflowReport.maps.index')->with('success', 'نقشه با موفقیت ثبت شد.');
    }

    public function update(Request $request, $mapId)
    {
        MapCatalog::query()->findOrFail($mapId)->update($this->validated($request));
        return redirect()->route('simpleWorkflowReport.maps.index')->with('success', 'نقشه با موفقیت ویرایش شد.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls']);
        $sheets = Excel::toArray([], $request->file('file'));
        $rows = $sheets[0] ?? [];
        if (!$rows) {
            return back()->withErrors(['file' => 'فایل اکسل خالی است.']);
        }

        $headers = array_map(fn ($header) => mb_strtolower(trim(str_replace('*', '', (string) $header))), array_shift($rows));
        $nameColumn = array_search('name', $headers, true);
        $numberColumn = array_search('number', $headers, true);
        $descriptionColumn = array_search('description', $headers, true);
        if ($nameColumn === false) {
            return back()->withErrors(['file' => 'ستون name در فایل یافت نشد.']);
        }

        $count = 0;
        foreach ($rows as $row) {
            $name = trim((string) ($row[$nameColumn] ?? ''));
            if ($name === '') continue;
            MapCatalog::updateOrCreate(['name' => $name], [
                'number' => $numberColumn === false ? null : ($row[$numberColumn] ?? null),
                'description' => $descriptionColumn === false ? null : ($row[$descriptionColumn] ?? null),
            ]);
            $count++;
        }

        return redirect()->route('simpleWorkflowReport.maps.index')->with('success', "$count نقشه وارد شد.");
    }
}

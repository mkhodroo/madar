<?php

namespace Behin\SimpleWorkflowReport\Controllers\Core;

use Behin\SimpleWorkflow\Models\Entities\Assembly_products as AssemblyProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssemblyProductController extends Controller
{
    public function index(): View
    {
        return view('SimpleWorkflowReportView::Core.AssemblyProduct.index', [
            'products' => AssemblyProduct::with('parts')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('SimpleWorkflowReportView::Core.AssemblyProduct.edit', ['product' => new AssemblyProduct(), 'isEdit' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        DB::transaction(function () use ($data) {
            $product = AssemblyProduct::create(['name' => $data['name']]);
            $product->parts()->createMany($data['parts']);
        });

        return redirect()->route('simpleWorkflowReport.assembly-products.index')->with('success', 'محصول مونتاژی ثبت شد.');
    }

    public function edit(AssemblyProduct $assembly_product): View
    {
        $assembly_product->load('parts');
        return view('SimpleWorkflowReportView::Core.AssemblyProduct.edit', ['product' => $assembly_product, 'isEdit' => true]);
    }

    public function update(Request $request, AssemblyProduct $assembly_product): RedirectResponse
    {
        $data = $this->validatedData($request, $assembly_product);
        DB::transaction(function () use ($data, $assembly_product) {
            $assembly_product->update(['name' => $data['name']]);
            $assembly_product->parts()->delete();
            $assembly_product->parts()->createMany($data['parts']);
        });

        return redirect()->route('simpleWorkflowReport.assembly-products.index')->with('success', 'تغییرات محصول مونتاژی ذخیره شد.');
    }

    public function destroy(AssemblyProduct $assembly_product): RedirectResponse
    {
        $assembly_product->delete();
        return redirect()->route('simpleWorkflowReport.assembly-products.index')->with('success', 'محصول مونتاژی حذف شد.');
    }

    private function validatedData(Request $request, ?AssemblyProduct $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('wf_entity_assembly_products', 'name')->ignore($product?->id)],
            'parts' => ['required', 'array', 'min:1'],
            'parts.*.part_name' => ['required', 'string', 'max:255'],
            'parts.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'name.required' => 'نام محصول را وارد کنید.',
            'name.unique' => 'این نام محصول قبلاً ثبت شده است.',
            'parts.required' => 'حداقل یک قطعه اضافه کنید.',
            'parts.*.part_name.required' => 'نام قطعه را وارد کنید.',
            'parts.*.quantity.min' => 'تعداد هر قطعه باید حداقل یک باشد.',
        ]);
    }
}

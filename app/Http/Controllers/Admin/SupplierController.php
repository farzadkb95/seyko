<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        return view('admin.suppliers.index', ['suppliers' => Supplier::withCount('purchaseOrders')->orderBy('name')->paginate(20)]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'mobile' => fa_to_en($request->input('mobile')),
            'is_active' => $request->boolean('is_active'),
        ]);
        Supplier::create($request->validate($this->rules()));

        return back()->with('success', 'تأمین‌کننده ثبت شد.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->merge([
            'mobile' => fa_to_en($request->input('mobile')),
            'is_active' => $request->boolean('is_active'),
        ]);
        $supplier->update($request->validate($this->rules()));

        return back()->with('success', 'اطلاعات تأمین‌کننده ذخیره شد.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->purchaseOrders()->exists()) {
            return back()->withErrors(['supplier' => 'تأمین‌کننده‌ای که سابقه‌ی خرید دارد قابل حذف نیست؛ آن را غیرفعال کنید.']);
        }
        $supplier->delete();

        return back()->with('success', 'تأمین‌کننده حذف شد.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'contact_name' => ['nullable', 'string', 'max:100'],
            'mobile' => ['nullable', 'regex:/^09\d{9}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}

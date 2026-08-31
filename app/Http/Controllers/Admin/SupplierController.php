<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $data['header_title'] = 'Supplier List';
        
        $query = Supplier::orderBy('id', 'desc');

        if (!empty($request->id)) {
            $query->where('id', '=', $request->id);
        }
        if (!empty($request->supplier_name)) {
            $query->where('supplier_name', 'like', '%' . $request->supplier_name . '%');
        }
        if (!empty($request->supplier_telephone)) {
            $query->where('supplier_telephone', 'like', '%' . $request->supplier_telephone . '%');
        }
        if (!empty($request->supplier_address)) {
            $query->where('supplier_address', 'like', '%' . $request->supplier_address . '%');
        }
        if (!empty($request->created_at)) {
            $query->whereDate('created_at', '=', $request->created_at);
        }
        if (!empty($request->updated_at)) {
            $query->whereDate('updated_at', '=', $request->updated_at);
        }

        $data['suppliers'] = $query->paginate(10);

        return view('admin.supplier.list', $data);
    }

    public function create()
    {
        $data['header_title'] = 'Add New Supplier';
        return view('admin.supplier.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_name' => 'required',
        ]);

        Supplier::create($request->all());

        return redirect()->route('admin.supplier.list')->with('success', 'Supplier created successfully.');
    }

    public function edit($id)
    {
        $data['header_title'] = 'Edit Supplier';
        $data['supplier'] = Supplier::findOrFail($id);
        return view('admin.supplier.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'supplier_name' => 'required',
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());

        return redirect()->route('admin.supplier.list')->with('success', 'Supplier updated successfully.');
    }

    public function delete($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->back()->with('success', 'Supplier deleted successfully.');
    }

    public function pdfList(Request $request)
    {
        $query = Supplier::orderBy('id', 'desc');

        if (!empty($request->id)) {
            $query->where('id', '=', $request->id);
        }
        if (!empty($request->name_supplier)) {
            $query->where('name_supplier', 'like', '%' . $request->name_supplier . '%');
        }
        if (!empty($request->address)) {
            $query->where('address', 'like', '%' . $request->address . '%');
        }
        if (!empty($request->telefone)) {
            $query->where('telefone', 'like', '%' . $request->telefone . '%');
        }
        if (!empty($request->created_at)) {
            $query->whereDate('created_at', '=', $request->created_at);
        }
        if (!empty($request->updated_at)) {
            $query->whereDate('updated_at', '=', $request->updated_at);
        }

        $data['suppliers'] = $query->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pdf.supplier_list', $data);
        return $pdf->download('supplier_list.pdf');
    }

    public function pdfSingle($id)
    {
        $data['supplier'] = Supplier::findOrFail($id);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pdf.supplier_single', $data);
        return $pdf->download('supplier_'.$id.'.pdf');
    }

    public function bulkAction(Request $request)
    {
        if ($request->bulk_action == 'delete' && !empty($request->ids)) {
            Supplier::whereIn('id', $request->ids)->delete();
            return redirect()->back()->with('success', 'Selected suppliers deleted successfully.');
        }

        return redirect()->back()->with('error', 'Please select an action and at least one item.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $data['getRecord'] = Role::all();
        $data['header_title'] = 'Roles';
        return view('admin.role.list', $data);
    }

    public function create()
    {
        $data['permissions'] = Permission::all();
        $data['header_title'] = 'Add Role';
        return view('admin.role.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'nullable|array'
        ]);

        $role = Role::create(['name' => $request->name]);
        if($request->has('permissions')){
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('admin.role.list')->with('success', 'Role created successfully');
    }

    public function edit($id)
    {
        $data['role'] = Role::findOrFail($id);
        $data['permissions'] = Permission::all();
        $data['header_title'] = 'Edit Role';
        return view('admin.role.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:roles,name,'.$role->id,
            'permissions' => 'nullable|array'
        ]);

        $role->name = $request->name;
        $role->save();
        
        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('admin.role.list')->with('success', 'Role updated successfully');
    }

    public function delete($id)
    {
        $role = Role::findOrFail($id);
        if($role->name == 'Super Admin') {
            return redirect()->route('admin.role.list')->with('error', 'Cannot delete Super Admin role');
        }
        $role->delete();

        return redirect()->route('admin.role.list')->with('success', 'Role deleted successfully');
    }
}

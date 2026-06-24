<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RbacController extends Controller
{
    public function getRoles()
    {
        return response()->json([
            'success' => true,
            'data' => \App\Models\Role::with('permissions')->get()
        ]);
    }

    public function getPermissions()
    {
        return response()->json([
            'success' => true,
            'data' => \App\Models\Permission::all()
        ]);
    }

    public function assignPermission(Request $request, \App\Models\Role $role)
    {
        $request->validate([
            'permission_id' => 'required|exists:permissions,id'
        ]);

        $role->permissions()->syncWithoutDetaching([$request->permission_id]);

        return response()->json([
            'success' => true,
            'message' => 'Permission assigned successfully',
            'data' => $role->load('permissions')
        ]);
    }
}

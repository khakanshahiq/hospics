<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Validator;


class RoleController extends Controller
{
    
    public function index()
    {
        $roles = Role::all();
        return response()->json($roles, 200);
    }

    public function store(Request $request)
    {
      
        
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            ]);


        if ($validator->fails()) {
            return response()->json($validator->errors());
        }
        $role = Role::create([
            
            'name' => $request->name
        
        ]);
        
        return response()->json([
            'success'=>'role created successfull',
            'data'=>$role,
            ]
            
        
        );
    }

    public function show($id)
    {
        $role = Role::findOrFail($id);
        return response()->json($role, 200);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|unique:roles|max:255',
        ]);

        $role = Role::findOrFail($id);
        $role->update(['name' => $request->name]);
        return response()->json($role, 200);
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
        return response()->json(null, 204);
    }

}

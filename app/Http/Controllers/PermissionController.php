<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PermissionController extends Controller implements HasMiddleware
{
    //this method show on permission 

     public static function middleware()
    {
        return [
            new Middleware('permission:view permissions', ['only' => ['index']]),
            new Middleware('permission:create permissions', ['only' => ['create']]),
            new Middleware('permission:edit permissions', ['only' => ['edit']]),
            new Middleware('permission:delete permissions', ['only' => ['destroy']]),
        ];
    }
    public function index(){
        $permissions = Permission::orderBy("created_at","desc")->paginate(10);
         return view("permission.list",
        ["permissions"=>$permissions]);


    }

    //this method create on permission
    public function create(){
         return view("permission.create");


    }
     //this method store on permission 

     public function store(Request $request){
        $validator = Validator::make($request->all(), [
            "name"=> "required|unique:permissions|min:3",
        ]);
        if($validator->passes()){
            Permission::create(['name'=>$request->name]);
            return redirect()->route('permission.index')->with('success','permission create sucessfully');

        }
        else{
            return redirect()->back()->withInput()->withErrors($validator) ;
        }


     }
     //this method edit on permission 
     public function edit($id){
        $permission = Permission::findOrFail($id);
         return view("permission.edit",[
            "permission"=>$permission,
         ]);


     }
     //this method updated on permission 

     public function update($id, Request $request){
        $permission = Permission::findOrFail($id);

          $validator = Validator::make($request->all(), [
          'name' => 'required|min:3|unique:permissions,name,' . $id,

        ]);
        if($validator->passes()){
            $permission->name = $request->name;
            $permission->save();
            return redirect()->route('permission.index')->with('success','permission Updated sucessfully');

        }
        else{
            return redirect()->back()->withInput()->withErrors($validator) ;
        }


     }

     //this method delete on permission
     public function destroy(Request $request,){
        $id = $request->id;
        $permission = Permission::findOrFail($id);

        if($permission == null){
              Session()->flash('error','permission not found');
        return response()->json(['status'=> false]);
        }
        $permission->delete();
         Session()->flash('success','permission Deleted Sucessfully');
        return response()->json(['status'=> true]);
     }
}

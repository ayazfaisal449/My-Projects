<?php
namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PatientController extends Controller
{
    public function index()
    {
        $users = User::where('type','Patient')->with('patient')->get();
        return view('admin.patients.index',compact('users'));
    }
    public function updateStatus(Request $request, $id)
    {
        try{

            DB::beginTransaction();

            $patient = Patient::where('id',decrypt_id($id))->first();
            $patient->status = $request->status;
            $patient->save();

            DB::commit();

            return back()->with('success','Updated status successfully');

        } catch(\Exception $e){
            DB::rollBack();

            return back()->with('error',$e->getMessage());

        }



    }

}

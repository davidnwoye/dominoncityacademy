<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\dcastudent;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

// use Illuminate\Support\Facades\Validator;


class DCA extends Controller
{
    //
    function savedcastudent(Request $req){
        $r= Validator::make($req->all(), [
            'Date'=>'required',
            'Surname'=>'required',
            'Other_Name'=>'required',
            'Address'=>'required',
            'Reasons_for_attending_DCA'=>'required',
            'E_Mail'=>'required|email',
            'Phone_Number'=>'required',
            'Occupation'=>'required',
            'Gender'=>'required',
            'Marital_Status'=>'required',
            'Date_of_Birth'=>'required',
            'Born_Again'=>'required',
            'When'=>'required',
            'Water_Baptism'=>'required',
            'DCA_Class_Type'=>'required',
            'Next_of_Kin_Details'=>'required',
            'Church_Department'=>'required|array',
'Church_Department.*' => 'string',

        ]);
        if($r->fails()){
            return response()->json([
                'status'=>400,
                'errors'=>$r->errors(),
            ]);
        }else{

        $r= new dcastudent();
        $r->date=$req->Date;
        $r->surname=$req->Surname;

        $r->othername=$req->Other_Name;
        $r->address=$req->Address;
        $r->reason=$req->Reasons_for_attending_DCA;
        $r->email=$req->E_Mail;
        $r->phone=$req->Phone_Number;
        $r->occupation=$req->Occupation;
        $r->gender=$req->Gender;
        $r->marital=$req->Marital_Status;
        $r->dob=$req->Date_of_Birth;
        $r->bornAgain=$req->Born_Again;
        $r->when=$req->When;
        $r->baptism=$req->Water_Baptism;
        $r->classType=$req->DCA_Class_Type;
        $r->nextOfKin=$req->Next_of_Kin_Details;

        $departments = implode(',', $req->Church_Department);
        $r->department = $departments;
        // $r->department = json_encode($req->Church_Department);
        // $r->department=$req->Church_Department;
      

       
        $r->save();

        return response()->json([
            'status'=>200,
            'message'=>'Students information saved successfully',
        ]);
        }
    }
    function dcalogin(Request $req){
        if($req->username=='admin' &&  $req->password=='admin'){
            return view('dcabasic.dcabasic');
        }elseif($req->username=='admin' &&  $req->password=='admin'){
            return view('dcabasic.dcabasicadmin');

        }else{
            return back();
        }
    }
    function getdcastudent(Request $req){
          $t= DB::table('dcastudents')
  ->whereBetween('date', [$req->a1, $req->a2])->get();

  return response()->json([
    's'=>$t,
  ]);
    }
    function getdcanumber(Request $req){
                  $t= DB::table('dcastudents')->count();
                  return response()->json([
                    's'=>$t,
                  ]);

    }
    function deletedcastudent(Request $req, $id){
    $t= dcastudent::find($id);
    $t->delete();

    return response()->json([
        'message'=>'Info deleted successfully',
        
        ]);

    }
}

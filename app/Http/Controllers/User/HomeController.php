<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{

public function home()
{ 
    // ✅ Unique project_name per category
    $statusproject = DB::table('statusproject as sp')
        ->join('category_status as cs', 'sp.category_status_id', '=', 'cs.id')
        ->select('sp.*', 'cs.category_status')
        ->whereIn('sp.id', function($query) {
            $query->select(DB::raw('MIN(id)'))
                  ->from('statusproject')
                  ->groupBy('project_name', 'category_status_id'); // ✅ FIX
        })
        ->get();

    // ✅ City Projects (same as before)
    $cityProjects = DB::table('cityproject as cp')
        ->join(DB::raw('(SELECT MIN(id) as id FROM cityproject GROUP BY category_city_id) as t'), 'cp.id', '=', 't.id')
        ->leftJoin('category_city', 'cp.category_city_id', '=', 'category_city.id')
        ->select('cp.*', 'category_city.category_city as category_name')
        ->get();

    // ✅ Services
    $service = DB::table('services')->get();

    // ✅ Projects (unique category wise)
   $project = DB::table('projects as p')
    ->join(DB::raw('(SELECT MIN(id) as id FROM projects GROUP BY category_id) as t'), 'p.id', '=', 't.id')
    ->get();

    $scroller = DB::table('projects')
            ->select('image')
            ->distinct() 
            ->get();
      
    //    clients our //
      $clients = DB::table('clients')->get();     

   // total count
    $totalProjects = DB::table('statusproject')->count();

   $count = DB::table('statusproject')
            ->where('category_status_id', 1)
            ->count();

       $count2 = DB::table('statusproject')
            ->where('category_status_id', 2)
            ->count();      

      $count3 = DB::table('statusproject')
            ->where('category_status_id', 3)
            ->count();   




    return view('User.home', compact('project', 'service','cityProjects','statusproject','scroller','clients','totalProjects','count','count2','count3'));
}
    
public function About()
{
        $datas = DB::table('clients')->get();
        return view('User.About',compact('datas'));
    }
public function Gallery()
{
    $project = DB::table('projects')
        ->orderBy('id', 'desc')   // latest project pehle
        ->limit(12)               // sirf 12 project
        ->get();

    return view('User.Gallery', compact('project'));
}

public function GalleryProject($id)
{
     $project = DB::table('projects')->where('category_id', $id)->get();
    return view('User.GalleryProject',compact('project'));
}
    
public function Career()
{
        return view('User.Career');
    }
      
     public function Contact()
    {
        return view('User.Contact');
    }


public function GetContact(Request $request)
{
    $rules = [
        'name'    => 'required|string',
        'email' => 'required|email|unique:Enquiries,email',
        'phone' => 'required|digits:10',
        'message' => 'required|string',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $data = [
        'name'    => $request->name,
        'email'   => $request->email,
        'phone'   => $request->phone,
        'message' => $request->message,
    ];

    $result = DB::table('Enquiries')->insert($data);

    if ($result) {
        return redirect()->back()->with('success', 'Message sent successfully!');
    } else {
        return redirect()->back()->with('error', 'Something went wrong!');
    }
}
    

      public function Servay()
      {
        return view('User.Servay');
      }
         public function Architecture()
      {
        return view('User.Architecture');
      }
      public function Budget()
      {
        return view('User.Budget');
      }

       public function BuildingConstructio()
      {
        return view('User.BuildingConstructio');
      }
      public function Kitchen()
      {
        return view('User.Kitchen');
      }
 
      public function PMC()
      {
        return view('User.PMC');
      }
public function BuildingMaterials()
{
        return view('User.BuildingMaterials');
}
    
public function FalseCeiling()
{
        return view('User.FalseCeiling');
}

public function HomeLoan()
{
        return view('User.HomeLoan');
}

public function StructureDesign()
{
        return view('User.StructureDesign');
}

public function SitePlan()
{
     return view('User.SitePlan');
}

           public function InteriorDesign()
    {
        return view('User.InteriorDesign');
    }

public function FrontElevation()
{
    return view('User.FrontElevation');
}

public function DDesign()
{
        return view('User.DDesign');
}

public function Residential($id)
{
    $project = DB::table('projects')->where('category_id', $id)->get();
    return view('User.Residential', compact('project'));
}

public function cityproduct($id)
{
    $data = DB::table('cityproject')
        ->leftJoin('category_city', 'cityproject.category_city_id', '=', 'category_city.id')
        ->select('cityproject.*', 'category_city.category_city as category_name')
        ->where('cityproject.category_city_id', $id) // 👈 yaha filter lagao
        ->get();

    return view('User.cityproduct', compact('data'));
}

public function statusallprojects(Request $request)
{
    $projectName = urldecode($request->name);
    $statusId = $request->status;

    $allprojects = DB::table('statusproject')
        ->where('project_name', $projectName)
        ->where('category_status_id', $statusId)
        ->get();

    return view('User.statusallprojects', compact('allprojects'));
}
    

public function UserEmail(Request $request)
{
    $rules = [
        'email' => 'required|email|unique:useremail,email',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => $validator->errors()->first()
        ]);
    }

    DB::table('useremail')->insert([
        'email' => $request->email,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Email submitted successfully!'
    ]);
}


}

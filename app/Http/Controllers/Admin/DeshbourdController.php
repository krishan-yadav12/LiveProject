<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class DeshbourdController extends Controller
{

    public function Deshbourd()
    {
        $inquiredy = DB::table('Enquiries')->get();
        return view('Admin.Deshbourd',compact('inquiredy'));
    }

public function Enquiries($id)
{
    $delete = DB::table('Enquiries')->where('id',$id)->delete();
    return redirect()->back();
}    

public function Login()
{
    return view('Admin.Login');
}

public function GetLogin(Request $request)
{
    $rules = [
        'email'    => 'required|email',
        'password' => 'required|min:6',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json([
            'status_code' => 2,
            'message' => $validator->errors()->first()
        ]);
    }

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {

        $user = Auth::user();

        if ($user->user_type == 1) {

         
            return response()->json([
                'status_code' => 1,
                'message' => 'Login Successful',
                'redirect_url' => route('Admin.Deshbourd')
            ]);

        } else {
            Auth::logout();

            return response()->json([
                'status_code' => 0,
                'message' => 'Access Denied'
            ]);
        }
    }

    return response()->json([
        'status_code' => 2,
        'message' => 'Invalid Credentials'
    ]);

    
}


    public function Service()
    {
        $services = DB::table('services')->get();
        return view('Admin.Service', compact('services'));
    }
    

    public function GetService(Request $request)
    {
 
    // ✅ Rules
    $rules = [
        'image'      => 'required|image|mimes:jpg,jpeg,png,webp',
        'title'      => 'required|string|max:255',
        'oneline'    => 'required|string|max:255',
        'twoline'    => 'nullable|string|max:255',
        'threeline'  => 'nullable|string|max:255',
        'fourline'   => 'nullable|string|max:255',
        'fiveline'   => 'nullable|string|max:255',
        'sixline'    => 'nullable|string|max:255',
        'sevenline'  => 'nullable|string|max:255',
    ];

    // ✅ Validation
    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json([
            'message' => $validator->errors()->first()
        ]);
        // ya agar page reload chahiye:
        // return redirect()->back()->withErrors($validator)->withInput();
    }

    // ✅ Image Upload
    if ($request->hasFile('image')) {

        $img = $request->file('image');
        $photo = 'service_' . time() . '.' . $img->getClientOriginalExtension();
        $img->move(public_path('uploads/services'), $photo);

        $imgLink = 'uploads/services/' . $photo;
    }

    // ✅ Data Array
    $data = [
        'image'      => $imgLink,
        'title'      => $request->title,
        'oneline'    => $request->oneline,
        'twoline'    => $request->twoline,
        'threeline'  => $request->threeline,
        'fourline'   => $request->fourline,
        'fiveline'   => $request->fiveline,
        'sixline'    => $request->sixline,
        'sevenline'  => $request->sevenline,
  
    ];

    // ✅ Insert
    $result = DB::table('services')->insert($data);

    if ($result) {
        return redirect()->route('Admin.Service')
            ->with('success', 'Service added successfully');
    }
}




   public function Project()
 {
        $category = DB::table('category')->get();
     

$project = DB::table('projects')
    ->join('category','projects.category_id', '=','category.id')
    ->select(
      'projects.*',
      'category.category as category_name',
    )
    ->get();
   return view('Admin.Project',compact('project','category'));

  
    }

public function GetProject(Request $request)
{
    $rules = [
        'image'           => 'required|image|mimes:jpg,jpeg,png,webp',
        'project_name'    => 'required|string|max:255',
        'city'            => 'required|string|max:255',
        'status'          => 'required|string|max:255',
        'category_id'     => 'required',
        'project_details' => 'required|string|max:500',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // ✅ default value (IMPORTANT FIX)
    $imgLink = null;

    // ✅ Image Upload
    if ($request->hasFile('image')) {

        $img = $request->file('image');
        $photo = 'project_' . time() . '.' . $img->getClientOriginalExtension();

        $img->move(public_path('uploads/projects'), $photo);

        $imgLink = 'uploads/projects/' . $photo;
    }

    // ✅ Insert data
    DB::table('projects')->insert([
        'image'           => $imgLink,
        'project_name'    => $request->project_name,
        'city'            => $request->city,
        'status'          => $request->status,
        'category_id'     => $request->category_id,
        'project_details' => $request->project_details,
    ]);

    return redirect()->back()->with('success', 'Project added successfully');
}



public function category()
 {
     $category = DB::table('category')->get();
    return view('Admin.category', compact('category'));
 }


public function Getcategory(Request $request)
{
        $rules = [
       
         'category'=> 'required|unique:category',

      ];
            $validator = Validator::make($request->all(), $rules);

      if($validator->fails()){
            return response()->json(['status_code' =>2, 'message' => $validator->errors()->first()]);
      }
            $data = [
      
                'category'=>$request->category,
                'created_at' => now(),
                'updated_at' => now(),
       ];

          $result = DB::table('category')->insert($data);

      if($result > 0){
       return response()->json(['status_code' => 1,'message' => 'Category Add Successful']);
      }else{
          return response()->json(['status_code' => 0, 'message' => ' Category Add Some Errors']);
      }
}


public function DeleteProject($id)
{
    $delete = DB::table('projects')->where('id', $id)->delete();
    return redirect()->back();
}

public function CityProject()
{
    $projects = DB::table('cityproject')
        ->join('category_city', 'cityproject.category_city_id', '=', 'category_city.id')
        ->select(
            'cityproject.*',
            'category_city.category_city as category_name'
        )
        ->get();

    $city_category = DB::table('category_city')->orderBy('category_city','ASC')->get();

    return view('Admin.CityProject', compact('projects','city_category'));
}

public function CityCategory()
{
    $city_category = DB::table('category_city')->get();
    return view('Admin.CityCategory',compact('city_category'));
}

public function Getcitycategory(Request $request)
{
        $rules = [
       
         'category_city'=> 'required|unique:category_city',

      ];
            $validator = Validator::make($request->all(), $rules);

      if($validator->fails()){
            return response()->json(['status_code' =>2, 'message' => $validator->errors()->first()]);
      }
            $data = [
      
                'category_city'=>$request->category_city,
                'created_at' => now(),
                'updated_at' => now(),
       ];

          $result = DB::table('category_city')->insert($data);

      if($result > 0){
       return response()->json(['status_code' => 1,'message' => 'City Add Successful']);
      }else{
          return response()->json(['status_code' => 0, 'message' => ' Category Add Some Errors']);
      }
}



public function Deletecitycategory($id)
{
    
    $deletes = DB::table('category_city')->where('id', $id)->delete();
    return redirect()->back();
}


   public function GetCityProject (Request $request)
{
    $rules = [
        'image'             => 'required|image|mimes:jpg,jpeg,png,webp',
        'project_name'      => 'required|string',
        'category_city_id'  => 'required|string',
        'city'            => 'required|string|max:255',
        'status'          => 'required|string|max:255',
        'project_details'   => 'required|string|max:500',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // ✅ Image Upload
    if ($request->hasFile('image')) {

        $img = $request->file('image');
        $photo = 'project_' . time() . '.' . $img->getClientOriginalExtension();

        $img->move(public_path('uploads/projects'), $photo);

        $imgLink = 'uploads/projects/' . $photo; // ✅ string path
    }

    // ✅ Insert data (NO object assignment)
    $data = [
        'image'           => $imgLink, // ✅ correct
        'project_name'    =>$request->project_name,
         'city'    =>$request->city,
         'status'    =>$request->status,
        'category_city_id'     =>$request->category_city_id,
        'project_details' => $request->project_details,
    ];

    DB::table('cityproject')->insert($data);

    return redirect()->back()->with('success', 'Project added successfully');
}



public function DeleteCityProject($id)
{
    $delete = DB::table('cityproject')->where('id', $id)->delete();
    return redirect()->back();
}

public function DeleteCategory($id)
{
    $delete = DB::table('category')->where('id', $id)->delete();
    return redirect()->back();
}



public function StatusCategory ()
{
    $StatusCategory = DB::table('category_status')->get();
    return view('Admin.StatusCategory',compact('StatusCategory'));
}



public function GetStatusCategory (Request $request)
{
        $rules = [
       
         'category_status'=> 'required|unique:category_status',

      ];
            $validator = Validator::make($request->all(), $rules);

      if($validator->fails()){
            return response()->json(['status_code' =>2, 'message' => $validator->errors()->first()]);
      }
            $data = [
      
                'category_status'=>$request->category_status,
                'created_at' => now(),
                'updated_at' => now(),
       ];

          $result = DB::table('category_status')->insert($data);

      if($result > 0){
       return response()->json(['status_code' => 1,'message' => 'City Add Successful']);
      }else{
          return response()->json(['status_code' => 0, 'message' => ' Category Add Some Errors']);
      }
}


public function StatusProject()
{
   $statusproject = DB::table('statusproject')
    ->join('category_status', 'statusproject.category_status_id', '=', 'category_status.id')
    ->select(
        'statusproject.*',
        'category_status.category_status'
    )
    ->get();
    $status_category = DB::table('category_status')->get();
    return view('Admin.StatusProject',compact('status_category','statusproject'));
}


   public function GetStatusProject (Request $request)
{
    $rules = [
        'image'             => 'required|image|mimes:jpg,jpeg,png,webp',
        'project_name'      => 'required|string',
        'city'              =>         'required|string',
        'category_status_id'  => 'required|string',
        'project_details'   => 'required|string|max:500',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // ✅ Image Upload
    if ($request->hasFile('image')) {

        $img = $request->file('image');
        $photo = 'project_' . time() . '.' . $img->getClientOriginalExtension();

        $img->move(public_path('uploads/projects'), $photo);

        $imgLink = 'uploads/projects/' . $photo; // ✅ string path
    }

    // ✅ Insert data (NO object assignment)
    $data = [
        'image'           => $imgLink, // ✅ correct
        'project_name'    =>$request->project_name,
        'city'    =>$request->city,
        'category_status_id'     =>$request->category_status_id,
        'project_details' => $request->project_details,
    ];

    DB::table('statusproject')->insert($data);

    return redirect()->back()->with('success', 'Project added successfully');
}

public function DeleteStatus($id)
{
    $delete = DB::table('statusproject')->where('id',$id)->delete();
    return redirect()->back();
}

public function DeleteService($id)
{
    $delete = DB::table('services')->where('id',$id)->delete();
    return redirect()->back();
}


public function EditService($id)
{
    $Edit = DB::table('services')->where('id',$id)->first();
    return view('Admin.EditService', compact('Edit'));
}



public function UpdateService(Request $request)
{
    // ✅ Validation Rules (image optional here)
    $rules = [
        'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp',
        'title'      => 'required|string|max:255',
        'oneline'    => 'required|string|max:255',
        'twoline'    => 'nullable|string|max:255',
        'threeline'  => 'nullable|string|max:255',
        'fourline'   => 'nullable|string|max:255',
        'fiveline'   => 'nullable|string|max:255',
        'sixline'    => 'nullable|string|max:255',
        'sevenline'  => 'nullable|string|max:255',
    ];

    $validator = Validator::make($request->all(), $rules);

   if($validator->fails()){
            return response()->json(['status_code' =>2, 'message' => $validator->errors()->first()]);
      }

    // ✅ Old Data
    $service = DB::table('services')->where('id', $request->id)->first();

    // ✅ Image Upload (if new image selected)
    if ($request->hasFile('image')) {

        // old image delete (optional but recommended)
        if ($service->image && file_exists(public_path($service->image))) {
            unlink(public_path($service->image));
        }

        $img = $request->file('image');
        $photo = 'service_' . time() . '.' . $img->getClientOriginalExtension();
        $img->move(public_path('uploads/services'), $photo);

        $imgLink = 'uploads/services/' . $photo;
    } else {
        $imgLink = $service->image; // old image keep
    }

    // ✅ Update Data
    $data = [
        'image'      => $imgLink,
        'title'      => $request->title,
        'oneline'    => $request->oneline,
        'twoline'    => $request->twoline,
        'threeline'  => $request->threeline,
        'fourline'   => $request->fourline,
        'fiveline'   => $request->fiveline,
        'sixline'    => $request->sixline,
        'sevenline'  => $request->sevenline,
    ];

    // ✅ Update Query
    $update = DB::table('services')
        ->where('id', $request->id)
        ->update($data);

if ($update >0) {
    return response()->json(['status_code' => 1, 'message' => 'SubCategory Updated Successfully', 'redirect_url' => route('Admin.Subcategory') ]); // 👈 ye add karo
} else {
    return response()->json([
        'status_code' => 0,
        'message' => 'Something went wrong'
    ]);

      $service = DB::table('services')->where('id', $request->id)->first();
}
}


public function Clients()
{
    $data = DB::table('clients')->get();
    return view('Admin.Clients',compact('data'));
}




public function GetClients(Request $request)
{
    // ✅ Validation
    $request->validate([
        'client_image'  => 'required|image|mimes:jpg,jpeg,png,webp',
        'project_image' => 'required|image|mimes:jpg,jpeg,png,webp',
        'client_name'   => 'required|string|max:255',
        'project_name'  => 'required|string|max:255',
        'address'       => 'required|string',
    ]);

    // ✅ Upload Client Image
    $clientImage = null;
    if ($request->hasFile('client_image')) {
        $file = $request->file('client_image');
        $clientImage = 'client_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/clients'), $clientImage);
    }

    // ✅ Upload Project Image
    $projectImage = null;
    if ($request->hasFile('project_image')) {
        $file = $request->file('project_image');
        $projectImage = 'project_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/projects'), $projectImage);
    }

    // ✅ Insert Data
    DB::table('clients')->insert([
        'client_image'  => $clientImage,
        'project_image' => $projectImage,
        'client_name'   => $request->client_name,
        'project_name'  => $request->project_name,
        'address'       => $request->address,
        'created_at'    => now(),
        'updated_at'    => now(),
    ]);

    // ✅ Redirect Back
    return redirect()->back()->with('success', 'Client Added Successfully!');
}


public function Logout()
{
    Auth::logout();
    return redirect()->route('Admin.Login');
}

public function DeleteClients($id)
{
    $delete = DB::table('clients')->where('id',$id)->delete();
    return redirect()->back();
}

public function ProjectEdit($id)
{

   $category = DB::table('category')->get();
    $Edit = DB::table('projects')->where('id',$id)->first();
    return view('Admin.ProjectEdit', compact('Edit','category'));

}



public function NowUpdateProduct(Request $request)
{
    // ✅ Updated Validation (categories table ki jagah projects table ke hisaab se)
    $rules = [
        'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'project_name'    => 'nullable|string|max:255',
        'category_id'     => 'nullable', 
        'status'     => 'nullable|string', 
        'city'     => 'nullable|string',  // ← Yeh line error de rahi thi
        'project_details' => 'nullable|string|max:500',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // ✅ Old Data Get
    $oldData = DB::table('projects')->where('id', $request->id)->first();

    if (!$oldData) {
        return redirect()->back()->with('error', 'Project not found!');
    }

    // ✅ Image Upload / Retain
    if ($request->hasFile('image')) {
        $img = $request->file('image');
        $photo = 'project_' . time() . '.' . $img->getClientOriginalExtension();
        $img->move(public_path('uploads/projects'), $photo);

        $imgLink = 'uploads/projects/' . $photo;

        // Delete old image if exists
        if ($oldData->image && file_exists(public_path($oldData->image))) {
            unlink(public_path($oldData->image));
        }
    } else {
        $imgLink = $oldData->image;
    }

    // ✅ Update Data
    DB::table('projects')->where('id', $request->id)->update([
        'image'           => $imgLink,
        'project_name'    => $request->project_name,
        'category_id'     => $request->category_id,
        'city'     => $request->city,
         'status'     => $request->status,
        'project_details' => $request->project_details,
    ]);

    return redirect()->route('Admin.Project')
                     ->with('success', 'Your project has been updated successfully!');
}



public function EditCityProject($id)
{
      $category = DB::table('category')->get();
     $Edit = DB::table('cityproject')->where('id',$id)->first();
    return view('Admin.EditCityProject', compact('Edit','category'));
}


public function NowUpdateCityProject(Request $request)
{
    // ✅ Validation
    $validator = Validator::make($request->all(), [
        'id' => 'required|exists:cityproject,id',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        'project_name' => 'required|string|max:255',
         'city' => 'required|string|max:255',
          'status' => 'required|string|max:255',
        'project_details' => 'required|string',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // ✅ Get old data
    $project = DB::table('cityproject')->where('id', $request->id)->first();

    // ✅ Default old image
    $imageName = $project->image;

    // ✅ Image Upload
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $imageName = 'uploads/projects/project_' . time() . '.' . $file->getClientOriginalExtension();
        
        $file->move(public_path('uploads/projects'), $imageName);

        // ✅ Delete old image
        if ($project->image && file_exists(public_path($project->image))) {
            unlink(public_path($project->image));
        }
    }

    // ✅ Update Data
    DB::table('cityproject')->where('id', $request->id)->update([
        'image' => $imageName,
        'project_name' => $request->project_name,
        'city' => $request->city,
        'status' => $request->status,
        'project_details' => $request->project_details,
        'updated_at' => now(), // optional but recommended
    ]);

    return redirect()->route('Admin.CityProject')
                     ->with('success', 'Project updated successfully!');
}




public function EditStatusProject($id)
{
        
     $Edit = DB::table('statusproject')->where('id',$id)->first();
    return view('Admin.EditStatusProject', compact('Edit'));
}

public function UpdateStatusProject(Request $request)
{
    // ✅ Validation
    $validator = Validator::make($request->all(), [
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        'project_name' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'project_details' => 'required|string',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // ✅ Get old data
    $project = DB::table('statusproject')->where('id', $request->id)->first();

    // ✅ Image Upload
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $imageName = 'uploads/projects/project_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/projects'), $imageName);

        // ✅ Delete old image
        if ($project->image && file_exists(public_path($project->image))) {
            unlink(public_path($project->image));
        }
    } else {
        $imageName = $project->image;
    }

    // ✅ Update Data (IMPORTANT: correct table + column)
    DB::table('statusproject')->where('id', $request->id)->update([
        'image' => $imageName,
        'project_name' => $request->project_name,
        'city'=>$request->city,
        'project_details' => $request->project_details,
    ]);

        return redirect()->route('Admin.StatusProject')
                     ->with('success', 'Your project has been updated successfully!');
}

}


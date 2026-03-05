<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobType;
use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AccountController extends Controller
{
    //
    public function registration()
    {
        return view("front.account.registration");
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name"=> "required",
            "email"=> "required|email",
            "password"=> "required|min:5|same:confirm_password",
            "confirm_password"=>"required"
        ]);
        if ($validator->passes())
        {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->save();
            session()->flash("success","Đăng kí thành công");
            return response()->json([
                "status"=>true,
                "errors"=>[]
            ]);
        }
        else
        {
            return response()->json([
                "status"=>false,
                "errors"=>$validator->errors()
            ]);
        }        
    }
    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
           
            "email"=> "required|email",
            "password"=> "required",
            
        ]);
        if ($validator->passes())
        {
            if(Auth::attempt(["email"=>$request->email,"password"=>$request->password]))
            {
                return redirect()->route('account.profile');
            }
            else
            {
                return redirect()->route('account.login')->with('error','Email/Pass ko đúng');
            }        
        } 
        else
        {
            return redirect()->route('account.login')->withErrors($validator)
            ->withInput($request->only('email'));
        }       
    }
    public function profile()
    {
        $id = Auth::user()->id;
        $user = User::where('id',$id)->first();
        return view("front.account.profile",['user'=>$user]);
    }
    public function updateProfile(Request $request)
    {
        $id = Auth::user()->id;
        $validator = Validator::make($request->all(), [
              'name'=>'required|min:5|max:20',
              'email'=>'required|email|unique:users,email,'.$id.',id'  
        ]);
        if ($validator->passes())
        {
            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->designation = $request->designation;
            $user->mobile = $request->mobile;
            $user->save();
             session()->flash("success","Cập nhật hồ sơ thành công");
            return response()->json([
                "status"=>true,
                "errors"=>[]
            ]);
        }
        else
        {
             return response()->json([
                "status"=>false,
                "errors"=>$validator->errors()
            ]);
        }        

    }
    public function updateProfilePic(Request $request)
    {
        $id = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            "image"=> "required|image",
        ]);
        if ($validator->passes())
        {
            $image = $request->file("image");
            $ext = $image->getClientOriginalExtension();
            $imageName = $id.'-'.time() .'.'.$ext;
            $image->move(public_path('/profile_pic'), $imageName);
            User::where('id', $id)->update(['image'=>$imageName]);
            session()->flash('success','Cập nhật ảnh thành công');
           return response()->json([
                "status"=>true,
                "errors"=>[]
            ]);
        }
        else
        {
            return response()->json([
                "status"=>false,
                "errors"=>$validator->errors()
            ]);
        }        
    }
    public function login()
    {
        return view("front.account.login");
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('account.login');
    }
    public function createJob()
    {
        $categories = Category::orderBy('name','asc')->where("status",1)->get();
        $jobTypes = JobType::orderBy('name','asc')->where("status",1)->get();
        return view("front.account.job.create",
        ['categories'=>$categories,'jobTypes'=>$jobTypes]);
    }
    public function saveJob(Request $request)
    {
        $rules = [
            'title'=> 'required|min:5|max:200',
            'category'=> 'required',
            'jobType'=> 'required',
            'vacancy'=> 'required|integer',
            'location'=> 'required|max:50',
            'description'=> 'required',
            'experience'=> 'required',
            'company_name'=> 'required|min:3|max:75',
        ] ;
        $validator = Validator::make($request->all(), $rules);
        if ($validator->passes())
        {
            $job = new Job();
            $job->title = $request->title;
            $job->user_id = Auth::user()->id;
            $job->category_id = $request->category;
            $job->job_type_id = $request->jobType;
            $job->vacancy = $request->vacancy;
            $job->salary = $request->salary;
            $job->description = $request->description;
            $job->location = $request->location;
            $job->benefits = $request->benefits;
            $job->responsibility = $request->responsibility;
            $job->qualifications = $request->qualifications;
            $job->experience = $request->experience;
            $job->keywords = $request->keywords;
            $job->company_name = $request->company_name;
            $job->company_location = $request->company_location;
            $job->company_website = $request->company_website;
            $job->save();
            session()->flash('success','Đăng công việc thành công');
             return response()->json([
                "status"=>true,
                "errors"=>[]
            ]);
        } 
        else
        {
             return response()->json([
                "status"=>false,
                "errors"=>$validator->errors()
            ]);
        }       
    }
    public function updateJob(Request $request, $id)
    {
        $rules = [
            'title'=> 'required|min:5|max:200',
            'category'=> 'required',
            'jobType'=> 'required',
            'vacancy'=> 'required|integer',
            'location'=> 'required|max:50',
            'description'=> 'required',
            'experience'=> 'required',
            'company_name'=> 'required|min:3|max:75',
        ] ;
        $validator = Validator::make($request->all(), $rules);
        if ($validator->passes())
        {
            $job =Job::find($id);
            $job->title = $request->title;
            $job->user_id = Auth::user()->id;
            $job->category_id = $request->category;
            $job->job_type_id = $request->jobType;
            $job->vacancy = $request->vacancy;
            $job->salary = $request->salary;
            $job->description = $request->description;
            $job->location = $request->location;
            $job->benefits = $request->benefits;
            $job->responsibility = $request->responsibility;
            $job->qualifications = $request->qualifications;
            $job->experience = $request->experience;
            $job->keywords = $request->keywords;
            $job->company_name = $request->company_name;
            $job->company_location = $request->company_location;
            $job->company_website = $request->company_website;
            $job->save();
            session()->flash('success','Cập nhật  công việc thành công');
             return response()->json([
                "status"=>true,
                "errors"=>[]
            ]);
        } 
        else
        {
             return response()->json([
                "status"=>false,
                "errors"=>$validator->errors()
            ]);
        }       
    }
    public function myJobs()
    {
        $jobs = Job::where('user_id', Auth::user()->id)->with('jobType')
        ->orderBy('created_at','desc')->paginate(5);
        return view("front.account.job.my-Jobs",["jobs"=>$jobs]);
    }
    public function editJob(Request $request, $id)
    {
        $categories = Category::orderBy('name','asc')->where("status",1)->get();
        $jobTypes = JobType::orderBy('name','asc')->where("status",1)->get();
        $job = Job::where(['user_id'=>Auth::user()->id,'id'=>$id])->first();
        if($job==null)
            abort(404);
        return view("front.account.job.edit",[
            'categories'=>$categories,'jobTypes'=>$jobTypes
            ,'job'=>$job]);
    }
    public function deleteJob(Request $request)
    {
        $job = Job::where(['user_id'=> Auth::user()->id,'id'=>$request->jobId])->first();
        if($job==null){
             session()->flash('error','Công việc đã đc xóa hoặc ko tìm thấy');
             return response()->json(['status'=>true]);
        }
           
        $job= Job::where('id', $request->jobId)->delete();
        session()->flash('success','Công việc đã được xóa thành công');
        return response()->json(['status'=>true]);
    }
    public function myJobApplications(Request $request)
    {
        $jobApplications = JobApplication::where('user_id',Auth::user()->id)
        ->with(["job","job.jobType"])->paginate(10);
        
        return view("front.account.job.my-job-application",["jobApplications"=>$jobApplications]);
    }
    public function removeJobs(Request $request)
    {
        $jobApplications=JobApplication::where(['id'=>$request->id,"user_id"=>Auth::user()->id])
        ->first();
        if($jobApplications==null){
            session()->flash("error","Công việc ứng tuyển ko tìm thấy");
            return response()->json(["status"=>false]);
        }
        JobApplication::find($request->id)->delete();
        session()->flash("success","Xóa công việc ứng tuyển thành công");
         return response()->json(["status"=>true]);
    }
    }
    
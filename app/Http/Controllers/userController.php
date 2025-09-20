<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;



class userController extends Controller
{
    public function registerPage(){
        return view('auth.Adminreg');
    }

    public function createUser(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->save();
        if ($user) {
            return "User registered successfully!";
        } else {
            return "User registration failed!";
        }
        
    }

    public function loginPage(){
        return view('auth.login');
    }

    public function login(Request $request){
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return redirect()->intended('dashboard');
        } else {
            return back()->withErrors([
                'email' => 'Sorry,Envilid Username or password',
            ]);
        }
    }

    public function dashboard(){
        $user = User::find(Auth::id());
        $postedBlogs = Blog::where('user_id',$user->id)->get();
        return view('auth.dashboard',compact('user'),compact('postedBlogs'));
    }


    public function newBlog($id){
        $author = User::find($id);
        return view("auth.newBlog",compact('author'));
    }


    public function postBlog(Request $request,$id)
     {
        $request->validate([
            'title'     => 'required|string|max:255',
            'shortdesc'    => 'required|string|max:255',
            'category'  => 'required|string|max:255',
            'image'     => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
            'content' => 'required|string'
        ]);
        // return [$request->title,$request->shortdesc,$request->category,$request->image,$request->content,$id];

        $blog = new Blog();
        $blog->title    = $request->title;
        $blog->shortdesc= $request->shortdesc;
        $blog->category = $request->category;
        $blog->content  =$request->content;
        $blog->user_id  = $id;     
        $filePath = $request->file('image')->store('blog_images', 'public');
        $blog->image = $filePath; 
        $saving = $blog->save();
        if($saving){
            return redirect('/dashboard');
        }else{
            return "Sorry, something went wrong";
        }
    }


    public function Allblogs(){
        $allblogs = Blog::all();
        $latestInserted = Blog::latest()->first();
        return view('welcome', compact('allblogs'),compact('latestInserted'));
    }

    public function specailBlog($id){
        $realBlog = Blog::find($id);
        return view('story',compact('realBlog'));
        
    
    }

    


}

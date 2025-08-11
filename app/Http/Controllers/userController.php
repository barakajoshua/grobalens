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

    public function postBlog(Request $request)
     {
        $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'required',
            'author'    => 'required|string|max:255',
            'category'  => 'required|string|max:255',
            'user_id'   => 'required|exists:users,id',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // 2. Create new Blog instance
        $blog = new Blog();
        $blog->title    = $request->title;
        $blog->content  = $request->content;
        $blog->author   = $request->author;
        $blog->category = $request->category;
        $blog->user_id  = $request->user_id;

        // 3. Handle image upload if exists
        if ($request->hasFile('image')) {
            // Store in storage/app/public/blog_images
            $filePath = $request->file('image')->store('blog_images', 'public');
            $blog->image = $filePath; // Save path in DB
        }

        // 4. Save to DB
        $blog->save();

        // 5. Redirect back with success
        return redirect()->back()->with('success', 'Blog post created successfully!');
    }


    public function Allblogs(){
        $allblogs = Blog::all();
        return view('welcome', compact('allblogs'));
    }


}

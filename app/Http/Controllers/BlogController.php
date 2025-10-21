<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Blog;
use App\Services\BlogService;
use Illuminate\Support\Facades\Cache;

class BlogController extends Controller
{
	protected $blogservice;
	public function __construct(BlogService $blogservice){
		$this->blogservice=$blogservice;		
	}
	
    function index(Request $req){
		$blogs=$this->blogservice->getallblog();		
		//return view('list-view',['blogs'=>$blogs]);
		
		// $page = request('page', 1); // current page (default 1)
		// $blogs = Cache::remember("blogs_page_{$page}", 60, function () {
			// return Blog::paginate(5);
		// });

		return view('list-view', ['blogs' => $blogs]);

	}
	
	
	function create(Request $req){ 	
		return view('add-blog');		
	}
	
	function edit(Request $req,$id){
		
		//$blogs=Blog::where('id',$req->id)->first();	
		$blogs=$this->blogservice->editBlog($req->id);
		return view('edit-blog',['blogs'=>$blogs]);
	}
	
	function update(Request $req){
		$validated = $req->validate([
			'title' => 'required',
			'body' => 'required',
		],[
			'title.required' => 'Please enter a title for your blog.',
			'body.required'  => 'The blog content field cannot be empty.',
		]);
		$data=['title'=>$req->title,'body'=>$req->body];
		//$blogs=Blog::where('id',$req->id)->update($data);	
		//$blogs=DB::table('blogs')->where('id',$req->id)->update($data);	
		$blogs=$this->blogservice->updateBlog($data,$req->id);
		return redirect('/')->with('success','Updated successfully');	
	}
	
	function store(Request $req){
		
		$validated = $req->validate([
			'title' => 'required',
			'body' => 'required',
		],[
			'title.required' => 'Please enter a title for your blog.',
			'body.required'  => 'The blog content field cannot be empty.',
		]);
		
		$data=['title'=>$req->title,'body'=>$req->body];		
		//$blogs=Blog::insert($data);	
		//$blogs=DB::table('blogs')->insert($data);
		$blogs=$this->blogservice->createBlog($data);
		return redirect('/')->with('success','Added successfully');
	}
	
	function destroy(Request $req,$id){		
		//$blogs=Blog::where('id',$req->id)->delete();
		//$blogs=DB::table('blogs')->where('id',$req->id)->delete();
		$blogs=$this->blogservice->deleteBlog($req->id);
		return redirect('/')->with('success','Deleted successfully');
	}
}

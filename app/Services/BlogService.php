<?php 
namespace App\Services;
use App\Models\Blog;

class BlogService{
	
	function createBlog($data){		
		return Blog::create($data);			
	}	
	
	function editBlog($id){
		return Blog::where('id',$id)->first();		
	}
	
	function updateBlog($data,$id){
		return Blog::where('id',$id)->update($data);
	}
	
	function deleteBlog($id){
		return Blog::where('id',$id)->delete();
	}	
	
	function getAllBlog(){
		return Blog::orderby('title','DESC')->paginate(5);
		//return Blog ::all();
	}		
}
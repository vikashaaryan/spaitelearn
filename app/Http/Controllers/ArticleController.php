<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Support\Facades\Validator;



class ArticleController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware('permission:view articles', ['only' => ['index']]),
            new Middleware('permission:create articles', ['only' => ['create']]),
            new Middleware('permission:edit articles', ['only' => ['edit']]),
            new Middleware('permission:delete articles', ['only' => ['destroy']]),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view("article.list",[
            "articles"=> $articles,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("article.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "title"=> "required|min:5",
            "author" => "required|min:3",
        ]);
        if ($validator->passes()){
            $article = new Article();
            $article->title = $request->title;
            $article->text = $request->text;
            $article->author = $request->author;
            $article->save();

            return redirect()->route("articles.index")->with("success","Article Create Sucessfully");
        }
        else{
            return redirect()->back()->withInput()->withErrors($validator);
        }
    }

    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::find($id);
        return view("article.edit",[
            "article"=> $article,
        ]);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $article = Article::find($id);

         $validator = Validator::make($request->all(), [
            "title"=> "required|min:5",
            "author" => "required|min:3",

        ]);
        if ($validator->passes()){
            $article->title = $request->title;
            $article->text = $request->text;
            $article->author = $request->author;
            $article->save();

            return redirect()->route("articles.index")->with("success","Article Updated Sucessfully");
        }
        else{
            return redirect()->back()->withInput()->withErrors($validator);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,)
    {
        $id = $request->id;
       $article = Article::findOrFail($id);

        if($article == null){
              Session()->flash('error','Article not found');
        return response()->json(['status'=> false]);
        }
        $article->delete();
         Session()->flash('success','Article Deleted Sucessfully');
        return response()->json(['status'=> true]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use App\Http\Requests\CreateArticleRequest;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::all();
    return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateArticleRequest $request)
    {
        Article::create($request->all());
return redirect()->back()->with('message', 'Complimenti! Articolo creato con successo!');
    }

  
    public function show(Article $article)
{
    return view('articles.show', compact('article'));
}

public function edit(Article $article)
{
    return view('articles.edit', compact('article'));
}


   public function update(Request $request, Article $article)
{
    $article->update($request->all());

    return redirect()->back()->with('message', 'Complimenti! Articolo aggiornato con successo!');
}


  public function destroy(Article $article)
{
    $article->delete();

    return redirect(route('articles.index'))->with('message', 'Articolo eliminato con successo!');
}
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Product;
class DemoController extends Controller
{
    function article(Request $request)
    {
     $article = Article::find(1);
     $article->content = '';
     $article->save();

     return $article;
    }
    function articles(Request $request)
    {
        $article = Article::all();
        return $article;
    }
    function product(Request $request){
        $product = Product::all();
        return $product;
    }



}

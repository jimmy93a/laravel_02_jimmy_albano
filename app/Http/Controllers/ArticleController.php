<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;




class ArticleController extends Controller
{
    public $arrayArticles = [
        ['id' => 1, 'title' => 'Articolo 1', 'content' => 'Contenuto dell\'articolo 1'],
        ['id' => 2, 'title' => 'Articolo 2', 'content' => 'Contenuto dell\'articolo 2'],
        ['id' => 3, 'title' => 'Articolo 3', 'content' => 'Contenuto dell\'articolo 3'],
        ['id' => 4, 'title' => 'Articolo 4', 'content' => 'Contenuto dell\'articolo 4']
];
       

public function aboutus(){
     return view('servizi', ['articoli' => $this->arrayArticles]);
}

public function articoloni($id){
    foreach($this->arrayArticles as $article){
        if ($article['id'] == $id){
            return view('articoli', ['articoli'=> $article]);
        }
    }
}



}
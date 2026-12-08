<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function(){
        return view('welcome');
    });

Route::get('/chi-siamo', function(){
        return view('chi-siamo');
    })->name('about-us');

Route::get('/servizi', function(){
$arrayArticles = [
        ['id' => 1, 'title' => 'Articolo 1', 'content' => 'Contenuto dell\'articolo 1'],
        ['id' => 2, 'title' => 'Articolo 2', 'content' => 'Contenuto dell\'articolo 2'],
        ['id' => 3, 'title' => 'Articolo 3', 'content' => 'Contenuto dell\'articolo 3'],
        ['id' => 4, 'title' => 'Articolo 4', 'content' => 'Contenuto dell\'articolo 4']
];
     return view('servizi', ['articoli' => $arrayArticles]);
})->name('services');

Route::get('/servizi/articoli/{id}', function($id){
    $arrayArticles = [
        ['id' => 1, 'title' => 'Articolo 1', 'content' => 'Contenuto dell\'articolo 1'],
        ['id' => 2, 'title' => 'Articolo 2', 'content' => 'Contenuto dell\'articolo 2'],
        ['id' => 3, 'title' => 'Articolo 3', 'content' => 'Contenuto dell\'articolo 3'],
        ['id' => 4, 'title' => 'Articolo 4', 'content' => 'Contenuto dell\'articolo 4']
];


    foreach($arrayArticles as $article){
        if ($article['id'] == $id){
            return view('articoli', ['articoli'=> $article]);
        }
    }
})->name('articoli');

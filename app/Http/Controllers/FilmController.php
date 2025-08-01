<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class FilmController extends Controller
{
    //
    public function index()
    {
        return view('film.index')
    } 

public function create()
    {
        return view ('film.create')
    } 
    public function show(Film $film)
    {
        return view ('film.show')
    } 
}

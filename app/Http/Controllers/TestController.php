<?php

namespace App\Http\Controllers;

class TestController extends Controller
{
    /**
     * Display the welcome page.
     */
    public function welcome()
    {
        return view('welcome');
    }

    /**
     * Display simple route example.
     */
    public function simpleRoute()
    {
        return 'This is Simple Route Example of ItSolutionStuff.com';
    }

    /**
     * Display index example.
     */
    public function index()
    {
        return view('index');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct()
    {
        // Ainda sem implementação
    }

    public function listing()
    {
        return view('tasks-list');
    }

    public function create()
    {
        // Ainda sem implementação
    }
}

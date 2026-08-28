<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function listing(Request $request)
    {
        $tasks = $request->user()->tasks;

        return view('task-list', ['tasks' => $tasks]);
    }

    public function create()
    {
        // Ainda sem implementação
    }
}

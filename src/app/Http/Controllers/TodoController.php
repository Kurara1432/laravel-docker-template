<?php

namespace App\Http\Controllers;

// 追加
use App\Todo;

use Illuminate\Http\Request;

class TodoController extends Controller
{
    // <ここから>
    public function index()
    {

        // 追加
        $todo = new Todo();
        $todos = $todo->all();
        dd($todos);

        return view('todo.index'); // 修正
    }
    // <ここまで>
}

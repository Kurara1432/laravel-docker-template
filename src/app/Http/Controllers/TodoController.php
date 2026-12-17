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

        return view('todo.index', ['todos' => $todos]); // 修正
    }
    // <ここまで>

    public function create()
    {
        // TODO: 第1引数を指定
        return view('todo.create'); // 追記
    }

}

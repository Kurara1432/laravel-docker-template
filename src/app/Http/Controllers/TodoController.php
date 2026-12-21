<?php

namespace App\Http\Controllers;

// 追加
use App\Todo;

use Illuminate\Http\Request; // 追記

class TodoController extends Controller
{
    
    // <ここから>
    public function index()
    {

        // 追加
        $todo = new Todo();
        $todos = $todo->all();

        return view('todo.index', ['todos' => $todos]); // 修正、blade内での変数名todosを$todosに代入
    }
    // <ここまで>

    public function create()
    {
        // TODO: 第1引数を指定
        return view('todo.create'); // 追記
    }

    public function store(Request $request)
    {
        $inputs = $request->all();
        // [
        //     'content' => '犯行予告など悪意のある投稿',
        //     'user_id' => '1',
        // ]

        $todo = new Todo();
        $todo->user_id = Auth::id(); // ログインしている攻撃者のユーザID：2を代入
        $todo->fill($inputs);
        // $todo->content = '犯行予告など悪意のある投稿';
        // $fillableで許可していないため被害者のユーザID：1は再代入されない
        $todo->save();

        return redirect()->route('todo.index');
    }

}

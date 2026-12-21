<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/todo', 'TodoController@index')->name('todo.index'); // ルートにニックネームつけてる？
Route::get('/todo/create', 'TodoController@create')->name('todo.create'); //ルートにニックネームつけてる？
Route::post('/todo', 'TodoController@store')->name('todo.store'); //送信方式の指定と、それに名義付け
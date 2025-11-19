<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest;
use App\Models\Todo;

use Illuminate\Http\Request;

class TodoController extends Controller
{
    //
    public function index()
    {
        $todos = todo::all();
        return view('index', compact('todos'));

    }
    public function store(TodoRequest $request)
    //通常の Illuminate\Http\Request の代わりに、バリデーションルールを定義したフォームリクエストクラスを使います。- このようにすると、TodoRequest に定義した rules() と messages() が自動的に適用され、バリデーションエラー時には自動的にリダイレクト＋エラーメッセージが表示されます.
    {
        $todo = $request->only(['content']);
        Todo::create($todo);
        // Todo::create([
        //     'content' => $request->input('content')
        // ]);
        return redirect('/')->with('message', 'Todoリストを作成しました');
    }
   
    public function update(TodoRequest $request)
    {
        $todo = $request->only(['content']);
        Todo::find($request->id)->update($todo);
        
        return redirect('/')->with('message', 'Todoリストを更新しました');

    }

    public function destroy(Request $request)
    {
        $todo = Todo::find($request->id)->delete();
        return redirect('/')->with('message', 'Todoリストを削除しました');

    }


}

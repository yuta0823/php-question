<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Answer;

use App\Models\Question;
use App\Models\User;

class QuestionsController extends Controller
{
    public function index()
    {
        $questions = Question::all();
        return view('questions.index', ['questions' => $questions]);
    }

    public function show(string $id)
    {
        // // idの値でメッセージを検索して取得
        $question = Question::findOrFail($id);
        $answers = Answer::where('question_id',$id)->get();
        return view('questions.show', [
        'question' => $question,
        'answers' => $answers,
        ]);

    }

    public function create()
    {
        $question = new Question;

        // メッセージ作成ビューを表示
        return view('questions.create', [
            'question' => $question,
        ]);
    }

    public function store(Request $request)
    {
        // バリデーション

        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required|max:500',
        ]);
        $request->user()->questions()->create([
            'content' => $request->content,
            'title' => $request->title,
        ]);
        //dd(Question::all());
        // トップページへリダイレクトさせる
        return redirect('/');
    }

    public function edit(string $id)
    {
        // idの値でメッセージを検索して取得
        $question = question::findOrFail($id);

        // メッセージ編集ビューでそれを表示
        return view('questions.edit', [
            'question' => $question,
        ]);
    }
    public function update(Request $request, string $id)
    {
        // idの値でメッセージを検索して取得
        $question = Question::findOrFail($id);
        // メッセージを更新
        $question->content = $request->content;
        $question->title = $request->title;
        $question->save();

        // トップページへリダイレクトさせる
        return redirect('/');
    }

    public function destroy($id)
    {
        // ログインユーザーが質問の投稿者かどうかを確認
        $question = Question::findOrFail($id);

        if (Auth::check() && Auth::user()->id === $question->user_id) {
            // 質問を削除
            $question->delete();


            return redirect()->route('questions.index');
        } else {
            return redirect()->route('questions.show', $id)->with('error', '削除権限がありません。');
        }
    }
}

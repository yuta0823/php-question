<?php

namespace App\Http\Controllers;
use App\Models\Answer;
use Illuminate\Http\Request;
use App\Models\Question;

class AnswersController extends Controller
{
    public function create($id)
    {
        $question = Question::findOrFail($id);
        return view('answers.create', [
            'question' => $question,
        ]);
    }


    public function store(Request $request,$questionId)
    {
        // バリデーション
        $request->validate([
            'content' => 'required|max:500',
        ]);
        $request->user()->answers()->create([
            'content' => $request->content,
            'question_id' => $questionId,
            'user_id' => $request->user()->id,
        ]);

        // トップページへリダイレクトさせる
        return redirect('/');
    }

    public function edit($id)
    {
        $answer = Answer::findOrFail($id);
        return view('answers.edit',[
            'answer' => $answer,
        ]);
    }

    // 更新処理
    public function update(Request $request, $id)
    {
        $answer = Answer::findOrFail($id);
        $answer->content = $request->input('content');
        $answer->save();
        $questionId = $answer->question_id;
        return redirect()->route('questions.show', $questionId)->with('success', '回答を更新しました。');
    }

    // 削除処理
    public function destroy($id)
    {
        $answer = Answer::findOrFail($id);
        $answer->delete();

        return redirect('/');
    }

}

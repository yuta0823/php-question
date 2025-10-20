@extends('layouts.app')

@section('content')

<!-- ここにページごとのコンテンツを書く -->
    <div class="prose ml-4">
        <h2 class="prose-lg">質問詳細ページ</h2>
    </div>

    <div class="prose ml-4">
        <p><strong>タイトル:</strong> {{ $question->title }}</p>
    </div>

    <div class="prose ml-4">
        <strong>質問内容:</strong>
        <p style="margin-top:0;">{{ $question->content }}</p>
    </div>

    <a href="{{ route('answers.create',$question->id) }}" class="btn">回答する</a>


    @if (Auth::check() && Auth::user()->id === $question->user_id)
        <a class="btn btn-neutral btn-outline" href="{{ route('questions.edit', $question->id) }}">この質問を編集</a>
    @endif
        <a class="btn btn-neutral btn-outline" href="{{ route('users.show', $question->user->id) }}">プロフィール</a>

    <!-- 質問投稿者だけに削除ボタンを表示 -->
    @if (Auth::check() && Auth::user()->id === $question->user_id)
    <form action="{{ route('questions.destroy', $question->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-error">削除</button>
    </form>
    @endif

    <div class="prose ml-4 mt-10">
        <h2>回答一覧</h2>
    </div>

    @if (isset($answers))
    @foreach ($answers as $answer)
        <div class="answer-item border p-4 mb-4 rounded shadow">
            <p><strong>名前:</strong> {{ $answer->user->name }}</p>
            <p class="mb-4"><strong>回答内容:</strong> {{ $answer->content }}</p>
            @if (Auth::check() && Auth::user()->id === $answer->user_id)
                <a href="{{ route('answers.edit', $answer->id) }}" class="btn btn-outline btn-sm">編集</a>
            @endif
        </div>
    @endforeach
    @endif

@endsection
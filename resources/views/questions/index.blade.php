@extends('layouts.app')

@section('content')
    @auth
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div class="prose ml-4 mb-4">
            <h2 class="prose-lg">Q&A一覧</h2>
        </div>
        <div>
            <a class="btn btn-neutral mb-4" href="{{ route('questions.create') }}">質問する</a>
        </div>
    </div>

    @if ($questions->isNotEmpty())
        @foreach ($questions as $question)
        <div class="question-item border p-4 mb-4 rounded shadow">
            <p><strong>名前:</strong> {{ $question->user->name }}</p>
            <p><strong>タイトル:</strong> <a class="link link-hover link-info" href="{{ route('questions.show', $question->id) }}">{{ $question->title }}</a></p>
            <p><strong>質問内容:</strong> {{ $question->content }}</p>
        </div>
        @endforeach
    @endif

    @else

    <div class="prose ml-4 mb-4">
        <h2 class="prose-lg">Q&A一覧</h2>
    </div>

    @if ($questions->isNotEmpty())
        @foreach ($questions as $question)
        <div class="question-item border p-4 mb-4 rounded shadow">
            <p><strong>名前:</strong> {{ $question->user->name }}</p>
            <p><strong>タイトル:</strong> <a class="link link-hover link-info" href="{{ route('questions.show', $question->id) }}">{{ $question->title }}</a></p>
            <p><strong>質問内容:</strong> {{ $question->content }}</p>
        </div>
        @endforeach
    @endif

    @endauth
@endsection
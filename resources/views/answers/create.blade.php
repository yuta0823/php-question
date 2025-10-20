@extends('layouts.app')

@section('content')

<!-- ここにページごとのコンテンツを書く -->
    <div class="prose ml-4">
        <h2 class="prose-lg">回答</h2>
        <p>タイトル:{{ $question->title }}</p>
        <p>質問内容:{{ $question->content }}</p>
    </div>
    <form action="{{ route('answers.store', $question->id) }}" method="POST" class="mt-4">
        @csrf
        <div class="form-group mt-4 ml-4">
            <label for="content">回答内容</label>
            <textarea name="content" id="content" class="border border-gray-300 w-full h-52" rows="20" ></textarea>
        </div>
        <div class="mt-4 ml-4">
            <button type="submit" class="btn btn-primary">投稿する</button>
        </div>
    </form>

@endsection
@extends('layouts.app')

@section('content')

<!-- ここにページごとのコンテンツを書く -->
    <div class="prose ml-4">
        <h2 class="prose-lg">回答</h2>
        <td>{{ $answer->content }}</td>
    </div>
    <form action="{{ route('answers.update', $answer->id) }}" method="POST" class="mt-4">
        @csrf
        @method('PUT')
        <div class="prose ml-4">
            <label for="content">回答内容</label>
            <textarea name="content" id="content" class="border border-gray-300 w-full h-52" rows="20" required></textarea>
        </div>
        <div class="prose ml-4">
            <button type="submit" class="btn btn-primary">更新する</button>
        </div>
    </form>
    <form action="{{ route('answers.destroy', $answer->id) }}" method="POST" class=mt-4>
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger prose ml-4" onclick="return confirm('本当に削除しますか？');">削除</button>
    </form>

@endsection
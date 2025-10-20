@extends('layouts.app')

@section('content')
    <div class="prose ml-4">
        <h2 class="prose-lg">質問</h2>
    </div>

    <div class="flex justify-center">
        <form method="POST" action="{{ route('questions.store') }}" class="w-1/2">
            @csrf

                <div class="my-4">
                    <label for="title" class="label">
                        <span class="label-text">タイトル:</span>
                    </label>
                    <input type="text" name="title" class="input input-bordered w-full">
                </div>

                <div class="my-4">
                    <label for="content" class="label">
                        <span class="label-text">質問内容:</span>
                    </label>
                    <textarea name="content" class="border border-gray-300 w-full h-52" rows="20"></textarea>
                </div>

            <button type="submit" class="btn btn-neutral btn-outline">投稿</button>
        </form>
    </div>

@endsection
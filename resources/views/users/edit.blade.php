@extends('layouts.app')

@section('content')
<div class="prose ml-4 mb-4">
        <h2 class="prose-lg">プロフィール編集</h2>
    </div>

<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="prose ml-4 mb-4">
        <label for="name" class="font-semibold text-black-600">名前：</label>
        <input type="text" id="name" name="name" value="{{$user->name}}" class="input input-bordered">
    </div>

    <div class="prose ml-4 mb-4">
        <label for="job" class="font-semibold text-black-600 prose">職業：</label>
        <input type="text" id="job" name="job" value="{{$user->job}}" class="input input-bordered">
    </div>
    <button type="submit" class="btn prose ml-4 mt-4">
    保存
    </button>

</form>


@endsection
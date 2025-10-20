@extends('layouts.app')

@section('content')
    <div class="prose ml-4 mb-4">
        <h2 class="prose-lg">プロフィール</h2>
    </div>
    <p class="prose ml-4 mb-4"><strong>名前:</strong> {{$user->name}}</p>
    <p class="prose ml-4"><strong>職業:</strong> {{$user->job}}</p>



@endsection
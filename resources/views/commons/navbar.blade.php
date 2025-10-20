<header class="mb-4">
    <nav class="navbar bg-neutral text-neutral-content">
        {{-- トップページへのリンク --}}
        <div class="flex-1">
            <h1><a class="btn btn-ghost text-xl" href="/">Questions</a></h1>
        </div>

        <div class="flex-none">
            @auth
                <a class="link link-hover" style="margin-right:10px;">{{ Auth::user()->name }}&#39;s profile</a>
                <a href="{{route('users.edit')}}" class="btn" style="margin-right:10px;">プロフィール作成</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn">ログアウト</button>
                </form>
            @else
                <a href="{{ route('register') }}" class="btn" style="margin-right:10px;">会員登録</a>
                <a href="{{ route('login') }}" class="btn">ログイン</a>
            @endauth
        </div>
    </nav>
</header>
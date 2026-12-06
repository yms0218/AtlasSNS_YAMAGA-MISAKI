@extends('layouts.logout')

@section('content')

<form method="POST" action="/login">
    @csrf

    <section>
        <h2>AtlasSNSへようこそ</h2>

        <label>メールアドレス</label>
        <input type="text" name="mail" class="input">

        <label>パスワード</label>
        <input type="password" name="password" class="input">

        <button type="submit" class="btn btn-danger">ログイン</button>

        <p><a href="/register">新規ユーザーの方はこちら</a></p>
    </section>
</form>

@endsection
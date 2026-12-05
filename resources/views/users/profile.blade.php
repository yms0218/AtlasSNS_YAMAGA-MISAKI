
@extends('layouts.login')

@section('content')

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="profile-edit">

    {!! Form::open(['url' => '/users.profile', 'files' => true]) !!}

    {{-- ユーザー名 --}}
    <div class="profile-row profile-row-username">

        {{-- プロフィールアイコン --}}
        <figure class="profile-icon">
            <img src="{{ asset('storage/' . Auth::user()->images) }}"
                 alt="プロフィールアイコン">
        </figure>

        {{ Form::label('username', 'ユーザー名') }}
        {{ Form::text('username', Auth::user()->username, ['class' => 'input']) }}

    </div>

    {{-- メールアドレス --}}
    <div class="profile-row offset-row">
        {{ Form::label('mail', 'メールアドレス') }}
        {{ Form::text('mail', Auth::user()->mail, ['class' => 'input']) }}
    </div>

    {{-- パスワード --}}
    <div class="profile-row offset-row">
        {{ Form::label('password', 'パスワード') }}
        {{ Form::password('password', ['class' => 'input']) }}
    </div>

    {{-- パスワード確認 --}}
    <div class="profile-row offset-row">
        {{ Form::label('password_confirmation', 'パスワード確認') }}
        {{ Form::password('password_confirmation', ['class' => 'input']) }}
    </div>

    {{-- 自己紹介 --}}
    <div class="profile-row offset-row">
        {{ Form::label('bio', '自己紹介') }}
        {{ Form::text('bio', Auth::user()->bio, ['class' => 'input']) }}
    </div>

    {{-- アイコン画像 --}}
      <div class="profile-row offset-row">
        {{ Form::label('images', 'アイコン画像') }}

        <div class="file-box">
         {{ Form::file('images', ['class' => 'input']) }}
        </div>
      </div>

    {{-- 更新ボタン --}}
    <button type="submit" class="profile-update">更新</button>

    {!! Form::close() !!}

</div>

@endsection

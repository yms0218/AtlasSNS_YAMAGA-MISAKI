
@extends('layouts.login')

@section('content')

<div class="follow-list-header">

    <h1 class="follow-title">フォロワーリスト</h1>

    <div class="follow-icons">

        @foreach ($posts as $follow)

            <div class="follow_icon">

                <a href="{{ route('show', $follow->user->id) }}">

                    @if(!empty($follow->user->images))

                        {{-- 登録済みアイコン --}}
                        <img
                            src="{{ asset('storage/'.$follow->user->images) }}"
                            alt="フォロワーアイコン"
                        >

                    @else

                        {{-- デフォルトアイコン --}}
                        <img
                            src="{{ asset('images/icon1.png') }}"
                            alt="デフォルトアイコン"
                        >

                    @endif

                </a>

            </div>

        @endforeach

    </div>

</div>


{{-- フォロワーの投稿一覧 --}}
@foreach($posts as $post)

<li class="post-block">

    <figure>

        @if(!empty($post->user->images))

            <img
                src="{{ asset('storage/'.$post->user->images) }}"
                alt="プロフィール画像"
            >

        @else
            <img
                src="{{ asset('images/icon1.png') }}"
                alt="デフォルトアイコン"
            >

        @endif

    </figure>

    <div class="post-content">

        <div class="post-header">

            <div class="post-name">
                {{ $post->user->username }}
            </div>

            <div class="post-date">
                {{ $post->created_at }}
            </div>

        </div>

        <div class="post-text">
            {{ $post->post }}
        </div>

    </div>

</li>

@endforeach

@endsection

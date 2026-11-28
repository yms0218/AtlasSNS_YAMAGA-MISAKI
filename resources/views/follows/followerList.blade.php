@extends('layouts.login')

@section('content')
<div class="follow-list-header">

    <h1 class="follow-title">フォロワーリスト</h1>

    <div class="follow-icons">

        @foreach ($posts as $follow)

            <div class="follow_icon">
                <a href="{{ route('show', $follow->user->id) }}">

                    <img
                      src="{{ $follow->user->images
                        ? asset('storage/'.$follow->user->images)
                        : asset('images/icon1.png') }}"
                      alt="フォロワーアイコン">

                </a>
            </div>

        @endforeach

    </div>

</div>

@foreach($posts as $post)
<li class="post-block">
  <figure>
     <img src="{{ asset('storage/'.$post->user->images) }}">
  </figure>

 <div class="post-content">

    <div class="post-header">
      <div class="post-name">{{ $post->user->username }}</div>
      <div class="post-date">{{ $post->created_at }}</div>
    </div>

      <div class="post-text">{{ $post->post }}</div>

 </div>
@endforeach
</li>
@endsection
@extends('layouts.login')

@section('content')

<!-- フォローしている人のアイコン一覧 -->
<div class="follow-list-header">

    <h1 class="follow-title">フォローリスト</h1>

    <div class="follow-icons">

        @foreach ($following_id as $post)

            <div class="follow_icon">

                <a href="{{ route('show', $post->id) }}">

                    <img
                        src="{{ $post->images
                        ? asset('storage/'.$post->images)
                        : asset('images/icon1.png') }}"
                        alt="フォローアイコン">

                </a>

            </div>

        @endforeach

    </div>

</div>


@foreach($posts as $post)
<li class="post-block">
  <figure>
  <img
    src="{{ $post->user->images
        ? asset('storage/'.$post->user->images)
        : asset('images/icon1.png') }}">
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
     <div class="post-text">{{ $post->post }}</div>
   </div>
@endforeach
</li>
@endsection
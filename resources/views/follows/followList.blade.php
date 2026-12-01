@extends('layouts.login')

@section('content')

<!-- フォローしている人のアイコン一覧 -->

<div class="follow-list-header">

    <h1 class="follow-title">フォローリスト</h1>

    <div class="follow-icons">

        @foreach ($followingUsers as $follow)

            <div class="follow_icon">

                <a href="{{ route('show', $follow->id) }}">

                    @if(!empty($follow->images))

                        {{-- 登録済みアイコン --}}
                        <img
                            src="{{ asset('storage/'.$follow->images) }}"
                            alt="フォローアイコン"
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



@foreach($posts as $post)
<li class="post-block">

<figure>
    @if(!empty($post->user->images))

        {{-- 登録済みアイコン --}}
        <img
            src="{{ asset('storage/'.$post->user->images) }}"
            alt="プロフィール画像">
    @else
        {{-- デフォルトアイコン --}}
        <img
            src="{{ asset('images/icon1.png') }}"
            alt="デフォルトアイコン">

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
     <div class="post-text">{{ $post->post }}</div>
   </div>
@endforeach
</li>
@endsection
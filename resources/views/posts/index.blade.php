@extends('layouts.login')

@section('content')

<div class="container">
    <!-- /topに値を送る -->
    {!! Form::open(['url' => '/top']) !!}
    {{ Form::token() }}
    <div class="form-group">

    <figure class="icon">
@if(Auth::user()->images)
    <img src="{{ asset('storage/'.Auth::user()->images) }}">
@else
    <img src="{{ asset('images/icon1.png') }}">
@endif
</figure>
        {{ Form::input('text','newPost',null,['required', 'class' => 'form-control', 'placeholder' => '投稿内容を入力してください'])}}
    <input type="image" src="{{ asset('images/post.png') }}" alt="投稿" width="55" height="55" class="post-btn"></input>
</div>
    {!! Form::close() !!}
</div>
<div>
  <ul>
  @foreach($posts as $list)
    <li class="post-block">
    <figure>
  @if($list->user->images)
    <img src="{{ asset('storage/'.$list->user->images) }}" alt="">
  @else
    <img src="{{ asset('images/icon1.png') }}" alt="">
  @endif
</figure>
      <div class="post-content">
        <div>
          <div class="post-name">{{ $list->user->username }}</div>
          <div>{{ $list->created_at }}</div>
        </div>
        <div>{{ $list->post }}</div>
        <td>
          @if(Auth::id() == $list->user_id)
          <div class="contents">
            <a class="js-modal-open" href="" post="{{ $list->post }}"
            post_id="{{ $list->id }}"><img src="./images/edit.png" width="55" height="55" alt="編集"></a>
          </div>
          @endif
        </td>
        @if(Auth::id() == $list->user_id)
        {!! Form::open(['url' => '/post/delete']) !!}
        {{ Form::token() }}
        {!! Form::input('hidden', 'id', $list->id) !!}
        <button type="submit" class="delete-btn"><img class="trash-icon" src="images/trash.png" alt="削除" width="55" height="55" onclick="return confirm('こちらの投稿を削除します。よろしいでしょうか？')"></button>
        {!! Form::close() !!}
        @endif
      </div>
    </li>
    @endforeach
  </ul>
</div>



<div class="modal js-modal">
    <div class="modal__bg js-modal-close"></div>
    <div class="modal__content">
      <form action="/post/update" method="post">
          <textarea name="upPost" class="modal_post"></textarea>
          <input type="hidden" name="id" class="modal_id" value="">
          {{ csrf_field() }}

          <button type="submit" class="modal-update-btn">
           <img src="{{ asset('images/edit.png') }}" alt="更新">
          </button>
    </div>



</div>



@endsection
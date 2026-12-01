@extends('layouts.login')

@section('content')

<div class="container">
    <!-- /topに値を送る -->
    {!! Form::open(['url' => '/top']) !!}
    {{ Form::token() }}
    <div class="form-group">

    <figure class="icon">
        @if(!empty(Auth::user()->images))
          <img src="{{ asset('storage/'. Auth::user()->images) }}">
            @else
          <img src="{{ asset('images/icon1.png') }}">
        @endif
    </figure>
        {{ Form::input('text','newPost',null,['required', 'class' => 'form-control', 'placeholder' => '投稿内容を入力してください'])}}
    <input type="image" src="{{ asset('images/post.png') }}" alt="投稿" width="40" height="40" class="post-btn"></input>
</div>
    {!! Form::close() !!}
</div>
<div>
  <ul>
    @foreach($posts as $list)
    <li class="post-block">
    <figure>
      @if(!empty($list->user->images))
       <img src="{{ asset('storage/'. $list->user->images) }}" alt="">
       @else
       <img src="{{ asset('images/icon1.png') }}" alt="">
      @endif
    </figure>
      <div class="post-content">
        <div>
          <div class="post-name">{{ $list->user->username }}</div>
          <div>{{ $list->created_at }}</div>
        </div>
        <div class="post-text">{{ $list->post }}</div>
        <td>
          @if(Auth::id() == $list->user_id)
            <div class="contents">
             <a class="js-modal-open" href="#" data-post="{{ $list->post }}"
               data-id="{{ $list->id }}"><img src="./images/edit.png" width="40" height="40" alt="編集"></a>
            </div>
          @endif
        </td>
        @if(Auth::id() == $list->user_id)
        {!! Form::open(['url' => '/post/delete']) !!}
        {{ Form::token() }}
        {!! Form::input('hidden', 'id', $list->id) !!}
        <button type="submit" class="delete-btn"><img class="trash-icon" src="images/trash.png" alt="削除" width="40" height="40" onclick="return confirm('こちらの投稿を削除します。よろしいでしょうか？')"></button>
        {!! Form::close() !!}
        @endif
      </div>
    </li>
    @endforeach
  </ul>
</div>

<div class="modal js-modal"
      @if($errors->has('upPost')|| $errors->has('id'))
      style="display:block;"
      @endif>
    <div class="modal__bg js-modal-close"></div>
    <div class="modal__content">
      <form action="/post/update" method="post">

          {{ csrf_field() }}

          <textarea name="upPost" class="modal_post" placeholder="投稿内容を入力してください" required maxlength="150">
            {{ old('upPost') }}
          </textarea>
           <input type="hidden" name="id" class="modal_id" value="{{ old('id') }}">

           @if($errors->has('upPost'))
                <p class="error-message">
                    {{ $errors->first('upPost') }}
                </p>
           @endif

           @if($errors->has('id'))
                <p class="error-message">
                    {{ $errors->first('id') }}
                </p>
           @endif

          <button type="submit" class="modal-update-btn">
           <img src="{{ asset('images/edit.png') }}" alt="更新">
          </button>
      </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // 編集ボタンを取得
    const editButtons = document.querySelectorAll('.js-modal-open');

    // モーダルを取得
    const modal = document.querySelector('.js-modal');

    // 投稿内容の入力欄
    const modalPost = document.querySelector('.modal_post');

    // 投稿IDの入力欄
    const modalId = document.querySelector('.modal_id');

    // 編集ボタンをクリックしたとき
    editButtons.forEach(function (button) {

        button.addEventListener('click', function (e) {

            e.preventDefault();

            // 選択した投稿内容を取得
            const post = this.dataset.post;

            // 選択した投稿IDを取得
            const id = this.dataset.id;

            // モーダルに値をセット
            modalPost.value = post;
            modalId.value = id;

            // モーダルを表示
            modal.style.display = 'block';

        });

    });

    // モーダルの背景をクリックしたとき
    const closeButtons = document.querySelectorAll('.js-modal-close');

    closeButtons.forEach(function (button) {

        button.addEventListener('click', function () {
            modal.style.display = 'none';
        });

    });

});
</script>

@endsection
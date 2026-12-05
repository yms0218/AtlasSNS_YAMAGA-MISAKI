@extends('layouts.login')

@section('content')
<div class="container">
  {!! Form::open(['url' => 'users.search']) !!}
    @csrf
    <div class="search-area">
     {!! Form::input('text', 'newPost', null, ['required', 'class' => 'form-control', 'placeholder' => 'ユーザー名']) !!}
    <button type="submit" class="search-icon"> <img src="{{ asset('images/search.png') }}" width="40" height="40"></button> <!-- input submit -->
  {!! Form::close() !!}
  <p class="word">{{ $search }}</p>
  </div>

  <ul>


  </ul>
</div>
@if(isset($users))
<table class="user-list">
  @foreach($users as $user)
<tr>
  <td>
    <figure class="icon">
      @if(!empty(Auth::user()->images))
         <img src="{{ asset('storage/' . Auth::user()->images) }}">
        @else
         <img src="{{ asset('images/icon1.png') }}">
      @endif
    </figure>

  </td>
  <td>{{$user->username}}</td>
  <td>
    @if (auth()->user()->isFollowing($user->id))
    <form action="{{route('unfollow',$user->id)}}" method="post">
      @csrf
      <button type="submit" class="unfollow-btn">フォロー解除</button>
    </form>
    @else
    <form action="{{ route('follow', $user->id) }}" method="post">
@csrf
<button type="submit" class="follow-btn">フォローする</button>

</form>
    @endif
  </td>
</tr>
  @endforeach
</table>
@endif

@endsection
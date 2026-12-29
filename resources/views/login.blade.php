@extends('layout') @section('isi')
<form method="post" class="box" style="max-width:360px;margin:8vh auto">@csrf
<h1>Berkah Grosir</h1>
<label>Username<input name="username" value="{{ old('username') }}" required autofocus></label>
<label>Password<input type="password" name="password" required></label><p><button>Masuk</button></p></form>
@endsection

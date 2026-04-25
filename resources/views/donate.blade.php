@extends('layouts.app')

@section('content')

<h2>Kebaikan kecilmu berarti besar </h2>

<form action="/donate" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="number" name="amount" placeholder="Jumlah Donasi"><br><br>
    <button>Donasi Sekarang</button>
</form>

@endsection
@extends('layouts.main')

@section('content')
    <h1>PROFILE</h1>
    <p>Nama : {{ $name }}</p>
    <p>NIM  : {{ $nim }}</p>
    <p>Prodi  : {{ $prodi }}</p>
    <img src="{{ asset('images/bagus.jpg' . $gambar) }}" width="200px" alt="Foto Profile">
@endsection
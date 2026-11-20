@extends('layouts.master')

@section('content')
<div class="alert alert-primary" role="alert">
    <h1>Selamat datang</h1>
	<p>{{ $nama }} {{ $kelas }} {{ $nim }}</p>
</div>

@endsection

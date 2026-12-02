@extends('layouts.app')
@section('title', 'Riwayat')
@section('heading', 'Riwayat')

@section('content')
    @include('partials.daftar-penjualan', ['showMethod' => true])
@endsection
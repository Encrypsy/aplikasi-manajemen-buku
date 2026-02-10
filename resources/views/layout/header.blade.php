<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Aplikasi Manajemen Buku</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="container">
        <h1>Manajemen Data Buku</h1>
        @if (Auth::check())
        <div style="text-align: center; margin-bottom: 10px;">
            <p>Anda login sebagai <strong>{{ Auth::user()->name }}</strong></p>
            <br>
            <form action="{{ route('logoutProses') }}" method="post">
                @csrf
                <button class="tombol" type="submit">
                    Logout
                </button>
            </form>
        </div>
        @endif
        <div class="nav">
            <ul>
                <li>
                    <a href="/buku">Buku</a>
                    <a href="/kategori">Kategori</a>
                    <a href="/penerbit">Penerbit</a>
                </li>
            </ul>
        </div>

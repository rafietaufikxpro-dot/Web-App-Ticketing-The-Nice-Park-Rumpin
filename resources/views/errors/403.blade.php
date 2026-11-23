@extends('errors.layout')

@section('code', '403')
@section('title', 'Akses Ditolak')
@section('badge_class', 'bg-rose-50 text-rose-600 border border-rose-200')
@section('message', $exception->getMessage() ?: 'Maaf, Anda tidak memiliki izin untuk mengakses halaman atau data pesanan ini.')

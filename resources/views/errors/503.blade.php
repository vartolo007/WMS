@extends('errors.layout')

@section('code', '503')
@section('title', 'المنصة تحت الصيانة')
@section('message', 'عم نحدّث المنصة، ورح ترجع خلال دقائق. بياناتك كلها محفوظة.')
@section('action')
    <a href="{{ url()->current() }}" class="inline-flex h-11 items-center rounded-lg bg-primary px-5 text-[15px] font-semibold text-white hover:bg-primary-dark">حدّث الصفحة</a>
@endsection

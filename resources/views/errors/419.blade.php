@extends('errors.layout')

@section('code', '419')
@section('title', 'انتهت صلاحية الصفحة')
@section('message', 'مرق وقت طويل من آخر مرة فتحت فيها الصفحة، فما انحفظ شي. ارجع للصفحة، حدّثها، وجرّب مرة تانية.')
@section('action')
    <a href="{{ url()->previous() }}" class="inline-flex h-11 items-center rounded-lg bg-primary px-5 text-[15px] font-semibold text-white hover:bg-primary-dark">رجوع للصفحة</a>
@endsection

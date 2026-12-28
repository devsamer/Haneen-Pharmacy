
@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')

<div class="text-center p-5">

    <h1 class="text-danger display-1">404</h1>

    <h3>عذراً، الصفحة غير موجودة</h3>

    <p>الصفحة التي تبحث عنها غير متوفرة.</p>

    <a href="{{ route('home') }}"
       class="btn btn-success">
        العودة للرئيسية
    </a>

</div>

@endsection


@extends('layouts.app')

@section('title', 'الرئيسية - صيدلية حنين')

@section('content')

<div class="text-center p-5 bg-light rounded">

    <h1 class="text-success">
        مرحباً بكم في صيدلية حنين
    </h1>

    <p class="mt-3">
        صحتكم تهمنا، ونسعى دائماً لتقديم أفضل الخدمات لكم.
    </p>

    <a href="{{ route('medicines.index') }}"
       class="btn btn-success mt-3">
        عرض الأدوية
    </a>

</div>

@endsection

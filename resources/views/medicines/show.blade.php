
@extends('layouts.app')

@section('title', 'تفاصيل الدواء')

@section('content')

<div class="card p-4 shadow">

    <h2 class="text-success text-center mb-4">
        تفاصيل الدواء
    </h2>

    <p><strong>رقم الدواء:</strong> {{ $medicine['id'] }}</p>

    <p><strong>اسم الدواء:</strong> {{ $medicine['name'] }}</p>

    <p><strong>الشركة:</strong> {{ $medicine['company'] }}</p>

    <p><strong>السعر:</strong> {{ $medicine['price'] }} شيكل</p>

    <p><strong>التصنيف:</strong> {{ $medicine['category'] }}</p>

    <a href="{{ route('medicines.index') }}"
       class="btn btn-success">
        الرجوع إلى قائمة الأدوية
    </a>

</div>

@endsection

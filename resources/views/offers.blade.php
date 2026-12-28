
@extends('layouts.app')

@section('title', 'العروض')

@section('content')

<div class="text-center card p-4 shadow">

    <h2 class="text-success">عروض صيدلية حنين</h2>

    <p>أهلاً بكم في صفحة العروض الخاصة بصيدليتنا.</p>

    <p>تابعوا الأدوية التي تحمل شارة عرض خاص في قائمة الأدوية.</p>

    <a href="{{ route('medicines.index') }}"
       class="btn btn-success">
        مشاهدة الأدوية
    </a>

</div>

@endsection

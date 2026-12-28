
@extends('layouts.app')

@section('title', 'الأدوية - صيدلية حنين')

@section('content')

<h2 class="text-center text-success mb-4">
    الأدوية المتوفرة في صيدلية حنين
</h2>

<table class="table table-bordered table-striped text-center">

    <thead class="table-success">
        <tr>
            <th>الرقم</th>
            <th>اسم الدواء</th>
            <th>الشركة</th>
            <th>السعر</th>
            <th>التفاصيل</th>
        </tr>
    </thead>

    <tbody>

        @forelse($medicines as $medicine)

            <tr>
                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $medicine['name'] }}

                    @if($loop->first)
                        <span class="badge bg-primary">الأول</span>
                    @endif

                    @if($loop->last)
                        <span class="badge bg-info">الأخير</span>
                    @endif
                </td>

                <td>{{ $medicine['company'] }}</td>

                <td>
                    {{ $medicine['price'] }} شيكل

                    @if($medicine['price'] < 50)
                        <span class="badge bg-success">عرض خاص</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('medicines.show', $medicine['id']) }}"
                       class="btn btn-success btn-sm">
                        التفاصيل
                    </a>
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="5">لا توجد بيانات للعرض</td>
            </tr>

        @endforelse

    </tbody>

</table>

@endsection

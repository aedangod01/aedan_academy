@extends('master')
@section('content')
<div class="container">
    <!-- هدر صفحه -->

    <div class="page-header">
        <a href="{{ route('class.create') }}">اضافه کردن هنرجو </a>
    </div>
    @livewire('class-serach')
    <!-- جدول دانش‌آموزان -->
   
</div>


@endsection
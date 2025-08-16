@extends('master')
@section('content')
<div class="container">
    <!-- هدر صفحه -->


    <!-- جدول دانش‌آموزان -->
    <div class="students-table">
        <form action="{{ route('customer.update' ,$customer->id) }}" method="POST">
            @csrf
            <h1>فرم ثبت نام دانشجو</h1>
            <div class="line"></div>
            <div class="form-group">

                <label for="full_name">نام هنرجو</label>
                <input type="text" name="full_name" placeholder="لطفا نام را کامل وارد کنید" value="{{ $customer->full_name }}">

            </div>

            @error('full_name')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror
            <div class="form-group">
                <label for="nat_code">کد ملی</label>
                <input type="text" name="nat_code" value="{{ $customer->nat_code }}" placeholder="لطفا کد ملی را کامل وارد کنید">
            </div>
            
            @error('nat_code')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror
            <div class="form-group">
                <label for="class_id">نام کلاس</label>
                <select name="class_id" id="">
                    @foreach ($classes as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>

                    @endforeach
                </select>
            </div>
            
            @error('class_id')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror
            <div class="form-group">
                <label for="mast_id">نام استاد</label>
                <select name="mast_id">
                    @foreach ($masters as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>

                    @endforeach
                </select>
            </div>
            
            @error('mast_id')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror
            <button type="submit">ویرایش</button>
        </form>
    </div>
</div>


@endsection
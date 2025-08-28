@extends('masters::master')
@section('content')
<div class="container bg-light">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-container">
                <h3 class="form-header text-center">
                    <i class="fas fa-user-tie me-2"></i>
                    ثبت نام استاد موسیقی
                </h3>
                <form method="POST" action="{{ route('master.store') }}">
                    @csrf
                    <!-- نام -->
                    <div class="mb-3">
                        <label for="name" class="form-label">نام و نام خانوادگی</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

            @error('name')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror
                    <!-- کد ملی -->
                    <div class="mb-3">
                        <label for="nat_code" class="form-label">کد ملی</label>
                        <input type="text" class="form-control" id="nat_code" name="nat_code" required>
                    </div>

                
            @error('nat_code')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror

                    <!-- شماره تلفن -->
                    <div class="mb-3">
                        <label for="phone" class="form-label">شماره تلفن</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>

            @error('phone')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror
                    <!-- آدرس -->
                    <div class="mb-3">
                        <label for="address" class="form-label">آدرس</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                    </div>

            @error('address')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror
                    <!-- مدرک تحصیلی -->
                    <div class="mb-3">
                        <label for="degree" class="form-label">مدرک تحصیلی</label>
                        <select class="form-select" id="degree" name="degree" required>
                            <option value="دیپلم">دیپلم</option>
                            <option value="لیسانس">لیسانس</option>
                            <option value="فوق لیسانس">فوق لیسانس</option>
                            <option value="دکتری">دکتری</option>
                        </select>
                    </div>

            @error('degree')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror
                    <!-- شماره کارت -->
                    <div class="mb-3">
                        <label for="paycart" class="form-label">شماره کارت بانکی</label>
                        <input type="text" class="form-control" id="paycart" name="paycart" required>
                    </div>

            @error('paycart')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror
                    <!-- حقوق -->
                    <div class="mb-3">
                        <label for="pay" class="form-label">حقوق (به تومان)</label>
                        <input type="number" class="form-control" id="pay" name="pay" required>
                    </div>

            @error('pay')
                <span class="errormessage">
                    {{ $message }}

                </span>

            @enderror
                    <!-- دکمه ثبت -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-submit bg-success text-white">
                            <i class="fas fa-check me-2 text-white"></i>
                            ثبت اطلاعات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
@endsection
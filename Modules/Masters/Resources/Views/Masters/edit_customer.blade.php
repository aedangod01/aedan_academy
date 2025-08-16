@extends('masters::master')
@section('content')
<div class="container bg-light">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-container">
                <h3 class="form-header text-center">
                    <i class="fas fa-user-tie me-2"></i>
             ویرایش استاد موسیقی
                </h3>
                <form method="POST" action="{{ route('master.update' , $master->id) }}">
                    @csrf
                    <!-- نام -->
                    <div class="mb-3">
                        <label for="name" class="form-label">نام و نام خانوادگی</label>
                        <input type="text" class="form-control" value="{{ $master->name }}" id="name" name="name" >
                    </div>

                    <div class="mb-3">
                        <label for="nat_code" class="form-label">کد ملی</label>
                        <input type="text" class="form-control" id="nat_code" value="{{ $master->nat_code }}" name="nat_code" >
                    </div>

                    <!-- کد دانشجویی (اختیاری)
                    <div class="mb-3">
                        <label for="student_code" class="form-label">کد دانشجویی (اختیاری)</label>
                        <input type="text" class="form-control" id="student_code" name="student_code">
                    </div> -->

                    <!-- شماره تلفن -->
                    <div class="mb-3">
                        <label for="phone" class="form-label">شماره تلفن</label>
                        <input type="tel" class="form-control" id="phone" value="{{ $master->phone }}" name="phone" >
                    </div>

                    <!-- آدرس -->
                    <div class="mb-3">
                        <label for="address" class="form-label">آدرس</label>
                        <textarea class="form-control" id="address" name="address" rows="3" value="{{ $master->address }}" ></textarea>
                    </div>

                    <!-- مدرک تحصیلی -->
                    <div class="mb-3">
                        <label for="degree" class="form-label">مدرک تحصیلی</label>
                        <select class="form-select" id="degree" name="degree" >
                            <option value="دیپلم">دیپلم</option>
                            <option value="لیسانس">لیسانس</option>
                            <option value="فوق لیسانس">فوق لیسانس</option>
                            <option value="دکتری">دکتری</option>
                        </select>
                    </div>

                    <!-- شماره کارت -->
                    <div class="mb-3">
                        <label for="paycart" class="form-label">شماره کارت بانکی</label>
                        <input type="text" class="form-control" id="paycart" name="paycart" >
                    </div>

                    <!-- حقوق -->
                    <div class="mb-3">
                        <label for="pay" class="form-label">حقوق (به تومان)</label>
                        <input type="number" value="{{ $master->pay }}" class="form-control" id="pay" name="pay" >
                    </div>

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
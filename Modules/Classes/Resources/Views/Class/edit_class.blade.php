@extends('masters::master')
@section('content')
<div class="container bg-light">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-container">
                <h3 class="form-header text-center">
                    <i class="fas fa-user-tie me-2"></i>
                    ویرایش کلاس
                </h3>
                <form method="POST" action="{{ route('class.update' , $class->id) }}">
                    @csrf
                    <!-- نام -->
                    <div class="mb-3">
                        <label for="name" class="form-label">نام</label>
                        <input type="text" class="form-control" id="name" value="{{ $class->name }}" name="name" required>
                    </div>

                    <!-- کد ملی -->
                    <div class="mb-3">
                        <label for="price" class="form-label"> شهریه</label>
                        <input type="text" class="form-control" id="price" value="{{ $class->price }}" name="price" required>
                    </div>

                    <!-- کد دانشجویی (اختیاری) -->
                    <div class="mb-3">
                        <label for="limit" class="form-label">تعداد</label>
                        <input type="text" class="form-control"value="{{ $class->limit }}" id="limit" name="limit">
                    </div>
                    <div class="mb-3">
                        <label for="duration" class="form-label">مدت زمان</label>
                        <input type="text" class="form-control" value="{{ $class->duration }}" id="duration" name="duration">
                    </div>

                    <!-- شماره تلفن -->
                   

                    <!-- مدرک تحصیلی -->
                    <div class="mb-3">
                        <label for="degree" class="form-label">هنرآموز</label>
                        <select class="form-select" id="degree" name="mast_id" required>
                            @foreach ($masters as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>

                   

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
@extends('content')
@section

<div class="stats-cards">
    <div class="stat-card card-1">
        <div class="card-header">
            <h3>دانش‌آموزان</h3>
            <i class="fas fa-users" style="color: #6a11cb;"></i>
        </div>
        <div class="card-value">142</div>
    </div>

    <div class="stat-card card-2">
        <div class="card-header">
            <h3>اساتید</h3>
            <i class="fas fa-chalkboard-teacher" style="color: #2575fc;"></i>
        </div>
        <div class="card-value">8</div>
    </div>

    <div class="stat-card card-3">
        <div class="card-header">
            <h3>کلاس‌های فعال</h3>
            <i class="fas fa-calendar-alt" style="color: #ff6b6b;"></i>
        </div>
        <div class="card-value">15</div>
    </div>
</div>

<!-- جدول آخرین ثبت‌نام‌ها -->
<div class="recent-registrations">
    <h2><i class="fas fa-user-plus" style="margin-left: 0.5rem;"></i> آخرین ثبت‌نام‌ها</h2>
    <table>
        <thead>
            <tr>
                <th>وضعیت</th>
                <th>ساز</th>
                <th>نام</th>
                <th>تاریخ ثبت‌نام</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><span class="status active">فعال</span></td>
                <td>پیانو</td>
                <td>نگار محمدی</td>
                <td>۱۴۰۲/۰۵/۱۰</td>
            </tr>
            <tr>
                <td><span class="status active">فعال</span></td>
                <td>گیتار</td>
                <td>امیر حسینی</td>
                <td>۱۴۰۲/۰۵/۰۸</td>
            </tr>
            <tr>
                <td><span class="status inactive">غیرفعال</span></td>
                <td>ویولن</td>
                <td>سارا رضوی</td>
                <td>۱۴۰۲/۰۵/۰۵</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
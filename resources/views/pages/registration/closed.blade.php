@extends('layout.index')
@section('title', 'Registration Closed')

@push('styles')
  <link rel="stylesheet" href="{{ Storage::url('css/registration-form.css') }}" type="text/css">
@endpush

@section('heading', 'Đăng ký tham dự')
@section('subtitle', 'Registration')
@section('content')
  <section class="registration-form about-section spad">
    <div class="registration-info-container">
      <div class="notice-message">
        <h2>Đăng ký đã đóng / Registration Closed</h2>
        <p>Thời hạn đăng ký tham dự VSIR 2027 đã kết thúc.</p>
        <p>Vui lòng liên hệ Ban Tổ chức qua <a href="mailto:info@vsir.vn">info@vsir.vn</a> nếu cần hỗ trợ.</p>
        <p><a href="{{ route('home') }}" class="submit-button primary-btn">Về trang chủ</a></p>
      </div>
    </div>
  </section>
@endsection

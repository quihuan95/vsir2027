@extends('layout.index')
@section('title', $pageTitle)
@section('heading', explode(' / ', $pageTitle)[0])
@section('subtitle', explode(' / ', $pageTitle)[1] ?? '')

@section('content')
  <section class="content-panel">
    <h2>Đang cập nhật</h2>
    <p>Nội dung trang đang được cập nhật. Vui lòng quay lại sau.</p>
    <p lang="en">This page is being updated. Please check back soon.</p>
  </section>
@endsection

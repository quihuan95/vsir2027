@extends('layout.index')

@section('content')
  @include('pages.home.partials.hero')
  <section class="container py-5 text-center">
    <h2>Tin tức &amp; sự kiện</h2>
    <p>News &amp; Events</p>
  </section>
  @include('pages.home.partials.welcome_letter')
  <section class="container py-5 text-center" id="venue">
    <h2>Địa điểm tổ chức</h2>
    <p>Conference venue</p>
    <h3>Khách sạn Anya Premium Quy Nhơn</h3>
    <p>Quy Nhơn, Gia Lai · 17–18/04/2027</p>
    <iframe title="Bản đồ Anya Premium Quy Nhơn" loading="lazy" class="w-100 border-0 mb-3" height="300" src="https://maps.google.com/maps?q=Anya+Premium+Quy+Nhon&amp;output=embed"></iframe>
    <a href="https://www.google.com/maps/search/?api=1&amp;query=Anya+Premium+Hotel+Quy+Nhon">Xem bản đồ / View map</a>
  </section>
@endsection

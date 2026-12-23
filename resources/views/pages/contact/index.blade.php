@extends('layout.index')

@section('title', 'Liên hệ / Contact')
@section('heading', 'Liên hệ')
@section('subtitle', 'Contact')

@section('content')
  <section class="content-panel" x-data="{ lang: 'vi' }">
    <x-contact-info />
  </section>
@endsection

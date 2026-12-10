@extends('layout.index')
@section('title', 'Về Quy Nhơn · About Quy Nhon')

@section('heading', 'Về Quy Nhơn')
@section('subtitle', 'About Quy Nhon')
@section('content')
  <section class="content-panel">
    <p>Quy Nhơn là thành phố biển của tỉnh Gia Lai, nổi tiếng với vịnh Quy Nhơn, Ghềnh Ráng và Tháp Đôi.</p>
    <h2>About Quy Nhon</h2>
    <p>Quy Nhon, on the coast of Gia Lai Province, is known for its bay, the rocky shoreline of Ghenh Rang and the Cham Twin Towers.</p>
    <a href="{{ route('home') }}#venue">Địa điểm tổ chức VSIR 2027 / Congress venue</a>
  </section>
@endsection

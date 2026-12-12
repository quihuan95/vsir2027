@extends('layout.index')
@section('title', 'Ban tổ chức · Organizing Committee')
@section('heading', 'Ban tổ chức')
@section('subtitle', 'Organizing Committee')
@section('content')
  <ul class="committee-grid" aria-label="Thành viên Ban tổ chức">
    @foreach (config('committee.leadership') as $member)
      <li class="content-panel committee-profile">
        <img width="136" height="136" src="{{ asset($member['portrait']) }}?v={{ filemtime(public_path($member['portrait'])) }}" alt="{{ $member['name'] }}">
        <h2>{{ $member['name'] }}</h2>
        <p>{{ $member['role_vi'] }}<span lang="en">{{ $member['role_en'] }}</span></p>
        <ul class="committee-details">
          @foreach ($member['details'] as $detail)
            <li>{{ $detail }}</li>
          @endforeach
        </ul>
      </li>
    @endforeach
  </ul>
  <section class="content-panel scientific-committee" aria-labelledby="scientific-committee-title">
    <h2 id="scientific-committee-title">Ban tổ chức chương trình khoa học</h2>
    <p lang="en">Scientific Program Committee</p>
    <ul>
      @foreach (config('committee.scientific_program') as $name)
        <li>{{ $name }}</li>
      @endforeach
    </ul>
  </section>
@endsection

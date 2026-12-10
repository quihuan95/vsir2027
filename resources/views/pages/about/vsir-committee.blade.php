@extends('layout.index')
@section('title', 'Ban tổ chức · Organizing Committee')
@section('heading', 'Ban tổ chức')
@section('subtitle', 'Organizing Committee')
@section('content')
  <ul class="committee-grid" aria-label="Thành viên Ban tổ chức">
    @foreach (config('committee') as $member)
      <li class="content-panel committee-profile">
        <img width="180" height="180" src="{{ asset($member['portrait']) }}" alt="{{ $member['name'] }}">
        <h2>{{ $member['name'] }}</h2>
        <p>{{ $member['role_vi'] }}<span lang="en">{{ $member['role_en'] }}</span></p>
      </li>
    @endforeach
  </ul>
@endsection

@extends('layout.main')

@section('main-section')

@include('officer', ['officers' => $officers])

@endsection

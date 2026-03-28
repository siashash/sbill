@extends('auth.layout')

@section('title', 'Admin Register')
@section('brand_name', 'SBill Console')
@section('headline', 'Create an admin profile.')
@section('subtext', 'Set up elevated access for trusted team members only.')
@section('role', 'Admin')
@section('form_title', 'Admin Registration')

@section('form_body')
<div class='status'>
    Admin accounts are created by the system owner. Please use the provided admin login.
</div>
@endsection

@section('switch_links')
<span>Go to <a href="{{ route('admin.login') }}">Admin login</a></span>
@endsection

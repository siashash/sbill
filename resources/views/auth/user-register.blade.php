@extends('auth.layout')

@section('title','User Register')
@section('brand_name','SBill Workspace')
@section('headline','Create your billing profile.')
@section('subtext','Join SBill to keep every invoice organized and accessible.')
@section('role','User')
@section('form_title','User Registration')

@section('form_body')
<div class="status">
    Self-registration is disabled. Please contact the admin to create your account.
</div>
@endsection

@section('switch_links')
<span>Go to <a href="{{ route('user.login') }}">User login</a></span>
@endsection

@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4>Edit User</h4>
        <a href="{{ route('admin.users') }}" class="btn btn-light">Back</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.users.update', $user) }}" method="post">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="edit-name">Full name</label>
                        <input id="edit-name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="edit-username">Username</label>
                        <input id="edit-username" name="username" type="text" class="form-control" value="{{ old('username', $user->username) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="edit-email">Email</label>
                        <input id="edit-email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="edit-password">New Password (optional)</label>
                        <input id="edit-password" name="password" type="password" class="form-control">
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Update User</button>
            </form>
        </div>
    </div>
</div>
@endsection

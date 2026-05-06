<h5>Update Password</h5>
<p class="text-muted small mb-3">Ensure your account is using a strong password.</p>

<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="mb-3">
        <label for="current_password" class="form-label">Current Password</label>
        <input type="password" class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
               id="current_password" name="current_password">
        @if($errors->updatePassword->has('current_password'))
            <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
        @endif
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">New Password</label>
        <input type="password" class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
               id="update_password" name="password">
        @if($errors->updatePassword->has('password'))
            <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
        @endif
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    @if (session('status') === 'password-updated')
        <span class="text-success small ms-2">Saved.</span>
    @endif
</form>

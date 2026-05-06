<h5>Profile Information</h5>
<p class="text-muted small mb-3">Update your account's profile information and email address.</p>

<form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror"
               id="name" name="name" value="{{ old('name', $user->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror"
               id="email" name="email" value="{{ old('email', $user->email) }}" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" class="form-control @error('phone') is-invalid @enderror"
               id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @if($user->isStudent())
    <div class="mb-3">
        <label for="student_id" class="form-label">Student ID</label>
        <input type="text" class="form-control @error('student_id') is-invalid @enderror"
               id="student_id" name="student_id" value="{{ old('student_id', $user->student_id) }}">
        @error('student_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    @endif

    @if($user->isSupervisor())
    <div class="mb-3">
        <label for="employee_id" class="form-label">Employee ID</label>
        <input type="text" class="form-control @error('employee_id') is-invalid @enderror"
               id="employee_id" name="employee_id" value="{{ old('employee_id', $user->employee_id) }}">
        @error('employee_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    @endif

    <button type="submit" class="btn btn-primary">Save</button>
    @if (session('status') === 'profile-updated')
        <span class="text-success small ms-2">Saved.</span>
    @endif
</form>

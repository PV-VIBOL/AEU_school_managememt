<x-guest-layout>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header bg-white border-0 pt-5 pb-0 text-center">
                        <div class="mb-3">
                            <i class="bi bi-shield-lock text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold text-dark">Forgot Password?</h4>
                    </div>

                    <div class="card-body p-5 pt-3">
                        <p class="text-muted text-center small mb-4">
                            {{ __('No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                        </p>

                        <x-auth-session-status class="alert alert-success border-0 mb-4" :status="session('status')" />

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold text-secondary">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                                    <input id="email" class="form-control border-start-0 bg-light @error('email') is-invalid @enderror" 
                                           type="email" name="email" value="{{ old('email') }}" 
                                           placeholder="Enter your registered email" required autofocus />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="text-danger small mt-1" />
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm">
                                    {{ __('Email Password Reset Link') }}
                                </button>
                                <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-muted small mt-2">
                                    <i class="bi bi-arrow-left me-1"></i> Back to Login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-4 text-muted small">
                    Need help? Contact our <a href="#" class="text-decoration-none">Support Team</a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
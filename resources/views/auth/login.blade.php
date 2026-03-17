<x-guest-layout>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h4 class="mb-0 fw-bold">🏫 School System</h4>
                        <p class="small mb-0 opacity-75">Sign in to your account</p>
                    </div>
                    
                    <div class="card-body p-5">
                        <x-auth-session-status class="mb-4 alert alert-info" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-secondary">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                                    <input id="email" class="form-control border-start-0 bg-light @error('email') is-invalid @enderror" 
                                           type="email" name="email" :value="old('email')" 
                                           placeholder="name@example.com" required autofocus autocomplete="username" />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="text-danger small mt-1" />
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <label for="password" class="form-label fw-semibold text-secondary">Password</label>
                                    @if (Route::has('password.request'))
                                        <a class="small text-decoration-none" href="{{ route('password.request') }}">
                                            Forgot password?
                                        </a>
                                    @endif
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                                    <input id="password" class="form-control border-start-0 bg-light @error('password') is-invalid @enderror"
                                           type="password" name="password" 
                                           placeholder="••••••••" required autocomplete="current-password" />
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="text-danger small mt-1" />
                            </div>

                            <div class="mb-4 form-check">
                                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                                <label for="remember_me" class="form-check-label text-muted small">Remember this device</label>
                            </div>

                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm">
                                    {{ __('Log in') }}
                                </button>
                            </div>

                            <!-- <div class="text-center">
                                <p class="text-muted small mb-0">
                                    Don't have an account? 
                                    <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none">
                                        Register Now
                                    </a>
                                </p>
                            </div> -->
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-4 text-muted small">
                    &copy; {{ date('Y') }} School Management System
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</x-guest-layout>
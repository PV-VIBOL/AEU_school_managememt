<x-guest-layout>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header bg-dark text-white text-center py-4">
                        <h4 class="mb-0 fw-bold">🔐 Reset Password</h4>
                        <p class="small mb-0 opacity-75">Enter your new credentials below</p>
                    </div>
                    
                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('password.store') }}">
                            @csrf

                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-secondary">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                                    <input id="email" class="form-control border-start-0 bg-light @error('email') is-invalid @enderror" 
                                           type="email" name="email" value="{{ old('email', $request->email) }}" 
                                           required autofocus autocomplete="username" />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="text-danger small mt-1" />
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold text-secondary">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill"></i></span>
                                    <input id="password" class="form-control border-start-0 bg-light @error('password') is-invalid @enderror"
                                           type="password" name="password" 
                                           placeholder="••••••••" required autocomplete="new-password" />
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="text-danger small mt-1" />
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold text-secondary">Confirm New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-lock"></i></span>
                                    <input id="password_confirmation" class="form-control border-start-0 bg-light @error('password_confirmation') is-invalid @enderror"
                                           type="password" name="password_confirmation" 
                                           placeholder="••••••••" required autocomplete="new-password" />
                                </div>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="text-danger small mt-1" />
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark btn-lg fw-bold shadow-sm">
                                    {{ __('Reset Password') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-4 text-muted small">
                    Return to <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Login</a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
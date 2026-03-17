<x-guest-layout>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h4 class="mb-0 fw-bold">🏫 School System</h4>
                        <p class="small mb-0 opacity-75">Create your account</p>
                    </div>
                    
                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold text-secondary">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                                    <input id="name" class="form-control border-start-0 bg-light @error('name') is-invalid @enderror" 
                                           type="text" name="name" value="{{ old('name') }}" 
                                           placeholder="John Doe" required autofocus autocomplete="name" />
                                </div>
                                <x-input-error :messages="$errors->get('name')" class="text-danger small mt-1" />
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-secondary">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                                    <input id="email" class="form-control border-start-0 bg-light @error('email') is-invalid @enderror" 
                                           type="email" name="email" value="{{ old('email') }}" 
                                           placeholder="name@example.com" required autocomplete="username" />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="text-danger small mt-1" />
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label fw-semibold text-secondary">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                                        <input id="password" class="form-control border-start-0 bg-light @error('password') is-invalid @enderror"
                                               type="password" name="password" 
                                               placeholder="••••••••" required autocomplete="new-password" />
                                    </div>
                                    <x-input-error :messages="$errors->get('password')" class="text-danger small mt-1" />
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label fw-semibold text-secondary">Confirm</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-check"></i></span>
                                        <input id="password_confirmation" class="form-control border-start-0 bg-light"
                                               type="password" name="password_confirmation" 
                                               placeholder="••••••••" required autocomplete="new-password" />
                                    </div>
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="text-danger small mt-1" />
                                </div>
                            </div>

                            <div class="d-grid mt-4 mb-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm">
                                    {{ __('Register') }}
                                </button>
                            </div>

                            <div class="text-center">
                                <p class="text-muted small mb-0">
                                    Already registered? 
                                    <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none">
                                        Sign In
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-4 text-muted small">
                    &copy; {{ date('Y') }} School Management System
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
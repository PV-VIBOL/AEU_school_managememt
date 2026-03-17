<x-guest-layout>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header bg-warning text-dark text-center py-4">
                        <div class="mb-2">
                            <i class="bi bi-shield-lock-fill" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="mb-0 fw-bold">Confirm Access</h4>
                    </div>
                    
                    <div class="card-body p-5">
                        <p class="text-muted text-center small mb-4">
                            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
                        </p>

                        <form method="POST" action="{{ route('password.confirm') }}">
                            @csrf

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold text-secondary">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-key-fill"></i></span>
                                    <input id="password" class="form-control border-start-0 bg-light @error('password') is-invalid @enderror"
                                           type="password" 
                                           name="password" 
                                           placeholder="Enter your current password"
                                           required autocomplete="current-password" />
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="text-danger small mt-1" />
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning fw-bold shadow-sm py-2">
                                    {{ __('Confirm Password') }}
                                </button>
                                <a href="{{ route('dashboard') }}" class="btn btn-link text-decoration-none text-muted small mt-1">
                                    Cancel and return
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-4 text-muted small">
                    <i class="bi bi-info-circle me-1"></i> For your security, we require periodic password confirmation.
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
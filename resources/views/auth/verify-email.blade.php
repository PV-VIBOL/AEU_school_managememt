<x-guest-layout>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 text-center">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-body p-5">
                        <div class="mb-4">
                            <i class="bi bi-envelope-check text-primary" style="font-size: 4rem;"></i>
                        </div>

                        <h3 class="fw-bold mb-3">Verify Your Email</h3>
                        
                        <p class="text-muted mb-4">
                            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                        </p>

                        @if (session('status') == 'verification-link-sent')
                            <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ __('A new verification link has been sent to your email address.') }}
                            </div>
                        @endif

                        <div class="d-flex flex-column gap-3">
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
                                    {{ __('Resend Verification Email') }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link text-decoration-none text-muted small">
                                    <i class="bi bi-box-arrow-left me-1"></i> {{ __('Log Out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <p class="mt-4 text-muted small">
                    Can't find the email? Check your <strong>Spam</strong> or <strong>Promotions</strong> folder.
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <img class="mb-4" src="{{ asset('img/1.jpg') }}" alt="" height="500" />
        <h1 class="h3 mb-3 fw-normal">Silahkan Login</h1>
        <div class="form-floating">
            <input type="text" name="username"class="form-control" value="{{ old('username') }}" id="username"
                placeholder="username" />
            <label for="username">Username</label>
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>
        <div class="form-floating">
            <input type="password" class="form-control"name="password" id="floatingPassword" placeholder="Password" />
            <label for="floatingPassword">Password</label>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="form-check text-start my-3">
            <input class="form-check-input" type="checkbox" value="remember-me" id="checkDefault" />
            <label class="form-check-label" for="checkDefault">
                ingat saya
            </label>
        </div>
        <button class="btn btn-primary w-100 py-2" type="submit">
            Masuk
        </button>
        <p class="mt-5 mb-3 text-body-secondary">&copy; 2017–2025</p>
    </form>
</x-guest-layout>

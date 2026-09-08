@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')

<section class="login-page">

    <div class="login-container">

        <div class="login-header">

            <p class="section-subtitle">
                ADMIN AREA
            </p>

            <h1>
                Login Admin
            </h1>

            <p>
                Masuk untuk mengelola data UKM Taekwondo ITPLN.
            </p>

        </div>


        @if ($errors->any())

            <div class="form-error">

                {{ $errors->first() }}

            </div>

        @endif


        <form
            action="{{ route('login.process') }}"
            method="POST"
            class="login-form"
        >

            @csrf

            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@example.com"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >

            </div>


            <button
                type="submit"
                class="btn-primary login-button"
            >
                Login
            </button>

        </form>

    </div>

</section>

@endsection
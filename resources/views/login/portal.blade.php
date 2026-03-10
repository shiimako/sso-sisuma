@extends('layouts.main')

@section('container')
    <div class="row justify-content-center mt-5 mb-5">
        <div class="col-md-3">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">

                    {{-- Success Message --}}
                    @if (session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error Message --}}
                    @if (session()->has('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <h1 class="h3 mb-3 fw-normal text-center">Silahkan Login</h1>

                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ config('services.sso.login') }}"
                           class="btn btn-primary btn-lg">
                            Login Lewat Portal PNC
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

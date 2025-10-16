@extends('admin.layouts.app-auth')
<style>
    body{
        overflow-x: hidden !important;
    }
</style>
@section('content')
    <main class="main-content  mt-0 px-5">
        <div class=" min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
                <div class="row ">
                    <div class="col-md-8 col-sm-12 p-6">
                        <h2 class="text-success mb-3">
                            Payroll Setup
                        </h2>
                        <h1 class="my-2">
                            Welcome to JamPayRoll
                        </h1>
                        <p class="my-4 fw-normal fs-5">Lets get started, just a few questions before and you will be on your way.</p>

                        <a href="{{ route('location.store', ['company_id' => request()->company_id]) }}"
                            class="btn btn-sm btn-success my-4 border-radius-md green-gradient">
                             Get Started
                         </a>


                        <a href="{{url('/dashboard')}}" class="btn btn-sm btn-outline-success my-4 border-radius-md px-4 mx-1">
                                Skip <i class="fa fa-step-forward text-dark" ></i>
                        </a>
                    </div>
                    <div class="col-4 d-lg-flex d-none p-5">
                        <img src="{{asset('assets/img/payroll-setup.png')}}" width="90%"  alt="payroll-setup">
                    </div>
                </div>

        </div>
    </main>
@endsection


@extends('layouts.chef')

@section('content')

<div class="container-fluid">

    <div class="card shadow border-0">

        <div class="card-header bg-dark text-white">

            <h4 class="mb-0">
                My Profile
            </h4>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4 text-center">

                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                         class="rounded-circle shadow"
                         width="180"
                         height="180">

                    <h4 class="mt-3">
                        {{ auth()->user()->name }}
                    </h4>

                    <span class="badge bg-primary">
                        Chef
                    </span>

                </div>

                <div class="col-md-8">

                    <form action="{{ route('chef.profile.update') }}"
      method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ auth()->user()->name }}">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ auth()->user()->email }}">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Bio
                            </label>

                            <textarea name="bio"
                                      rows="4"
                                      class="form-control">{{ auth()->user()->bio }}</textarea>

                        </div>

                        <hr>

                        <h5>
                            Change Password
                        </h5>

                        <div class="mb-3">

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="New Password">

                        </div>

                        <button class="btn btn-primary">

                            <i class="fa fa-save"></i>

                            Update Profile

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

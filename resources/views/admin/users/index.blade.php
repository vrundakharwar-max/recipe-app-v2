@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-4">

<h2> User Management </h2> 

<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal"> 
    <i class="fa fa-plus">

    </i> Add User 
</button>

</div>

<div class="card shadow border-0">


<div class="card-body">

    {{-- Search Form --}}
    <div class="card shadow border-0 mb-3">

        <div class="card-body">

            <form method="GET"
                  action="/admin/users">

                <div class="row">

                    <div class="col-md-4">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search user...">

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-primary">

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Success Message --}}
    <!-- @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif -->

    {{-- Users Table --}}
    <table class="table table-bordered table-hover">

        <thead class="table-dark">

            <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th width="250">Action</th>

            </tr>

        </thead>

        <tbody>

            @foreach($users as $user)

            <tr>

                <td>

                    {{ $user->id }}

                </td>

                <td>

                    {{ $user->name }}

                </td>

                <td>

                    {{ $user->email }}

                </td>

                <td>

                    <span class="badge bg-primary">

                        {{ $user->role }}

                    </span>

                </td>

                <td>

                    @if($user->is_blocked == 0)

                        <span class="badge bg-success">

                            Active

                        </span>

                    @else

                        <span class="badge bg-danger">

                            Blocked

                        </span>

                    @endif

                </td>

                <td>

                    {{-- Edit Button --}}
                    <button class="btn btn-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#editModal{{ $user->id }}">

                        Edit

                    </button>

                    {{-- Block Button --}}
                    <a href="/admin/users/block/{{ $user->id }}"
                       class="btn btn-warning btn-sm">

                        @if($user->is_blocked == 0)

                            Block

                        @else

                            Unblock

                        @endif

                    </a>

                    {{-- Delete Button --}}
                    <a href="/admin/users/delete/{{ $user->id }}"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete User?')">

                        Delete

                    </a>

                </td>

            </tr>

            {{-- Edit Modal --}}
            <div class="modal fade"
                 id="editModal{{ $user->id }}"
                 tabindex="-1">

                <div class="modal-dialog">

                    <div class="modal-content">

                        <div class="modal-header">

                            <h5 class="modal-title">

                                Edit User

                            </h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal">
                            </button>

                        </div>

                        <div class="modal-body">

                            <form method="POST"
                                  action="/admin/users/update/{{ $user->id }}">

                                @csrf

                                <div class="mb-3">

                                    <label>Name</label>

                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           value="{{ $user->name }}">

                                </div>

                                <div class="mb-3">

                                    <label>Email</label>

                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           value="{{ $user->email }}">

                                </div>

                                <div class="mb-3">

                                    <label>Role</label>

                                    <select name="role"
                                            class="form-control">

                                        <option value="user"
                                            {{ $user->role == 'user' ? 'selected' : '' }}>

                                            User

                                        </option>

                                        <option value="chef"
                                            {{ $user->role == 'chef' ? 'selected' : '' }}>

                                            Chef

                                        </option>

                                        <option value="admin"
                                            {{ $user->role == 'admin' ? 'selected' : '' }}>

                                            Admin

                                        </option>

                                    </select>

                                </div>

                                <button class="btn btn-success">

                                    Update User

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </tbody>

    </table>

    {{-- Pagination --}}
    <div class="mt-3">

        {{ $users->links() }}

    </div>

</div>

</div>

<!-- Add User Modal -->

<div class="modal fade"
     id="addUserModal"
     tabindex="-1">


<div class="modal-dialog">

    <div class="modal-content">

        <div class="modal-header">

            <h5 class="modal-title">

                Add User

            </h5>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">

            </button>

        </div>

        <div class="modal-body">

            <form method="POST"
                  action="/admin/users/store">

                @csrf

                <div class="mb-3">

                    <label>Name</label>

                    <input type="text"
                           name="name"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Email</label>

                    <input type="email"
                           name="email"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Password</label>

                    <input type="password"
                           name="password"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Role</label>

                    <select name="role"
                            class="form-control">

                        <option value="user">

                            User

                        </option>

                        <option value="chef">

                            Chef

                        </option>

                        <option value="admin">

                            Admin

                        </option>

                    </select>

                </div>

                <button class="btn btn-success w-100">

                    Add User

                </button>

            </form>

        </div>

    </div>

</div>


</div>

@endsection

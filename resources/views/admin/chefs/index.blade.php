
@extends('layouts.admin')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Chef Management</h4>
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>

            @forelse($chefs as $chef)

                <tr>

                    <td>{{ $chef->id }}</td>

                    <td>{{ $chef->name }}</td>

                    <td>{{ $chef->email }}</td>

                    <td>

                        @if($chef->chef_status == 'approved')

                            <span class="badge bg-success">
                                Approved
                            </span>

                        @elseif($chef->chef_status == 'rejected')

                            <span class="badge bg-danger">
                                Rejected
                            </span>

                        @else

                            <span class="badge bg-warning text-dark">
                                Pending
                            </span>

                        @endif

                    </td>

                    <td>

                        <a href="{{ route('admin.chefs.approve',$chef->id) }}"
                           class="btn btn-success btn-sm">

                            <i class="fa fa-check"></i>

                        </a>

                        <a href="{{ route('admin.chefs.reject',$chef->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="fa fa-ban"></i>

                        </a>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        No Chefs Found
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

        {{ $chefs->links() }}

    </div>

</div>

@endsection

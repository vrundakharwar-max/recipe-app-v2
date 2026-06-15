@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
    Subscription Management
</h2>



<div class="card shadow border-0">

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>

                    <th>ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Start Date</th>
                    <th>Expire Date</th>
                    <th width="220">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($users as $user)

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

                        @if(
    $user->subscription &&
    $user->subscription->plan
)

    <span class="badge bg-primary">

        {{ $user->subscription->plan->name }}

    </span>

@else

    <span class="badge bg-secondary">

        Free

    </span>

@endif
                    </td>

                    <td>

                        @if(
                            $user->subscription &&
                            $user->subscription->status == 'active'
                        )

                            <span class="badge bg-success">

                                Active

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Inactive

                            </span>

                        @endif

                    </td>

                    <td>

                        @if($user->subscription)

                            {{ date(
                                'd M Y',
                                strtotime(
                                    $user->subscription->starts_at
                                )
                            ) }}

                        @else

                            -

                        @endif

                    </td>

                    <td>

                        @if($user->subscription)

                            {{ date(
                                'd M Y',
                                strtotime(
                                    $user->subscription->ends_at
                                )
                            ) }}

                        @else

                            -

                        @endif

                    </td>

                    <td>

                        <button
                            class="btn btn-success btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#sub{{ $user->id }}">

                            Activate

                        </button>

                        <a href="/admin/subscriptions/expire/{{ $user->id }}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Expire Subscription ?')">

                            Expire

                        </a>

                    </td>

                </tr>

                <!-- Activate Modal -->

                <div class="modal fade"
                     id="sub{{ $user->id }}">

                    <div class="modal-dialog">

                        <div class="modal-content">

                            <form
                                method="POST"
                                action="/admin/subscriptions/activate">

                                @csrf

                                <input
                                    type="hidden"
                                    name="user_id"
                                    value="{{ $user->id }}">

                                <div class="modal-header">

                                    <h5>

                                        Activate Subscription

                                    </h5>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">

                                    </button>

                                </div>

                                <div class="modal-body">

                                    <label class="mb-2">

                                        Select Plan

                                    </label>

                                   <select
    name="subscription_plan_id"
    class="form-control">

    @foreach($plans as $plan)

        <option value="{{ $plan->id }}">

            {{ $plan->name }}
            -
            ₹{{ $plan->price }}

        </option>

    @endforeach

</select>

                                </div>

                                <div class="modal-footer">

                                    <button
                                        type="submit"
                                        class="btn btn-success">

                                        Activate Subscription

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

                @empty

                <tr>

                    <td colspan="8"
                        class="text-center">

                        No Users Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
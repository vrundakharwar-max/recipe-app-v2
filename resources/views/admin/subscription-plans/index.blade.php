@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0">
            Subscription Plans
        </h3>

        <button
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#addPlanModal">

            Add Plan

        </button>

    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th width="220">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($plans as $plan)

                    <tr>

                        <td>

                            {{ $plan->id }}

                        </td>

                        <td>

                            {{ $plan->name }}

                        </td>

                        <td>

                            ₹{{ $plan->price }}

                        </td>

                        <td>

                            {{ $plan->duration_days }} Days

                        </td>

                        <td>

                            {{ $plan->description }}

                        </td>

                        <td>

                            @if($plan->status)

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

                            <button
                                class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#editPlan{{ $plan->id }}">

                                Edit

                            </button>

                            <form
                                action="{{ route('subscription-plans.destroy',$plan->id) }}"
                                method="POST"
                                style="display:inline">

                                @csrf

                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete Plan ?')">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                    <!-- Edit Modal -->

                    <div
                        class="modal fade"
                        id="editPlan{{ $plan->id }}">

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <form
                                    method="POST"
                                    action="{{ route('subscription-plans.update',$plan->id) }}">

                                    @csrf

                                    @method('PUT')

                                    <div class="modal-header">

                                        <h5>

                                            Edit Subscription Plan

                                        </h5>

                                        <button
                                            type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal">

                                        </button>

                                    </div>

                                    <div class="modal-body">

                                        <label>

                                            Plan Name

                                        </label>

                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ $plan->name }}"
                                            class="form-control mb-3"
                                            required>

                                        <label>

                                            Price

                                        </label>

                                        <input
                                            type="number"
                                            name="price"
                                            value="{{ $plan->price }}"
                                            class="form-control mb-3"
                                            required>

                                        <label>

                                            Duration Days

                                        </label>

                                        <input
                                            type="number"
                                            name="duration_days"
                                            value="{{ $plan->duration_days }}"
                                            class="form-control mb-3"
                                            required>

                                        <label>

                                            Description

                                        </label>

                                        <textarea
                                            name="description"
                                            class="form-control mb-3">{{ $plan->description }}</textarea>

                                        <label>

                                            Status

                                        </label>

                                        <select
                                            name="status"
                                            class="form-control">

                                            <option
                                                value="1"
                                                {{ $plan->status ? 'selected' : '' }}>

                                                Active

                                            </option>

                                            <option
                                                value="0"
                                                {{ !$plan->status ? 'selected' : '' }}>

                                                Inactive

                                            </option>

                                        </select>

                                    </div>

                                    <div class="modal-footer">

                                        <button
                                            type="submit"
                                            class="btn btn-primary">

                                            Update Plan

                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                    @empty

                    <tr>

                        <td
                            colspan="7"
                            class="text-center">

                            No Plans Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- Add Modal -->

<div
    class="modal fade"
    id="addPlanModal">

    <div class="modal-dialog">

        <div class="modal-content">

            <form
                method="POST"
                action="{{ route('subscription-plans.store') }}">

                @csrf

                <div class="modal-header">

                    <h5>

                        Add Subscription Plan

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">

                    </button>

                </div>

                <div class="modal-body">

                    <label>

                        Plan Name

                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control mb-3"
                        required>

                    <label>

                        Price

                    </label>

                    <input
                        type="number"
                        name="price"
                        class="form-control mb-3"
                        required>

                    <label>

                        Duration Days

                    </label>

                    <input
                        type="number"
                        name="duration_days"
                        class="form-control mb-3"
                        required>

                    <label>

                        Description

                    </label>

                    <textarea
                        name="description"
                        class="form-control mb-3"></textarea>

                    <label>

                        Status

                    </label>

                    <select
                        name="status"
                        class="form-control">

                        <option value="1">

                            Active

                        </option>

                        <option value="0">

                            Inactive

                        </option>

                    </select>

                </div>

                <div class="modal-footer">

                    <button
                        type="submit"
                        class="btn btn-success">

                        Save Plan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
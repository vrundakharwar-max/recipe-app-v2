@extends('layouts.admin')


@section('content')

<div class="container">

    <h3 class="mb-4">
        Create Coupon
    </h3>

    <form action="{{ route('admin.coupons.store') }}"
          method="POST">

        @csrf

        <div class="mb-3">

            <label>
                Coupon Code
            </label>

            <input
                type="text"
                name="code"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>
                Type
            </label>

            <select
                name="type"
                class="form-control">

                <option value="percentage">
                    Percentage
                </option>

                <option value="fixed">
                    Fixed Amount
                </option>

            </select>

        </div>

        <div class="mb-3">

            <label>
                Discount
            </label>

            <input
                type="number"
                step="0.01"
                name="discount"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>
                Expiry Date
            </label>

            <input
                type="date"
                name="expiry_date"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>
                Usage Limit
            </label>

            <input
                type="number"
                name="usage_limit"
                class="form-control">

        </div>

        <button
            class="btn btn-success">

            Save Coupon

        </button>

    </form>

</div>

@endsection
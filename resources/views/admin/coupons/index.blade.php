@extends('layouts.admin')


@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-4">

        <h3>Coupons</h3>

        <a href="{{ route('admin.coupons.create') }}"
           class="btn btn-primary">

            Add Coupon

        </a>

    </div>

   <table class="table table-bordered table-hover">

                    <thead class="table-dark">

<tr>
    <th>Code</th>
    <th>Type</th>
    <th>Discount</th>
    <th>Expiry</th>
    <th>Used</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
@foreach($coupons as $coupon)
<tr>
    <td>{{ $coupon->code }}</td>
    <td>{{ $coupon->type }}</td>
    <td>{{ $coupon->discount }}</td>
    <td>{{ $coupon->expiry_date }}</td>
    <td>{{ $coupon->used_count }}</td>

    <td>
        {{ $coupon->status ? 'Active' : 'Inactive' }}
    </td>

   <td>
    <button
        class="btn btn-warning btn-sm me-1"
        data-bs-toggle="modal"
        data-bs-target="#editCoupon{{ $coupon->id }}">

        <i class="fas fa-edit"></i>

    </button>

    <button
        class="btn btn-danger btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#deleteCoupon{{ $coupon->id }}">

        <i class="fas fa-trash"></i>

    </button>
</td>

</tr>
@endforeach
</tbody>

    </table>

</div>
<div class="modal fade"
     id="editCoupon{{ $coupon->id }}"
     tabindex="-1">

    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('coupons.update',$coupon->id) }}"
      method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5>Edit Coupon</h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Code</label>

                        <input type="text"
                               name="code"
                               value="{{ $coupon->code }}"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Discount</label>

                        <input type="number"
                               name="discount"
                               value="{{ $coupon->discount }}"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Expiry</label>

                        <input type="date"
                               name="expiry_date"
                               value="{{ $coupon->expiry_date }}"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Usage Limit</label>

                        <input type="number"
                               name="usage_limit"
                               value="{{ $coupon->usage_limit }}"
                               class="form-control">
                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Close
                    </button>

                    <button
                        type="submit"
                        class="btn btn-success">
                        Update
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
<div class="modal fade"
     id="deleteCoupon{{ $coupon->id }}"
     tabindex="-1">

    <div class="modal-dialog modal-sm">

        <div class="modal-content">

            <div class="modal-header">
                <h5>Delete Coupon</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">
                Are you sure?
            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Cancel
                </button>

                <form action="{{ route('coupons.destroy',$coupon->id) }}"
      method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger">
                        Delete
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>
@endsection
@extends('layouts.admin')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">
        <h2 class="mb-4">
            Payment Management
        </h2>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Plan</th>
                    <th>Original Price</th>
                    <th>Coupon</th>
                    <th>Discount</th>
                    <th>Paid Amount</th>
                    <th>Status</th>
                    <th>Transaction ID</th>
                    <th>Date</th>
                </tr>

            </thead>

            <tbody>

            @forelse($payments as $payment)

                <tr>

                    <td>
                        {{ $payment->id }}
                    </td>

                    <td>
                        {{ $payment->user->name ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $payment->plan_name }}
                    </td>

                    <td>
                        ₹{{ number_format($payment->original_amount ?? $payment->amount, 2) }}
                    </td>

                    <td>

                        @if($payment->coupon_code)

                            <span class="badge bg-success">
                                {{ $payment->coupon_code }}
                            </span>

                        @else

                            -

                        @endif

                    </td>

                    <td>
                        ₹{{ number_format($payment->discount_amount ?? 0, 2) }}
                    </td>

                    <td>
                        <strong>
                            ₹{{ number_format($payment->final_amount ?? $payment->amount, 2) }}
                        </strong>
                    </td>

                    <td>

                        @if($payment->status == 'paid')

                            <span class="badge bg-success">
                                Paid
                            </span>

                        @elseif($payment->status == 'pending')

                            <span class="badge bg-warning">
                                Pending
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Failed
                            </span>

                        @endif

                    </td>

                    <td>
                        {{ $payment->transaction_id }}
                    </td>

                    <td>
                        {{ $payment->created_at->format('d M Y') }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="10" class="text-center">

                        No Payments Found

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

        {{ $payments->links() }}

    </div>

</div>

@endsection
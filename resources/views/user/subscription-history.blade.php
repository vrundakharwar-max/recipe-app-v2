@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="mb-4">
        Subscription History
    </h2>

    <div class="card shadow-sm">

        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Transaction ID</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($payments as $payment)

                    <tr>

                        <td>{{ $payment->id }}</td>

                        <td>{{ $payment->plan_name }}</td>

                        <td>₹{{ $payment->amount }}</td>

                        <td>

                            @if($payment->status == 'paid')
                                <span class="badge bg-success">
                                    Paid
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
                        <td colspan="6" class="text-center">
                            No Payment History Found
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

            {{ $payments->links() }}

        </div>

    </div>

</div>

@endsection
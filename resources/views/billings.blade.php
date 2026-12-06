<div class="billings">
    <h2>Billings</h2>

    @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
    @endif
    @if (session('message'))
        <p role="status">{{ session('message') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Billing ID</th>
                <th>Profile</th>
                <th>Amount Due</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Date</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($billings as $billing)
                <tr>
                    <td>{{ $billing->BillingId }}</td>
                    <td>{{ $billing->FirstName }} {{$billing->LastName}}</td>
                    <td>{{ $billing->AmountDue }}</td>
                    <td>{{ $billing->PaymentMethod }}</td>
                    <td>{{ $billing->Status }}</td>
                    <td>{{ $billing->Date }}</td>
                    <td>
                        <form action="{{ route('billings.show', $billing->BillingId) }}" method="GET">
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No billings found.</td>
                </tr>
            @endforelse
        </tbody>
        
    </table>

    <form action="{{ route('billing.generation') }}" method="POST">
        @csrf
        <button type="submit">Generate Billing</button>
    </form>

</div>

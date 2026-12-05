<div class="billings">
    <h2>Billings</h2>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif
    @if (session('message'))
        <p>{{ session('message') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Billing ID</th>
                <th>Profile ID</th>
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
                    <td>{{ $billing->ProfileId }}</td>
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
</div>

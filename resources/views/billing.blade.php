<div class="billing">
    <h2>Update Billing</h2>

    @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
    @endif
    @if (session('message'))
        <p role="status">{{ session('message') }}</p>
    @endif

    <p>Billing ID: {{ $billing->BillingId }}</p>
    <p>Profile ID: {{ $billing->ProfileId }}</p>
    <p>Amount Due: {{ $billing->AmountDue }}</p>
    <p>Payment Method: {{ $billing->PaymentMethod }}</p>

    <form action="/healthManagementSystem/public/index.php/billings/{{ $billing->BillingId }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Pending" {{ old('status', $billing->Status) === 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Paid" {{ old('status', $billing->Status) === 'Paid' ? 'selected' : '' }}>Paid</option>
                <option value="Warning" {{ old('status', $billing->Status) === 'Warning' ? 'selected' : '' }}>Warning</option>
            </select>
        </div>

        <div>
            <label for="date">Date</label>
            <input id="date" type="date" name="date" value="{{ old('date', $billing->Date) }}" disabled required>
        </div>

        <button type="submit">Update</button>
    </form>
</div>

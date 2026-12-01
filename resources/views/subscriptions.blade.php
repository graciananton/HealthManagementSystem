<div class="subscriptions">
    @if (session('error') || session('message'))
        <div>
            @if (session('error'))
                <p role="alert">{{ session('error') }}</p>
            @endif
            @if (session('message'))
                <p role="status">{{ session('message') }}</p>
            @endif
        </div>
    @endif
    <br/>
   
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Release Frequency</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @if (count($subscriptions) > 0)
                @foreach ($subscriptions as $subscription)
                    <tr>
                        <td>{{ $subscription->Category }}</td>
                        <td>{{ $subscription->ReleaseFrequency }}</td>
                        <td>
                            <form method="POST" action="/healthManagementSystem/public/subscriptions">
                                @csrf
                                <input type="hidden" name="subscriptionId" value="{{ $subscription->SubscriptionId }}">
                                @if ($subscription->ProfileId === null)
                                    @method('PUT')
                                    <button type="submit">Register</button>
                                @else
                                    @method('DELETE')
                                    <button type="submit">Unregister</button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="3">No subscriptions found.</td>
                </tr>
            @endif
        </tbody>
    </table>
    <p>Each Subscription has a fixed cost of $5 that is billed bi-weekly.</p>
</div>
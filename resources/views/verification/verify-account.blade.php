<span>20 DH</span>

<form id="payment-form">
    <div id="card-element" class="mt-2"></div>

    <button type="submit" class="mt-4">
        Pay
    </button>

    <div id="card-errors" class="mt-2 text-red-500"></div>
</form>

<script src="https://js.stripe.com/v3/"></script>

<script>
    const stripe = Stripe("{{ config('services.stripe.key') }}");

    const elements = stripe.elements();

    const card = elements.create('card');
    card.mount('#card-element');

    const form = document.getElementById('payment-form');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const {error, paymentMethod} = await stripe.createPaymentMethod({
            type: 'card',
            card: card,
            billing_details: {
                name: '{{ auth()->user()->name }}',
            },
        });

        if (error) {
            document.getElementById('card-errors').textContent = error.message;
            return;
        }

        const response = await fetch('{{ route("payment.process") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                payment_method: paymentMethod.id
            })
        });

        const data = await response.json();

        if (!data.success) {
            document.getElementById('card-errors').textContent = data.error;
            return;
        }

        const {error: confirmError, paymentIntent} = await stripe.confirmCardPayment(
            data.paymentIntent.client_secret
        );

        if (confirmError) {
            document.getElementById('card-errors').textContent = confirmError.message;
        } else if (paymentIntent.status === 'succeeded') {
            alert('Payment successful!');
        }
    });
</script>

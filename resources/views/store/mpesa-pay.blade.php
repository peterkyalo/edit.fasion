@extends('store.layouts.app')

@section('title', 'Pay with M-Pesa | EDIT. Fashion')
@section('content')
<section class="max-w-[780px] mx-auto px-4 py-10 md:py-16">
    <div class="grid md:grid-cols-[1fr_280px] gap-6 items-start">
        <div class="bg-white border border-hairline p-6 sm:p-8">
            <div class="flex items-center gap-3 border-b border-hairline pb-5">
                <div class="w-12 h-12 rounded-full bg-[#2e7d32] text-white grid place-items-center font-black">M</div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-muted">Secure payment</p>
                    <h1 class="text-2xl font-black uppercase">Pay with M-Pesa</h1>
                </div>
            </div>

            <p class="text-sm text-muted mt-5">Enter the M-Pesa number that should receive the prompt. Your order will be confirmed automatically after payment.</p>

            <form id="mpesa-form" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="order_number" value="{{ $order->order_number }}">
                <div>
                    <label for="mpesa-phone" class="field-label">M-Pesa phone number</label>
                    <input id="mpesa-phone" name="phone" type="tel" value="{{ $order->phone }}" placeholder="0712 345 678" required class="field h-12 text-lg">
                </div>
                <button id="mpesa-submit" type="submit" class="btn-dark w-full h-12 text-xs">SEND STK PUSH</button>
            </form>

            <div id="mpesa-message" class="hidden mt-5 border-l-4 p-4 text-sm"></div>
            <button id="mpesa-simulate" type="button" class="hidden btn-bag w-full mt-4 text-xs">CONFIRM PAYMENT (DEMO)</button>

            <form action="{{ route('mpesa.cancel', $order) }}" method="POST" class="mt-5">
                @csrf
                <button type="submit" class="text-xs underline text-muted">Cancel payment</button>
            </form>
        </div>

        <aside class="bg-surface p-5">
            <p class="text-[10px] font-black uppercase tracking-widest text-muted">Order summary</p>
            <p class="font-black mt-2">{{ $order->order_number }}</p>
            <div class="border-t border-hairline mt-4 pt-4 flex justify-between items-end">
                <span class="text-xs text-muted">Total</span>
                <strong class="text-xl">{{ money($order->total) }}</strong>
            </div>
            <p class="mt-5 text-[11px] text-muted">Gateway: <strong class="uppercase">{{ $mode }}</strong></p>
        </aside>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('mpesa-form');
    const submit = document.getElementById('mpesa-submit');
    const message = document.getElementById('mpesa-message');
    const simulate = document.getElementById('mpesa-simulate');
    let payment = null;
    let statusTimer = null;

    const showMessage = (text, error = false) => {
        message.textContent = text;
        message.className = 'mt-5 border-l-4 p-4 text-sm ' + (error ? 'border-sale bg-[#fff0f4] text-sale' : 'border-bag bg-[#edf8f1] text-bag');
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        submit.disabled = true;
        submit.textContent = 'SENDING...';
        try {
            const response = await fetch('{{ route('mpesa.initiate') }}', {
                method: 'POST',
                headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                body: new FormData(form),
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.message || 'Unable to start M-Pesa payment.');
            payment = data;
            showMessage(data.message);
            if (data.mode === 'demo') {
                simulate.classList.remove('hidden');
            } else {
                statusTimer = setInterval(checkStatus, 4000);
            }
        } catch (error) {
            showMessage(error.message, true);
        } finally {
            submit.disabled = false;
            submit.textContent = 'SEND STK PUSH';
        }
    });

    async function checkStatus() {
        if (!payment) return;
        const response = await fetch(payment.status_url, {headers: {'Accept': 'application/json'}});
        const data = await response.json();
        if (data.status === 'success') {
            clearInterval(statusTimer);
            window.location.href = data.confirmation_url;
        } else if (['failed', 'cancelled'].includes(data.status)) {
            clearInterval(statusTimer);
            showMessage(data.result_desc || 'Payment was not completed.', true);
        }
    }

    simulate.addEventListener('click', async () => {
        if (!payment) return;
        const response = await fetch(payment.simulate_url, {
            method: 'POST',
            headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
        });
        const data = await response.json();
        if (data.status === 'success') window.location.href = data.confirmation_url;
    });
});
</script>
@endsection

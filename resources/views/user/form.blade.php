@extends('layouts.main')

@section('title', $tipo === 'cotacao' ? 'Fazer Cota��o' : 'Pedido de Servi�o')

@section('content')
<div style="max-width:900px;margin:20px auto;background:white;padding:20px;border-radius:8px;">
    <h2>{{ $tipo === 'cotacao' ? 'Gerar Cota��o' : 'Pedido de Servi�o' }}</h2>

<form action="{{ $tipo === 'cotacao' ? route('cotacao.gerar') : route('pedido.enviar') }}" method="POST">
    @csrf

    <label>Nome completo</label>
    <input type="text" name="nome" class="input" required>

    <label>Endere�o Eletronico</label>
    <input type="email" name="email" class="input" required>

    <label>Numero de Telefone</label>
    <input type="text" name="telefone" class="input" required>

    <label>Endere�o Fisico Atual</label>
    <input type="text" name="endereco" class="input">

<label>Numero de Telefone Alternativo</label>
    <input type="text" name="endereco" class="input">

<label>Observa��es</label>
    <input type="text" name="endereco" class="input">

    <hr>

    <h3>LAVAGEM</h3>
    @php
        $lavagem = [
            ['name'=>'Lavagem comum','description'=>'Camisetas, cal�as, vestidos, jeans, camisolas, camisas','price'=>100,'time'=>25],
            ['name'=>'Lavagem delicada','description'=>'Seda, linho, roupas de beb�','price'=>120,'time'=>40],
            ['name'=>'Lavagem pesada','description'=>'Cobertores, colchas, edredons, cortinas','price'=>300,'time'=>180],
            ['name'=>'Lavagem roupas de cama, mesa e banho','description'=>'Len��is, fronhas, toalhas de mesa, toalhas de banho, panos de cozinha','price'=>150,'time'=>120],
            ['name'=>'Lavagem de uniformes','description'=>'Empresas e escolas','price'=>120,'time'=>90],
        ];
    @endphp
    @foreach($lavagem as $s)
        <div style="margin:6px 0;">
            <input type="checkbox" name="services[]" value="{{ $s['name'] }}" data-price="{{ $s['price'] }}" data-time="{{ $s['time'] }}" class="service-checkbox">
            <b>{{ $s['name'] }}</b> � {{ $s['description'] }}
            <small class="service-time" style="display:none;">Tempo estimado: {{ $s['time'] }} min</small>
        </div>
    @endforeach

    <h3>SECAGEM</h3>
    @php
        $secagem = [
            ['name'=>'Secagem normal ao ar-livre','price'=>50,'time'=>90],
            ['name'=>'Secagem com m�quina','price'=>120,'time'=>40],
        ];
    @endphp
    @foreach($secagem as $s)
        <div style="margin:6px 0;">
            <input type="checkbox" name="services[]" value="{{ $s['name'] }}" data-price="{{ $s['price'] }}" data-time="{{ $s['time'] }}" class="service-checkbox">
            <b>{{ $s['name'] }}</b>
            <small class="service-time" style="display:none;">Tempo estimado: {{ $s['time'] }} min</small>
        </div>
    @endforeach

    <h3>ENGOMAGEM</h3>
    @php
        $engomagem = [
            ['name'=>'Engomagem com ferro quente','price'=>130,'time'=>90],
            ['name'=>'Engomagem com ferro a vapor','price'=>260,'time'=>180],
        ];
    @endphp
    @foreach($engomagem as $s)
        <div style="margin:6px 0;">
            <input type="checkbox" name="services[]" value="{{ $s['name'] }}" data-price="{{ $s['price'] }}" data-time="{{ $s['time'] }}" class="service-checkbox">
            <b>{{ $s['name'] }}</b>
            <small class="service-time" style="display:none;">Tempo estimado: {{ $s['time'] }} min</small>
        </div>
    @endforeach

    <div style="margin:10px 0;">
        <label>Quantidade (kg ou pe�as)</label>
        <input type="number" name="quantidade" id="quantity" value="1" min="1" style="width:120px;padding:8px;">
    </div>

    <div style="margin:10px 0;">
        <label><input type="checkbox" name="pickup" id="pickup" data-price="50"> Recolha - 50 MZN</label><br>
            <label><input type="checkbox" name="delivery" id="delivery" data-price="70"> Entrega - 70 MZN</label>
    </div>

    <p>Total estimado: <strong id="totalPrice">0</strong> MZN</p>
    <p>Tempo estimado: <strong id="totalTime">0h 0m</strong></p>

    <button type="submit" style="background:#0a57a2;color:#fff;padding:12px 16px;border:none;border-radius:6px;">
        {{ $tipo === 'cotacao' ? 'Gerar Cota��o (PDF)' : 'Enviar Pedido para Avalia��o' }}
    </button>
</form>

<script>
(function(){
    const checkboxes = document.querySelectorAll('.service-checkbox');
    const qtyEl = document.getElementById('quantity');
    const totalPriceEl = document.getElementById('totalPrice');
    const totalTimeEl = document.getElementById('totalTime');
    const pickupEl = document.getElementById('pickup');
    const deliveryEl = document.getElementById('delivery');

    function formatTime(mins){
        const h = Math.floor(mins/60);
        const m = mins % 60;
        return `${h}h ${m}m`;
    }

    function update(){
        let total = 0;
        let minutes = 0;

        checkboxes.forEach(cb => {
            const timeEl = cb.parentElement.querySelector('.service-time');
            if(cb.checked){
                total += parseFloat(cb.dataset.price) || 0;
                minutes += parseInt(cb.dataset.time) || 0;
                if(timeEl) timeEl.style.display = 'inline';
            } else {
                if(timeEl) timeEl.style.display = 'none';
            }
        });

        if(pickupEl.checked) total += parseFloat(pickupEl.dataset.price);
        if(deliveryEl.checked) total += parseFloat(deliveryEl.dataset.price);

        const qty = parseInt(qtyEl.value) || 1;
        total *= qty;
        minutes *= qty;

        totalPriceEl.textContent = total.toFixed(2);
        totalTimeEl.textContent = formatTime(minutes);
    }

    checkboxes.forEach(cb => cb.addEventListener('change', update));
    qtyEl.addEventListener('input', update);
    pickupEl.addEventListener('change', update);
    deliveryEl.addEventListener('change', update);

    update();
})();
</script>
@endsection

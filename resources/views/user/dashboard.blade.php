@extends('layouts.main')

@section('title','Dashboard')

@section('content')
<div style="max-width:1000px;margin:30px auto;">
    <h1 style="color:#1e3f69;">Seu Painel de Controlo</h1>

<div style="margin-top:20px; display:flex; gap:20px;">
    <a href="{{ route('form.cotacao') }}"
       style="background:#0a57a2;color:white;padding:12px 18px;border-radius:6px;text-decoration:none;">
        Fazer Cota��o
    </a>

    <a href="{{ route('form.pedido') }}"
       style="background:#138d5a;color:white;padding:12px 18px;border-radius:6px;text-decoration:none;">
        Fazer Pedido de Servi�o
    </a>
</div>
</div>
  </div>

    {{-- ===================== �REA DE PROMO��ES ===================== --}}
    <div style="background:#fff;border:1px solid #ddd;border-radius:8px;padding:18px;margin-bottom:25px;">
        <h3 style="margin-bottom:10px;">Promo��es Dispon�veis</h3>

        <p>Servi�os conclu�dos: <strong>{{ $completedCount }}</strong></p>

        <div style="display:flex; gap:20px; flex-wrap:wrap; margin-top:15px;">

            {{-- Cupom 5% --}}
            <button 
                @if($completedCount < 3) disabled @endif
                style="padding:12px 18px;border-radius:8px;border:none;
                       background:{{ $completedCount >= 3 ? '#1e3f69' : '#9da8b5' }};
                       color:white;cursor:{{ $completedCount >= 3 ? 'pointer' : 'not-allowed' }};">
                Desconto 5% (3 servi�os)
            </button>

            {{-- Cupom 10% --}}
            <button 
                @if($completedCount < 5) disabled @endif
                style="padding:12px 18px;border-radius:8px;border:none;
                       background:{{ $completedCount >= 5 ? '#1e3f69' : '#9da8b5' }};
                       color:white;cursor:{{ $completedCount >= 5 ? 'pointer' : 'not-allowed' }};">
                Desconto 10% (5 servi�os)
            </button>

        </div>

        @if($completedCount < 3)
            <p style="margin-top:10px;color:#666;">Voc� precisa completar mais {{ 3 - $completedCount }} servi�o(s) para desbloquear o desconto de 5%.</p>
        @elseif($completedCount < 5)
            <p style="margin-top:10px;color:#666;">Faltam {{ 5 - $completedCount }} servi�o(s) para desbloquear o desconto de 10%.</p>
        @else
            <p style="margin-top:10px;color:green;">Todos os descontos est�o dispon�veis!</p>
        @endif
    </div>

    <div style="display:flex; gap:20px; flex-wrap:wrap;">

        
        {{-- ===================== MEUS PEDIDOS ===================== --}}
        <div style="flex:1; min-width:360px; background:#fff;padding:18px;border-radius:8px;border:1px solid #ddd;">
            <h3>Meus Pedidos</h3>

            <p>Nenhum pedido ainda.</p>
       

            @foreach($orders as $o)
                <div style="border-bottom:1px solid #eee;padding:8px 0;">
                    <strong>#{{ $o->id }}</strong> � {{ ucfirst($o->status) }} � {{ number_format($o->total_price,2) }} MZN
                    <br>
                    <small>Pedido: {{ $o->created_at->format('d/m/Y H:i') }}</small>
                    <br>
                    <a href="{{ route('admin.order.detail', $o->id) }}" style="color:#0a57a2;">Ver detalhes</a>
                </div>
            @endforeach
        </div>
    </div>


    {{-- ===================== SERVI�OS REALIZADOS ===================== --}}
    <div style="margin-top:30px;background:#fff;padding:18px;border-radius:8px;border:1px solid #ddd;">
        <h3>Servi�os Realizados</h3>

        @if($completedServices->count() == 0)
            <p>Nenhum servi�o conclu�do ainda.</p>
        @else
            @foreach($completedServices as $cs)
                <div style="border-bottom:1px solid #eee;padding:10px 0;">
                    <strong>Pedido #{{ $cs->id }}</strong><br>
                    Valor: {{ number_format($cs->total_price,2) }} MZN<br>
                    Tempo estimado: {{ $cs->estimated_minutes }} min<br>
                    Data: {{ $cs->created_at->format('d/m/Y H:i') }}<br>

                    <a href="{{ route('admin.order.detail', $cs->id) }}" style="color:#0a57a2;">
                        Ver relat�rio completo
                    </a>
                </div>
            @endforeach
        @endif
    </div>
</div>

<script>
(function(){
    const checkboxes = document.querySelectorAll('input[name="services[]"]');
    const qtyEl = document.getElementById('quantity');
    const totalPriceEl = document.getElementById('totalPrice');
    const totalTimeEl = document.getElementById('totalTime');

    function formatTime(mins){
        const h = Math.floor(mins/60);
        const m = mins % 60;
        return `${h}h ${m}m`;
    }

    function update(){
        let total = 0;
        let minutes = 0;

        checkboxes.forEach(cb => {
            if(cb.checked){
                total += parseFloat(cb.dataset.price) || 0;
                minutes += parseInt(cb.dataset.time) || 0;
            }
        });

        total *= (parseInt(qtyEl.value) || 1);

        totalPriceEl.textContent = total.toFixed(2);
        totalTimeEl.textContent = formatTime(minutes);
    }

    checkboxes.forEach(cb => cb.addEventListener('change', update));
    qtyEl.addEventListener('input', update);
    update();
})();
</script>

@endsection

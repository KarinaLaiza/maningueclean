@extends('layouts.main')

@section('content')

<div id="orcamento" style="padding: 40px 20px; background: #f5f5f5;">

    <h2 style="text-align:center; margin-bottom:30px;">Pe�a seu Or�amento Online</h2>

    <p style="text-align:center; margin-bottom:20px;">
        Escolha os servi�os abaixo e veja o valor total automaticamente.
    </p>

    <div style="max-width:700px; margin:0 auto; background:#fff; padding:20px; border-radius:10px;">

        <form id="formOrcamento">

            <!-- Lavagem comum -->
            <label><b>Lavagem comum (100 MZN/kg)</b></label>
            <input type="number" min="0" id="lavagem_comum" class="form-control" placeholder="Quilos">

            <!-- Lavagem delicada -->
            <br>
            <label><b>Lavagem delicada (150 MZN/kg)</b></label>
            <input type="number" min="0" id="lavagem_delicada" class="form-control" placeholder="Quilos">

            <!-- Lavagem pesada -->
            <br>
            <label><b>Cobertores (300 MZN por pe�a)</b></label>
            <input type="number" min="0" id="cobertores" class="form-control" placeholder="Quantidade">

            <br>
            <label><b>Edredons (400 MZN por pe�a)</b></label>
            <input type="number" min="0" id="edredons" class="form-control" placeholder="Quantidade">

            <!-- Engomagem -->
            <br>
            <label><b>Pe�as para engomar (50 MZN por pe�a)</b></label>
            <input type="number" min="0" id="engomar" class="form-control" placeholder="Quantidade">

            <br><br>

            <h3>Total: <span id="total">0</span> MZN</h3>

            <br>

            <button type="button" onclick="submeterOrcamento()" style="padding:10px 20px; background:#3498db; color:#fff; border:none; border-radius:6px;">
                Submeter Pedido
            </button>

        </form>

    </div>

</div>

<script>
function calcular() {
    let total = 0;

    total += (document.getElementById('lavagem_comum').value || 0) * 100;
    total += (document.getElementById('lavagem_delicada').value || 0) * 150;
    total += (document.getElementById('cobertores').value || 0) * 300;
    total += (document.getElementById('edredons').value || 0) * 400;
    total += (document.getElementById('engomar').value || 0) * 50;

    document.getElementById('total').innerText = total;
}

document.querySelectorAll("input").forEach(input => {
    input.addEventListener("input", calcular);
});

function submeterOrcamento() {
    window.location.href = "/login";
}
</script>

@endsection

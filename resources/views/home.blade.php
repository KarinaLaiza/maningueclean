@extends('layouts.main')

@section('title', 'ManingueClean')

@section('content')

<!-- Sobre Nós -->
<section id="sobre">
    <h2>Sobre Nós</h2>
    <p>
        Somos uma lavandaria moçambicana criada para facilitar a vida de quem precisa de roupas sempre limpas, cheirosas e prontas para usar — sem perder tempo, sem complicações e sem pagar caro. Nascemos com o propósito de oferecer um serviço rápido, prático e eficiente, com foco em qualidade e atendimento profissional. Aqui, cada peça é tratada com cuidado, desde o recebimento até a entrega. Trabalhamos com detergente OMO, amaciante Comfort e equipamentos adequados para garantir resultados impecáveis, respeitando todos os tipos de tecido.
        Atendemos desde clientes individuais até empresas que precisam terceirizar a lavagem de uniformes, roupas de cama ou peças delicadas. Mais do que lavar roupas, lavamos preocupações. Oferecemos preços acessíveis, pacotes completos, descontos para clientes frequentes e a opção de serviço por quilo — tudo pensado para simplificar o dia a dia e garantir uma experiência de confiança e comodidade.
    </p>
</section>

<!-- Serviços -->
<section id="servicos">
    <h2>Serviços</h2>

    <div class="service-card">
        <h3>1. Lavagem de Roupas Comuns</h3>
        <p>Lavagem de camisetas, calças, vestidos, camisas e roupas íntimas.</p>
        <p>Preço: Lavagem e secagem: 100 MZN/kg | Somente lavagem: 70 MZN/kg</p>
    </div>

    <div class="service-card">
        <h3>2. Lavagem de Roupas Delicadas</h3>
        <p>Roupas que exigem cuidados especiais, como seda, linho e roupas de bebê.</p>
        <p>Preço: Lavagem e secagem: 150 MZN/kg | Somente lavagem: 120 MZN/kg</p>
    </div>

    <div class="service-card">
        <h3>3. Lavagem de Roupas Pesadas</h3>
        <p>Jeans, casacos, cobertores, colchas, edredons e cortinas.</p>
        <p>Preços: Cobertores e colchas: 300 MZN/peça | Cortinas: 250 MZN/par | Edredons: 400 MZN/peça</p>
    </div>

    <div class="service-card">
        <h3>4. Engomagem (Passagem de Roupas)</h3>
        <p>Roupas sociais e uniformes impecáveis.</p>
        <p>Preços: Camisas/blusas: 50 MZN | Calças/saia: 60 MZN | Vestidos: 70 MZN | Roupas infantis: 30 MZN</p>
    </div>

    <div class="service-card">
        <h3>5. Lavagem de Roupas de Cama, Mesa e Banho</h3>
        <p>Lençóis, fronhas, toalhas de mesa, toalhas de banho, panos de cozinha.</p>
        <p>Preços: Lençóis: 150 MZN/conjunto | Fronhas: 50 MZN/par | Toalhas mesa: 100 MZN/peça | Toalhas banho: 70 MZN/peça | Panos cozinha: 30 MZN/peça</p>
    </div>

    <div class="service-card">
        <h3>6. Lavagem e Engomagem de Uniformes</h3>
        <p>Para empresas e escolas.</p>
        <p>Preços: Uniformes de trabalho: 120 MZN/conjunto | Uniformes escolares: 80 MZN/conjunto</p>
    </div>

    <div class="service-card">
        <h3>7. Lavagem a Seco</h3>
        <p>Roupas que não podem ser lavadas com água, como ternos e roupas de festa.</p>
        <p>Preços: Ternos/blazers: 350 MZN/peça | Vestidos festa: 400 MZN/peça | Casacos lã: 300 MZN/peça</p>
    </div>

    <div class="service-card">
        <h3>8. Lavagem de Artigos Especiais</h3>
        <p>Tapetes, almofadas, pelúcias e sacos de dormir.</p>
        <p>Preços: Tapetes pequenos: 200 MZN | Tapetes grandes: 500 MZN | Almofadas: 50 MZN | Pelúcias: 70 MZN | Sacos dormir: 250 MZN</p>
    </div>

    <div class="service-card">
        <h3>9. Pequenos Reparos em Roupas</h3>
        <p>Costura de pequenos defeitos, botões, zíperes e bainhas.</p>
        <p>Preços: Botões: 30 MZN | Troca de zíper: 100 MZN | Ajuste de bainha: 50 MZN</p>
    </div>

    <div class="service-card">
        <h3>10. Coleta e Entrega em Domicílio</h3>
        <p>Serviço de coleta e entrega na residência ou escritório do cliente.</p>
        <p>Preços: Dentro da cidade: 200 MZN | Fora do centro urbano: 300 MZN</p>
    </div>

    <h3>Pacotes e Promoções</h3>
    <div class="service-card">
        <p>Pacote Semanal: até 10 kg por semana - 800 MZN</p>
        <p>Pacote Mensal: até 40 kg por mês - 3.000 MZN</p>
        <p>Descontos de Fidelidade: 5% após o terceiro serviço, 10% após o quinto serviço</p>
    </div>

</section>

<!-- Orçamento -->
<section id="orcamento">
    <h2>Orçamento</h2>
    <form action="{{ route('orders.store') }}" method="POST">
    @csrf


        <label>Quantidade (kg):</label>
        <input type="number" id="quantidade" name="quantidade" value="1" min="1"><br><br>

        <label>Escolha os serviços:</label><br>

        <input type="checkbox" name="servicos[]" value="lavagem_comum" data-preco="100" id="lavagem_comum">
        <label for="lavagem_comum">Lavagem de Roupas Comuns - 100 MZN/kg</label><br>

        <input type="checkbox" name="servicos[]" value="lavagem_delicada" data-preco="150" id="lavagem_delicada">
        <label for="lavagem_delicada">Lavagem de Roupas Delicadas - 150 MZN/kg</label><br>

        <input type="checkbox" name="servicos[]" value="lavagem_pesada" data-preco="300" id="lavagem_pesada">
        <label for="lavagem_pesada">Lavagem de Roupas Pesadas - 300 MZN/peça</label><br>

        <input type="checkbox" name="servicos[]" value="engomagem" data-preco="50" id="engomagem">
        <label for="engomagem">Engomagem - 50 MZN/kg</label><br>

        <input type="checkbox" name="servicos[]" value="secagem" data-preco="20" id="secagem">
        <label for="secagem">Secagem - 20 MZN/kg</label><br><br>

        <p>Total: <span id="total">0</span> MZN</p>

        <button type="submit">Solicitar Orçamento</button>
    </form>
</section>

<!-- Contacto -->
<section id="contacto">
    <h2>Contacto</h2>
    <p>Telefone: 850717520</p>
    <p>Email: karinalaizajose560@gmail.com</p>
    <p>Endereço: Rua General Vieira da Rocha - Pioneiros, Beira</p>
</section>

<!-- Script para cálculo do orçamento -->
<script>
const quantidadeInput = document.getElementById('quantidade');
const servicosInputs = document.querySelectorAll('input[name="servicos[]"]');
const totalSpan = document.getElementById('total');

function atualizarTotal() {
    const quantidade = parseInt(quantidadeInput.value) || 1;
    let total = 0;

    servicosInputs.forEach(input => {
        if (input.checked) {
            total += parseFloat(input.dataset.preco);
        }
    });

    totalSpan.textContent = total * quantidade;
}

// Eventos
quantidadeInput.addEventListener('input', atualizarTotal);
servicosInputs.forEach(input => input.addEventListener('change', atualizarTotal));

atualizarTotal();
</script>


@endsection

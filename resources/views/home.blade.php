@extends('layouts.main')

@section('title', 'ManingueClean')

@section('content')

<!-- Sobre Nós -->
<section id="sobre">
    <h1>Sobre Nós</h1>
    <p>
        Somos uma </strong>lavandaria moçambicana</strong> criada para facilitar a vida de quem precisa de roupas sempre limpas, cheirosas e prontas para usar — sem perder tempo, sem complicações e sem pagar caro. Nascemos com o propósito de oferecer um serviço rápido, prático e eficiente, com foco em qualidade e atendimento profissional. Aqui, cada peça é tratada com cuidado, desde o recebimento até a entrega. Trabalhamos com detergente OMO, amaciante Comfort e equipamentos adequados para garantir resultados impecáveis, respeitando todos os tipos de tecido.
        Atendemos desde clientes individuais até empresas que precisam terceirizar a lavagem de uniformes, roupas de cama ou peças delicadas. Mais do que lavar roupas, lavamos preocupações. Oferecemos preços acessíveis, pacotes completos, descontos para clientes frequentes e a opção de serviço por quilo — tudo pensado para simplificar o dia a dia e garantir uma experiência de confiança e comodidade.
    </p>
</section>

<!-- Servi�os -->
<section id="servicos">
    <h1>Serviços</h1>

    <div class="service-grid">
        <!-- 1. Lavagem de Roupas Comuns -->
        <div class="service-card">
            <div class="service-content">
                <div class="service-img">
                    <img src="{{ asset('imagens/lavagem_comum.jpg') }}" alt="Lavagem Comum">
                </div>
                <div class="service-text">
                    <h3>Lavagem de Roupas Comuns</h3>
                    <p>Lavagem de camisetas, calças, vestidos, camisas e roupas intimas.</p>
                    <p><strong>Preço:</strong> Lavagem e secagem: 150 MZN/kg | Somente lavagem: 100 MZN/kg</p>
                    <a href="#orcamento" class="btn">Solicitar Orçamento</a>
                </div>
            </div>
        </div>

          
        <!-- 2. Lavagem de Roupas Delicadas -->
        <div class="service-card">
            <div class="service-content">
                <div class="service-img">
                    <img src="{{ asset('imagens/lavagem_delicada.jpg') }}" alt="Lavagem Delicada">
                </div>
                <div class="service-text">
                    <h3>Lavagem de Roupas Delicadas</h3>
                    <p>Roupas que exigem cuidados especiais, como seda, linho e roupas de bebé.</p>
                    <p><strong>Preço:</strong> Lavagem e secagem: 190 MZN/kg | Somente lavagem: 120 MZN/kg</p>
                    <a href="#orcamento" class="btn">Solicitar Orçamento</a>
                </div>
            </div>
        </div

        <!-- 3. Lavagem de Roupas Pesadas -->
        <div class="service-card">
            <div class="service-content">
                <div class="service-img">
                    <img src="{{ asset('imagens/lavagem_pesada.webp') }}" alt="Lavagem Pesada">
                </div>
                <div class="service-text">
                    <h3>Lavagem de Roupas Pesadas</h3>
                    <p>Jeans, casacos, cobertores, colchas, edredons e cortinas.</p>
                    <p><strong>Preços:</strong> Cobertores e colchas: 300 MZN/peça | Cortinas: 250 MZN/par | Edredons: 400 MZN/peça</p>
                    <a href="#orcamento" class="btn">Solicitar Orçamento</a>
                </div>
            </div>
        </div>

        <!-- 4. Engomagem -->
        <div class="service-card">
            <div class="service-content">
                <div class="service-img">
                    <img src="{{ asset('imagens/engomagem.webp') }}" alt="Engomagem">
                </div>
                <div class="service-text">
                    <h3>Engomagem (Passagem de Roupas)</h3>
                    <p>Roupas sociais e uniformes impecáveis.</p>
                    <p><strong>Preços:</strong> Camisas/blusas: 50 MZN | Calças/saia: 60 MZN | Vestidos: 70 MZN | Roupas infantis: 30 MZN</p>
                    <a href="#orcamento" class="btn">Solicitar Orçamento</a>
                </div>
            </div>
        </div>

        <!-- 5. Lavagem de Roupas de Cama, Mesa e Banho -->
        <div class="service-card">
            <div class="service-content">
                <div class="service-img">
                    <img src="{{ asset('imagens/cama_banho.webp') }}" alt="Roupas de Cama e Banho">
                </div>
                <div class="service-text">
                    <h3>Lavagem de Roupas de Cama, Mesa e Banho</h3>
                    <p>Lençõis, fronhas, toalhas de mesa, toalhas de banho, panos de cozinha.</p>
                    <p><strong>Preços:</strong> Lençõis: 150 MZN/conjunto | Fronhas: 50 MZN/par | Toalhas mesa: 100 MZN/peça | Toalhas banho: 70 MZN/peça | Panos cozinha: 30 MZN/peça</p>
                    <a href="#orcamento" class="btn">Solicitar Orçamento</a>
                </div>
            </div>
        </div>

        <!-- 6. Lavagem e Engomagem de Uniformes -->
        <div class="service-card">
            <div class="service-content">
                <div class="service-img">
                    <img src="{{ asset('imagens/uniformes.jpeg') }}" alt="Uniformes">
                </div>
                <div class="service-text">
                    <h3>Lavagem e Engomagem de Uniformes</h3>
                    <p>Para empresas e escolas.</p>
                    <p><strong>Preços:</strong> Uniformes de trabalho: 120 MZN/conjunto | Uniformes escolares: 80 MZN/conjunto</p>
                    <a href="#orcamento" class="btn">Solicitar Orçamento</a>
                </div>
            </div>
        </div>

    <h2>Pacotes e Promoções</h2>
    <div class="service-grid">
        <div class="service-card">
            <div class="service-content">
                <div class="service-img">
                    <img src="{{ asset('imagens/pacotes.png') }}" alt="Pacotes e Promoções">
                </div>
                <div class="service-text">
                    <h3>Pacotes e Promoções</h3>
                    <p><strong>Pacote Semanal:</strong> até 10 kg por semana - 800 MZN</p>
                    <p><strong>Pacote Mensal:</strong> até 40 kg por mês - 3.000 MZN</p>
                    <p><strong>Descontos de Fidelidade:</strong> 5% após o terceiro serviço, 10% após o quinto serviço</p>
                </div>
            </div>
        </div>

</div>
</section>

<!-- Orçamento -->
<section id="orcamento">
    <h1>Orçamento</h1>

    <form id="orcamento-form" action="{{ route('orders.store') }}" method="POST">
        @csrf

        <label>Escolha os serviços:</label><br>

        <!-- Checkboxes corrigidos -->
        <label><input type="checkbox" name="servicos[]" value="lavagem_comum_de_roupas" data-preco="100"> Lavagem Comum de Roupas</label><br>
        <label><input type="checkbox" name="servicos[]" value="lavagem_comum_de_roupas_e_secagem" data-preco="150"> Lavagem Comum de Roupas e Secagem</label><br>
        <label><input type="checkbox" name="servicos[]" value="lavagem_delicada_de_roupas" data-preco="120"> Lavagem Delicada de Roupas</label><br>
        <label><input type="checkbox" name="servicos[]" value="lavagem_delicada_de_roupas_e_secagem" data-preco="190"> Lavagem Delicada de Roupas e Secagem</label><br>
        <label><input type="checkbox" name="servicos[]" value="lavagem_e_engomagem_de_uniformes_de_trabalho" data-preco="120">  Lavagem e Engomagem de Uniformes de Trabalho</label><br>
        <label><input type="checkbox" name="servicos[]" value="lavagem_e_engomagem_de_uniformes_de_escolares" data-preco="80">  Lavagem e Engomagem de Uniformes Escolares</label><br>
        <label><input type="checkbox" name="servicos[]" value="engomagem_de_roupas_comuns" data-preco="130"> Engomagem de Roupas Comuns</label><br>
        <label><input type="checkbox" name="servicos[]" value="engomagem_de_roupas_delicadas" data-preco="200"> Engomagem de Roupas Delicadas</label><br>
        <label><input type="checkbox" name="servicos[]" value="secagem_ao_ar-livre" data-preco="50"> Secagem ao Ar-livre</label><br>
        <label><input type="checkbox" name="servicos[]" value="secagem_com_maquina_de_secar" data-preco="120"> Secagem com Maquina de Secar</label><br><br>

        <label>Quantidade (kg):</label>
        <input type="number" id="quantidade" name="quantidade" min="1" value="1"><br><br>

        <p>Total: <span id="total">0</span> MZN</p>

        <button type="submit">Solicitar Orçamento</button>
    </form>
</section>

<!-- Contacto -->
<section id="contacto">
    <h1>Contacto</h1>
    
    <p>
        <i class="fab fa-whatsapp"></i>
        <a href="https://wa.me/258850717520" target="_blank" style="text-decoration:none; color:#000;">
            850717520
        </a>
    </p>
    
    <p>
        <i class="fas fa-envelope"></i>
        <a href="mailto:karinalaizajose560@gmail.com" style="text-decoration:none; color:#000;">
            karinalaizajose560@gmail.com
        </a>
    </p>
    
    <p>
        <i class="fas fa-map-marker-alt"></i>
        Rua General Vieira da Rocha - Pioneiros, Beira
    </p>
</section>



<!-- Script cálculo -->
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

quantidadeInput.addEventListener('input', atualizarTotal);
servicosInputs.forEach(input => input.addEventListener('change', atualizarTotal));

atualizarTotal();
</script>

@endsection

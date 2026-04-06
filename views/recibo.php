<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Recibo de Hospedagem</title>
    <link rel="stylesheet" href="../css/recibo.css">
</head>

<body>
    <div class="recibo-container">
        <header>
            <h1>Recibo de Hospedagem</h1>
            <p>Registro de pagamento — uso interno</p>
        </header>

        <section class="dados-hospede">
            <h2>Dados do Hóspede</h2>
            <div class="linha">
                <p><strong>Nome:</strong> <?= htmlentities($dadosHospede->getNome()) ?></p>
                <p><strong>CPF:</strong> <?= htmlentities($dadosHospede->getCpf()) ?></p>
                <p><strong>Telefone:</strong> <?= htmlentities($dadosHospede->getTelefone()) ?></p>
            </div>
        </section>

        <section class="dados-hospedagem">
            <h2>Informações da Hospedagem</h2>
            <div class="linha">
                <p><strong>Data de Entrada:</strong> <?= htmlentities($dadosHospede->getDataEntrada()) ?></p>
                <p><strong>Data de Saída:</strong> <?= htmlentities($dadosHospede->getDataSaida()) ?></p>
                <p><strong>Nº do Quarto:</strong> <?= htmlentities($dadosHospede->getNumQuarto()) ?></p>
            </div>
            <div class="linha">
                <p><strong>Quantidade de Pessoas:</strong> <?= htmlentities($dadosHospede->getQdtPessoas()) ?></p>
                <p><strong>Valor Pago (R$):</strong> <?= htmlentities($dadosHospede->getValorFormat()) ?></p>
            </div>
        </section>

        <section class="assinatura">
            <p>__________________________________________</p>
            <p>Assinatura do Responsável</p>
        </section>

        <footer>
            <p>Emitido em: <?= $data ?></p>
        </footer>
    </div>
</body>

</html>
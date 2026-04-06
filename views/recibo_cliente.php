<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Recibo de Pagamento</title>
    <link rel="stylesheet" href="../css/recibo_cliente.css">
</head>

<body>
    <div class="recibo">
        <header>
            <h1>RECIBO</h1>
            <p>Sistema de Hospedagem</p>
        </header>

        <main>
            <p>
                Recebi(emos) de <strong><?= htmlentities($dadosHospede->getNome()) ?></strong>, portador do CPF
                <strong><?= htmlentities($dadosHospede->getCpf()) ?></strong>, a quantia de
                <strong>R$ <?= htmlentities($dadosHospede->getValorFormat()) ?></strong>,
                referente à hospedagem no quarto <strong>2</strong> durante o período de
                <strong><?= htmlentities($dadosHospede->getDataEntrada()) ?></strong> a <strong><?= htmlentities($dadosHospede->getdataSaida()) ?></strong>, para <strong><?= htmlentities($dadosHospede->getQdtPessoas()) ?> pessoa(s)</strong>.
            </p>

            <p>
                E, para maior clareza, firmo o presente recibo em duas vias de igual teor.
            </p>
        </main>

        <section class="assinatura">
            <p><strong>Gurupi/TO, <?= $data ?></strong></p>
            <div class="linha-assinatura">
                <p>__________________________________________</p>
                <p>Assinatura / Hotel Sistema de Hospedagem</p>
            </div>
        </section>

        <footer>
            <p>Hotel Sistema de Hospedagem — CNPJ: 00.000.000/0001-00</p>
            <p>Endereço: Rua das Palmeiras, 100 - Centro - Gurupi/TO</p>
            <p>Gerenciamento de Clientes</p>
        </footer>
    </div>
</body>

</html>
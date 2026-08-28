<?php
declare(strict_types=1);
require_once 'utilitarios.php';

$clientes = [
    [
        "nome" => "  ANA CLARA SILVA ",
        "cpf" => "123.456.789-00",
        "email" => "ana.clara@email.com",
        "contrato" => 1500.00,
        "ativo" => true
    ],
    [
        "nome" => "Carlos Souza",
        "cpf" => "987.654.321-00",
        "email" => "carlos.souza@email.com",
        "contrato" => 850.50,
        "ativo" => false
    ],
    [
        "nome" => "Cleiton Anderson Ferreira",
        "cpf" => "529.481.736-82",
        "email" => "cleiton.ferreira@email.com",
        "contrato" => 3000.00,
        "ativo" => true
    ],
    [
        "nome" => "Joelma Helena da Cruz ",
        "cpf" => "109.482.357-06",
        "email" => "joelma.helena@email.com",
        "contrato" => 2200.00,
        "ativo" => false
    ],
    [
        "nome" => "Roberto Alencar Mendes",
        "cpf" => "441.523.987-11",
        "email" => "roberto.mendes@email.com",
        "contrato" => 4100.00,
        "ativo" => true
    ],
    [
        "nome" => "Beatriz Albuquerque",
        "cpf" => "302.918.475-00",
        "email" => "beatriz.a@email.com",
        "contrato" => 1250.00,
        "ativo" => true
    ]
];

foreach ($clientes as $index => $cliente) {
    if (trim($cliente['nome']) === "Carlos Souza") {
        aplicarReajuste($clientes[$index]['contrato'], 10.0);
    }
}

$clienteEncontrado = null;
$termoBusca = "";
if (isset($_GET['busca'])) {
    $termoBusca = $_GET['busca'];
    $clienteEncontrado = buscarCliente($clientes, $termoBusca);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM SENAI</title>
    <style>
        body { background-color: blanchedalmond; color: #333; font-family: Arial, sans-serif; margin: 20px; }
        header, .bloco-info, .bloco-resumo { background-color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(165, 12, 58, 0.3); }
        .logo-senai { max-width: 140px; height: auto; margin-top: 5px; display: block; }
        .menu ul { list-style: none; padding: 0; display: flex; gap: 15px; margin-top: 15px; }
        .menu a { text-decoration: none; color: #333; font-weight: bold; padding: 5px 10px; border-radius: 4px; transition: 0.2s; }
        .menu a:hover { background-color: #e6dfd3; color: #333; }
        .busca-container { margin: 15px 0; }
        table { width: 100%; border-collapse: collapse; background-color: white; margin-top: 10px; border-radius: 8px; overflow: hidden; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #e6dfd3; }
        .status-ativo { color: green; font-weight: bold; }
        .status-inativo { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <header>
        <hgroup>
            <h1><em>Cliente</em>s</h1>
            <img src="images.png" alt="Logo SENAI" class="logo-senai">
        </hgroup>

        <nav class="menu">
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="#relatorios">Informações</a></li>
                <li><a href="#contato">Contato</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="bloco-info">
            <h3>Pesquisar Cliente</h3>
            <form method="GET" action="index.php" class="busca-container">
                <select name="busca" onchange="this.form.submit()">
                    <option value="">Selecione um cliente...</option>
                    <?php foreach ($clientes as $cliente): ?>
                        <?php $nomeFormato = formatarNome($cliente['nome']); ?>
                        <option value="<?= $nomeFormato ?>" <?= $termoBusca === $nomeFormato ? 'selected' : '' ?>>
                            <?= $nomeFormato ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <?php if ($termoBusca !== ''): ?>
                <?php if ($clienteEncontrado !== null): ?>
                    <div>
                        <p><strong>Nome:</strong> <?= formatarNome($clienteEncontrado['nome']) ?></p>
                        <p><strong>CPF:</strong> <?= limparCPF($clienteEncontrado['cpf']) ?></p>
                        <p><strong>E-mail:</strong> <?= $clienteEncontrado['email'] ?></p>
                        <p><strong>Contrato:</strong> <?= formatarMoeda($clienteEncontrado['contrato']) ?></p>
                    </div>
                <?php else: ?>
                    <p>Cliente não encontrado.</p>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <section class="bloco-info">
            <h3>Listagem Geral</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>E-mail</th>
                        <th>Contrato</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td><?= formatarNome($cliente['nome']) ?></td>
                            <td><?= limparCPF($cliente['cpf']) ?></td>
                            <td><?= $cliente['email'] ?></td>
                            <td><?= formatarMoeda($cliente['contrato']) ?></td>
                            <td>
                                <?php if ($cliente['ativo']): ?>
                                    <span class="status-ativo">Ativo</span>
                                <?php else: ?>
                                    <span class="status-inativo">Inativo</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section id="relatorios" class="bloco-resumo">
            <h3>Relatório Final</h3>
            <p>Total de Clientes: <?= count($clientes) ?></p>
            <p>Clientes Ativos: <?= contarClientesAtivos($clientes) ?></p>
            <p>Total Ativos: <?= formatarMoeda(calcularTotalContratosAtivos($clientes)) ?></p>
            <p>Média Geral: <?= formatarMoeda(calcularMediaContratos($clientes)) ?></p>
            <p>Maior Contrato: <?= formatarMoeda(obterMaiorContrato($clientes)) ?></p>
        </section>
    </main>

    <footer id="contato" style="margin-top: 40px;">
        <p>CRM Senai Americana</p>
    </footer>
</body>
</html>

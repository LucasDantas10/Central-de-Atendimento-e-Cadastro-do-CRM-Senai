<?php
declare(strict_types=1);

function formatarNome(string $nome): string {
    return ucwords(strtolower(trim($nome)));
}

function limparCPF(string $cpf): string {
    $cpfLimpo = str_replace('.', '', $cpf);
    return str_replace('-', '', $cpfLimpo);
}

function validarCPF(string $cpf): bool {
    $cpfNumerico = limparCPF($cpf);
    return strlen($cpfNumerico) === 11;
}

function validarEmail(string $email): bool {
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    }
    return false;
}

function formatarMoeda(float $valor): string {
    return "R$ " . number_format($valor, 2, ',', '.');
}

function buscarCliente(array $clientes, string $nomeBusca): ?array {
    if ($nomeBusca === '') {
        return null;
    }
    foreach ($clientes as $cliente) {
        $nomeFormatado = formatarNome($cliente['nome']);
        $termoFormatado = formatarNome($nomeBusca);
        if ($nomeFormatado === $termoFormatado) {
            return $cliente;
        }
    }
    return null;
}

function calcularTotalContratosAtivos(array $clientes): float {
    $total = 0.0;
    foreach ($clientes as $cliente) {
        if ($cliente['ativo']) {
            $total += $cliente['contrato'];
        }
    }
    return $total;
}

function calcularMediaContratos(array $clientes): float {
    if (count($clientes) === 0) {
        return 0.0;
    }
    $total = 0.0;
    foreach ($clientes as $cliente) {
        $total += $cliente['contrato'];
    }
    return $total / count($clientes);
}

function contarClientesAtivos(array $clientes): int {
    $ativos = 0;
    foreach ($clientes as $cliente) {
        if ($cliente['ativo']) {
            $ativos++;
        }
    }
    return $ativos;
}

function aplicarReajuste(float &$contrato, float $percentual): void {
    $contrato += $contrato * ($percentual / 100);
}

function obterMaiorContrato(array $clientes): float {
    $maior = 0.0;
    foreach ($clientes as $cliente) {
        if ($cliente['contrato'] > $maior) {
            $maior = $cliente['contrato'];
        }
    }
    return $maior;
}

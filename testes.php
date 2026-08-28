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

echo "<h1>Testes</h1>";

$nome = formatarNome("  ANA CLARA SILVA ");
echo "<p>Formatação de nome: ";
if ($nome === "Ana Clara Silva") {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

$cpf = limparCPF("123.456.789-00");
echo "<p>Limpeza de CPF: ";
if ($cpf === "12345678900") {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

echo "<p>CPF válido: ";
if (validarCPF("12345678900")) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

echo "<p>CPF inválido: ";
if (!validarCPF("123456")) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

echo "<p>E-mail válido: ";
if (validarEmail("teste@email.com")) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

echo "<p>E-mail inválido: ";
if (!validarEmail("email-invalido")) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

$cliente = buscarCliente($clientes, "Carlos Souza");
echo "<p>Busca de cliente existente: ";
if ($cliente !== null) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

$cliente = buscarCliente($clientes, "Maria Oliveira");
echo "<p>Busca de cliente inexistente: ";
if ($cliente === null) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

$contrato = 0.00;
echo "<p>Contrato igual a zero: ";
if ($contrato === 0.00) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

$contrato = 1000.00;
aplicarReajuste($contrato, 10.0);

echo "<p>Reajuste de contrato: ";
if ($contrato === 1100.00) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

$total = calcularTotalContratosAtivos($clientes);

echo "<p>Total dos contratos ativos: ";
if ($total === 9850.00) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

$media = calcularMediaContratos($clientes);

echo "<p>Média dos contratos: ";
if (abs($media - 2150.0833333333) < 0.01) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

$ativos = contarClientesAtivos($clientes);

echo "<p>Quantidade de clientes ativos: ";
if ($ativos === 4) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";

$maior = obterMaiorContrato($clientes);

echo "<p>Maior contrato: ";
if ($maior === 4100.00) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}
echo "</p>";
<?php include('header.php'); ?>
<?php
$data_nascimento = $_POST['data_nascimento'] ?? null;
$xml = simplexml_load_file("signos.xml");

function descobrirSigno($dataNascimento, $signos) {
    if (!$dataNascimento) return null;
    $nascimento = DateTime::createFromFormat('Y-m-d', $dataNascimento);
    $ano = $nascimento->format('Y');

    foreach ($signos->signo as $signo) {
        $inicio = DateTime::createFromFormat('d/m/Y', (string)$signo->dataInicio . "/" . $ano);
        $fim = DateTime::createFromFormat('d/m/Y', (string)$signo->dataFim . "/" . $ano);

        if ($fim < $inicio) $fim->modify('+1 year');

        if ($nascimento >= $inicio && $nascimento <= $fim) {
            return $signo;
        }
    }
    return null;
}

$signoEncontrado = descobrirSigno($data_nascimento, $xml);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seu Signo</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="resultado-container">
        <?php if ($signoEncontrado): ?>
            <h2><?= $signoEncontrado->signoNome ?></h2>
            <p><strong>Período:</strong> <?= $signoEncontrado->dataInicio ?> - <?= $signoEncontrado->dataFim ?></p>
            <p><?= $signoEncontrado->descricao ?></p>
        <?php else: ?>
            <p>Data de nascimento não informada ou signo não encontrado.    </p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
include_once "conexao.php";

// =======================
// PHP: Processa o POST
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Limpa e pega os valores do POST
    $nome_funcionario = trim($_POST['nomeFuncionario'] ?? '');
    $cracha_funcionario = trim($_POST['crachaFuncionario'] ?? '');
    $dia_fato = trim($_POST['diaFato'] ?? '');
    $hora_fato = trim($_POST['horaFato'] ?? '');
    $velocidade_real = trim($_POST['velocidadeReal'] ?? '');
    $velocidade_parametrizada = trim($_POST['velocidadeParametrizada'] ?? '');
    $prefixo_veiculo = trim($_POST['prefixo'] ?? '');
    $linha_veiculo = trim($_POST['linha'] ?? '');
    $setor_veiculo = trim($_POST['setorVeiculo'] ?? '');
    
    // Validação simples
    if ($nome_funcionario && $cracha_funcionario && $dia_fato && $hora_fato) {

        $sql = "INSERT INTO ocorrencia 
                (nome_funcionario, cracha_funcionario, dia_fato, hora_fato, 
                 velocidade_real, velocidade_parametrizada, 
                 prefixo_veiculo, linha_veiculo, setor_veiculo)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        // Prepara a query
        if ($stmt = $mysqli->prepare($sql)) {
            // Vincula os parâmetros
            $stmt->bind_param(
                "sssssssss", 
                $nome_funcionario, 
                $cracha_funcionario, 
                $dia_fato, 
                $hora_fato, 
                $velocidade_real, 
                $velocidade_parametrizada, 
                $prefixo_veiculo, 
                $linha_veiculo, 
                $setor_veiculo
            );

            // Executa
            if ($stmt->execute()) {
                $msg = "Ocorrência cadastrada com sucesso!";
            } else {
                $msg = "Erro ao cadastrar: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $msg = "Erro na preparação da query: " . $mysqli->error;
        }

    } else {
        $msg = "Preencha os campos obrigatórios!";
    }
}
?>

<?php if (!empty($msg)) echo "<p>$msg</p>"; ?>

<form id="formCadastro" method="POST" action="">
    <select name="categoria" id="categoria">
        <option value="">Selecione...</option>
        <option value="cftv">CFTV</option>
        <option value="flits">FLITS</option>
        <option value="moovsec">MOOVSEC</option>
    </select>

    <select name="subCategoria" id="subCategoria" style="display:none;">
      <option value="">Selecione...</option>
    </select>

    <div id="camposSubcategoria"></div>

    <button type="submit" style="margin-top:16px;">Enviar</button>
  </form>

<script src="./src/js/components.js"></script>
 <script src="./src/js/scripts.js"></script>

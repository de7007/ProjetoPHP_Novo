<?php
    namespace Projeto\telas;
    require_once("../DAO/Conexao.php");
    require_once("../DAO/Consultar.php");

    use projeto\DAO\Conexao;
    use projeto\DAO\Consultar;
    //instanciando as variaveis
    $conexao   = new Conexao();
    $consultar = new Consultar();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Consultar</title>
    
</head>
<body>
    <h1>Consultar<h1>
    <form method="POST" class="form-control form-control-sm">
        <div>
            <label for="form-label">CPF: </label>
            <input type="text" class="fomr-control" id="cpf" name="cpf"/>
        </div>
        <button type="submit" class="btn btn-primarys">Consultar
            <?php $consultar->ConsultarCliente($conexao, $_POST['cpf']); ?>
        </button>
    </form>

</body>
</html>
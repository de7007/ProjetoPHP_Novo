<?php
    namespace Projeto\DAO;
    require_once("../DAO/conexao.php");
    use Projeto\DAO\Conexao;

    class Excluir{
        function excluirCliente(Conexao $conexao,string $cpf){
            try{
                $conn = $conexao->conectar();
                $sql = "deletet from cliente where cpf = '$cpf'";
                $result = mysqli_query($conn, $sql);
                mysqli_close($conn);
                if($result){
                    echo "Excluído com sucesso!";
                }else{
                    echo "Não concluído";
                }//fim do if
            }catch(exception $erro){
                echo "<br><br>Algo deu errado!<br><br> $erro";
            }//fim do try catch
        }//fim do excluirCliente
    }//fim da classe
?>
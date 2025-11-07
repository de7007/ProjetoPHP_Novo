<?php
    namespace Projeto\DAO;
    require_once('conexao.php');
    use Projeto\DAO\Conexao;

    class consultar{
        function consultarEndereco(Conexao $conexao){
            try{
                $conn = $conexao->conectar();
                $sql = 'select max(codigo) from endereco';
                $result = mysqli_query($conn, $sql);

                while($dado = mysqli_fetch_Array($result)){
                    return $dados['max(codigo)'];//retorna o ultimo codigo de endereco cadastrado
                }
            }catch(Exception $erro){
                echo "<br><br> Algo deu errado!!!! <br><br> $erro";
            }//fim do try catch
        }//fim do metodo de consultar endereco

        function ConsultarCliente(Conexao $conexao, string $cpf){
            try{
                $conn = $conexao->conectar();
                $sql = "select * from cliente inner join endereco E on
                        c.codigoEndereco = e.codigo and c.cpf = '$cpf'";
                $result = mysqli_query($conn, $sql);

                while($dados = mysqli_fetch_Array($result)){
                    if($dados['cpf'] == $cpf){
                        echo "<br>CPF: ".$dados['cpf'].
                             "<br>Nome: ".$dados['nome'].
                             "<br>Telefone: ".$dados['telefone'].
                             "<br>Total de Compras:".$dados['totalCompras'].
                             "<br>Logradouro: ".$dados['logradouro'].
                             "<br>Número: ".$dados['numero'].
                             "<br>Complemento: ".$dados['complemento'].
                             "<br>Bairro: ".$dados['bairro'].
                             "<br>Cidade: ".$dados['cidade'].
                             "<br>Estados: ".$dados['estado'].
                             "<br>Pais: ".$dados['pais'].
                             "<br>CEP: ".$dados['cep'];
                        return;//encerrar o processo
                    }//fim do if
                }//fim do while
            }catch(Exception $erro){

            }//fim do try/catch
        }//fim do metodo consultar cliente
    }//fim da classe
?>
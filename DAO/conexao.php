<?php
    namespace Projeto\DAO;

    class Conexao
    {
        Function conectar()
        {
            try
            {
                $conn = mysqli_connect('localhost', 'root', '', 'lojadoallan');
                if($conn)
                {
                    echo "<br>Conectado com sucesso!";
                    return $conn;
                }
            }
            catch(Exception $erro)
            {
                echo "Algo deu errado!!<br><br>$erro";
            }//fim do try catch
        }//fim do conectar
    }//fim da classe


?>
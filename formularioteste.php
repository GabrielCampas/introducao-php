<?php
    if($_GET) {

        #if($_GET['nome'] == "")
        if(empty($_GET['nome'])) 
        {
            echo "Você não preencheu o nome.";
        }
        else 
        {
            echo "<h1 style='color:blue;'>Nome: {$_GET['nome']} <br></h1>"; 
        }

        if(empty($_GET['cpf']))
        {
            echo "Você não preencheu o CPF.";
        }
        else
        {
            echo "CPF: {$_GET['cpf']} <br>";
        }
        if(isset($_GET["genero"]))
        {
            echo "Escolha entre as duas opções.";
        }
        else
        {
            echo $_GET["genero"];
        }
    }   
    else {
        header("location:index.html");
    }
?>
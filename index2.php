<?php
    require_once("Pessoa.php");
    require_once("PessoaDAO.php");

    $dao = new PessoaDAO();
    $pessoa = $dao->read(1);

    if ($pessoa) {
        echo $pessoa->getNome() . "\n"; // Usa os métodos da classe Pessoa
    } else {
        echo "Pessoa não encontrada.\n";
    }

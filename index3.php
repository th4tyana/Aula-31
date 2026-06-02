<?php
require_once("Pessoa.php");
require_once("PessoaDAO.php");

$dao = new PessoaDAO();

if ($dao->delete(2)) { 
    echo "Pessoa deletada com sucesso!\n";
} else {
    echo "Erro ao deletar pessoa.\n";
}

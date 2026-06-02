<?php
    require_once("Pessoa.php");
    require_once("PessoaDAO.php");

    $dao = new PessoaDAO();
    $pessoa = $dao->read(3);

    if ($pessoa) {
        echo "Nome atual: " . $pessoa->getNome() . "\n"; 
        
        $pessoa->setNome("Mariana Costa");
        $atualizarPessoa = $dao->update($pessoa);

        if ($atualizarPessoa) {
            echo "Pessoa atualizada com sucesso!\n";
            echo "Nome novo: " . $pessoa->getNome() . "\n";
        } else {
            echo "Erro ao atualizar os dados no banco de dados.\n";
        }

    } else {
        echo "Pessoa não encontrada para edição.\n";
    }
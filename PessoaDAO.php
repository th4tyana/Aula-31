<?php

require_once("Conexao.php");

class PessoaDAO {
  private $conn;

  public function __construct() {
    $this->conn = Conexao::getConexao();
  }

  //CREATE — Insere uma Pessoa no banco
  public function create(Pessoa $p) {
    $sql = "INSERT INTO pessoas (nome, cpf, email, idade) VALUES (?, ?, ?, ?)";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$p->getNome(), $p->getCpf(), $p->getEmail(), $p->getIdade()]);
    $p->setId($this->conn->lastInsertId());

    return $p;
  }

  //READ — Busca Pessoa por ID
  public function read($id) {
    $sql = "SELECT * FROM pessoas WHERE id = ?";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$id]);
    $dados = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dados) return null;
    $p = new Pessoa($dados['nome'], $dados['cpf'], $dados['email'], $dados['idade']);
    $p->setId($dados['id']);

    return $p;
  }

  //READ ALL — Lista todas as pessoas
  public function readAll() {
    $sql = "SELECT * FROM pessoas ORDER BY nome";
    $stmt = $this->conn->query($sql);
    $pessoas = [];

    while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $p = new Pessoa(
        $dados['nome'],
        $dados['cpf'],
        $dados['email'],
        $dados['idade']
      );
      $p->setId($dados['id']);
      $pessoas[] = $p;
    }
    return $pessoas;
  }

  //DELETE — Deleta uma pessoa por ID
  public function delete($id) {
    $sql = "DELETE FROM pessoas WHERE id = ?";
    
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$id]); 
  }

  //UPDATE
    public function update(Pessoa $pessoa) {
    $sql = "UPDATE pessoas SET nome = ?, cpf = ?, email = ?, idade = ? WHERE id = ?";
    
    $stmt = $this->conn->prepare($sql);
    
    return $stmt->execute([
        $pessoa->getNome(),
        $pessoa->getCpf(),
        $pessoa->getEmail(),
        $pessoa->getIdade(),
        $pessoa->getId() 
    ]); 
}
}

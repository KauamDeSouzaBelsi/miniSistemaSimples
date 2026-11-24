<?php 
class UsuarioModel{
    public function listarTodos(){
        // simular o banco de dados
        return[
            ['id' => 1, 'nome' => 'kauam', 'email' => 'kauam@email.com'],
            ['id' => 2, 'nome' => 'edu', 'email' => 'edu@email.com'],
            ['id' => 3, 'nome' => 'enzo', 'email' => 'enzo@email.com']
        ];
    }
}
?>
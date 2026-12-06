<?php

namespace app\database;

use PDO;

// Impede que dois cadastros com o mesmo e-mail sejam gravados ao mesmo tempo.
// Usuario e Empresa ficam em tabelas diferentes, então o UNIQUE do banco não cobre
// o caso de um usuário e uma empresa com o mesmo e-mail. Com a trava, quem chega
// depois espera o primeiro terminar e só então verifica se o e-mail já existe.
class TravaEmail
{
    // Tempo máximo, em segundos, esperando outro cadastro com o mesmo e-mail terminar
    private const ESPERA_SEGUNDOS = 10;

    public static function executar(string $email, callable $acao): bool
    {
        $connection = ConnectionFactory::getConnection();
        // O nome da trava tem no máximo 64 caracteres no MySQL
        $nome = 'classics_email_' . md5(strtolower(trim($email)));

        $stmt = $connection->prepare('SELECT GET_LOCK(:nome, :espera)');
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':espera', self::ESPERA_SEGUNDOS, PDO::PARAM_INT);
        $stmt->execute();

        if ((int) $stmt->fetchColumn() !== 1) {
            return false;
        }

        try {
            return (bool) $acao();
        } finally {
            $liberar = $connection->prepare('SELECT RELEASE_LOCK(:nome)');
            $liberar->bindValue(':nome', $nome);
            $liberar->execute();
        }
    }
}

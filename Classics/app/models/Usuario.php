<?php

namespace app\models;

use DateTimeImmutable;

class Usuario
{
    private int $id_usuario;
    private string $nome;
    private string $email;
    private string $cpf;
    private string $telefone;
    private string $data_nascimento;
    private string $tipo_usuario;
    private string $foto;
    private string $senha;
    private DateTimeImmutable $criadoEm;

    public function __construct(int $id = 0, string $nome = '', ?string $email = null, ?string $cpf = null, ?
    string $telefone = null, ?string $data_nascimento = null, ?string $tipo_usuario = null, ?string $foto = null, ?string $senha = null){
        $this->id_usuario = $id;
        $this->nome = $nome;
        $this->email = $email ?? '';
        $this->cpf = $cpf ?? '';
        $this->telefone = $telefone ?? '';
        $this->data_nascimento = $data_nascimento ?? '';
        $this->tipo_usuario = $tipo_usuario ?? '';
        $this->foto = $foto ?? '';
        $this->senha = $senha ?? '';
        $this->criadoEm = new DateTimeImmutable();
    } 

    public function getIdUsuario(): int
    {
        return $this->id_usuario;
    }

    public function setIdUsuario(int $id_usuario): self
    {
        $this->id_usuario = $id_usuario;

        return $this;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getCpf(): string
    {
        return $this->cpf;
    }

    public function setCpf(string $cpf): self
    {
        $this->cpf = $cpf;

        return $this;
    }

    public function getTelefone(): string
    {
        return $this->telefone;
    }

    public function setTelefone(string $telefone): self
    {
        $this->telefone = $telefone;

        return $this;
    }

    // Data no formato do banco (AAAA-MM-DD) ou null quando não informada
    public function getDataNascimento(): ?string
    {
        return $this->data_nascimento !== '' ? $this->data_nascimento : null;
    }

    public function setDataNascimento(?string $data_nascimento): self
    {
        $this->data_nascimento = $data_nascimento ?? '';

        return $this;
    }

    // A idade não é gravada: é calculada a partir da data de nascimento
    public function getIdade(): ?int
    {
        return self::calcularIdade($this->getDataNascimento());
    }

    // Idade em anos completos na data de hoje; null se a data não for válida
    public static function calcularIdade(?string $dataNascimento): ?int
    {
        $data = \DateTimeImmutable::createFromFormat('!Y-m-d', (string) $dataNascimento);
        if ($data === false || $data->format('Y-m-d') !== $dataNascimento) {
            return null;
        }

        return $data->diff(new \DateTimeImmutable('today'))->y;
    }

    public function getTipoUsuario(): string
    {
        return $this->tipo_usuario;
    }

    public function setTipoUsuario(string $tipo_usuario): self
    {
        $this->tipo_usuario = $tipo_usuario;

        return $this;
    }

    public function getFoto(): string
    {
        return $this->foto;
    }

    public function setFoto(string $foto): self
    {
        $this->foto = $foto;

        return $this;
    }

    public function getSenha(): string
    {
        return $this->senha;
    }

    public function setSenha(string $senha): self
    {
        $this->senha = $senha;

        return $this;
    }

    public function getCriadoEm(): DateTimeImmutable
    {
        return $this->criadoEm;
    }

    public function setCriadoEm(DateTimeImmutable $criadoEm): self
    {
        $this->criadoEm = $criadoEm;

        return $this;
    }

    public static function arrayParaObjeto(array $usuario){

        return new self (
            $usuario['ID_Usuario'],
            $usuario['Nome'],
            $usuario['Email'],
            $usuario['CPF'],
            $usuario['Telefone'],
            $usuario['Data_Nascimento'] ?? null,
            $usuario['Tipo_usuario'],
            $usuario['Foto'],
            $usuario['Senha']
        );

    }
}
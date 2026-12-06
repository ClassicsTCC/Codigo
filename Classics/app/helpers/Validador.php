<?php 

namespace app\helpers;

class Validador {

    public const IDADE_MINIMA = 18;
    public const IDADE_MAXIMA = 120;

    private array $erros = [];

    public function obrigatorio(string $campo, mixed $valor, ?string $mensagem = null) {

        if (empty($valor) && $valor !== '0') {
            $this->erros[$campo] = $mensagem ?? "O campo {$campo} é obrigatório";
        }

        return $this;

    }

    public function email(string $campo, mixed $valor): self
    {
        if ($valor === null || $valor === '') {
            return $this;
        }

        if (filter_var((string) $valor, FILTER_VALIDATE_EMAIL) === false) {
            $this->erros[$campo] = 'E-mail inválido.';
        }

        return $this;
    }

    public function cpf(string $campo, mixed $valor): self
    {
        if ($valor === null || $valor === '') {
            return $this;
        }

        $cpf = (string) $valor;
        if (!preg_match('/^\d{11}$/', $cpf) || preg_match('/^(\d)\1{10}$/', $cpf)) {
            $this->erros[$campo] = 'O CPF deve conter 11 números e ser válido.';
            return $this;
        }

        $soma = 0;
        for ($indice = 0; $indice < 9; $indice++) {
            $soma += (int) $cpf[$indice] * (10 - $indice);
        }
        $primeiroDigito = ($soma * 10) % 11;
        $primeiroDigito = $primeiroDigito === 10 ? 0 : $primeiroDigito;

        $soma = 0;
        for ($indice = 0; $indice < 10; $indice++) {
            $soma += (int) $cpf[$indice] * (11 - $indice);
        }
        $segundoDigito = ($soma * 10) % 11;
        $segundoDigito = $segundoDigito === 10 ? 0 : $segundoDigito;

        if ((int) $cpf[9] !== $primeiroDigito || (int) $cpf[10] !== $segundoDigito) {
            $this->erros[$campo] = 'O CPF deve conter 11 números e ser válido.';
        }

        return $this;
    }

    public function cnpj(string $campo, mixed $valor): self
    {
        if ($valor === null || $valor === '') {
            return $this;
        }

        $cnpj = (string) $valor;
        if (!preg_match('/^\d{14}$/', $cnpj) || preg_match('/^(\d)\1{13}$/', $cnpj)) {
            $this->erros[$campo] = 'O CNPJ deve conter 14 números e ser válido.';
            return $this;
        }

        // Primeiro dígito verificador
        $pesos = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $soma = 0;
        for ($indice = 0; $indice < 12; $indice++) {
            $soma += (int) $cnpj[$indice] * $pesos[$indice];
        }
        $primeiroDigito = $soma % 11 < 2 ? 0 : 11 - ($soma % 11);

        // Segundo dígito verificador
        $pesos = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $soma = 0;
        for ($indice = 0; $indice < 13; $indice++) {
            $soma += (int) $cnpj[$indice] * $pesos[$indice];
        }
        $segundoDigito = $soma % 11 < 2 ? 0 : 11 - ($soma % 11);

        if ((int) $cnpj[12] !== $primeiroDigito || (int) $cnpj[13] !== $segundoDigito) {
            $this->erros[$campo] = 'O CNPJ deve conter 14 números e ser válido.';
        }

        return $this;
    }

    public function telefone(string $campo, mixed $valor): self
    {
        if ($valor === null || $valor === '') {
            return $this;
        }

        $telefone = (string) $valor;
        if (!preg_match('/^\d{10,11}$/', $telefone)) {
            $this->erros[$campo] = 'O telefone deve conter apenas números e ter 10 ou 11 dígitos.';
        }

        return $this;
    }


    // Senha forte: pelo menos 8 caracteres, 1 letra maiúscula e 1 número.
    // $obrigatoria = false nas edições, em que senha em branco mantém a atual.
    public function senha(string $campo, mixed $valor, bool $obrigatoria = true): self
    {
        $senha = (string) ($valor ?? '');

        if ($senha === '') {
            if ($obrigatoria) {
                $this->erros[$campo] = 'Informe uma senha.';
            }
            return $this;
        }

        if (mb_strlen($senha) < 8 || !preg_match('/[A-Z]/', $senha) || !preg_match('/\d/', $senha)) {
            $this->erros[$campo] = 'A senha deve ter pelo menos 8 caracteres, com ao menos uma letra maiúscula e um número.';
        }

        return $this;
    }

    // Data de nascimento obrigatória, no formato AAAA-MM-DD (o do campo de data),
    // que dê uma idade de 18 a 120 anos na data de hoje.
    public function dataNascimento(string $campo, mixed $valor): self
    {
        $data = trim((string) ($valor ?? ''));

        if ($data === '') {
            $this->erros[$campo] = 'Informe a data de nascimento.';
            return $this;
        }

        $idade = \app\models\Usuario::calcularIdade($data);
        if ($idade === null || $data > date('Y-m-d')) {
            $this->erros[$campo] = 'Informe uma data de nascimento válida.';
            return $this;
        }

        if ($idade < self::IDADE_MINIMA || $idade > self::IDADE_MAXIMA) {
            $this->erros[$campo] = 'É preciso ter entre ' . self::IDADE_MINIMA . ' e ' . self::IDADE_MAXIMA . ' anos.';
        }

        return $this;
    }

    // Limites do campo de data: quem nasceu depois da máxima tem menos de 18 anos
    public static function dataNascimentoMaxima(): string
    {
        return date('Y-m-d', strtotime('-' . self::IDADE_MINIMA . ' years'));
    }

    public static function dataNascimentoMinima(): string
    {
        return date('Y-m-d', strtotime('-' . (self::IDADE_MAXIMA + 1) . ' years +1 day'));
    }

    public function confirmacaoSenha(string $campo, mixed $senha, mixed $confirmacao): self
    {
        if ((string) ($senha ?? '') !== (string) ($confirmacao ?? '')) {
            $this->erros[$campo] = 'As senhas não coincidem.';
        }

        return $this;
    }

    public function temErros() : bool {

        return !empty($this->erros);

    }

    public function getErros(){
        return $this->erros;
    }

}


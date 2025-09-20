<?php

abstract class BoletoAbstrato {
    protected float $valor;
    protected string $dataVencimento;

    public function __construct(float $valor, string $dataVencimento) {
        $this->valor = $valor;
        $this->dataVencimento = $dataVencimento;
    }

    abstract public function gerarCodigoBarras(): string;
    abstract public function validar(): bool;
    abstract protected function renderizarHtml(): string;
    abstract protected function renderizarPdf(): string;

    public function renderizar(string $formato = 'html'): string {
        return $formato === 'pdf'
            ? $this->renderizarPdf()
            : $this->renderizarHtml();
    }
}

interface BoletoComJurosInterface {
    public function aplicarJuros(float $taxa): void;
}

class BoletoItau extends BoletoAbstrato implements BoletoComJurosInterface {
    public function gerarCodigoBarras(): string {
        $valorSemSeparador = number_format($this->valor, 2, '', '');
        $dataFormatada = date("Ymd", strtotime($this->dataVencimento));
        return "341" . $valorSemSeparador . $dataFormatada; // Itaú começa com 341
    }

    public function validar(): bool {
        $dataAtual = date("Y-m-d");
        return $this->valor > 0 && $this->dataVencimento > $dataAtual;
    }

    protected function renderizarHtml(): string {
        return "<div>Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}</div>";
    }

    protected function renderizarPdf(): string {
        return "[PDF] Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}";
    }

    public function aplicarJuros(float $taxa): void {
        $this->valor += $this->valor * ($taxa / 100);
    }
}


$boleto = new BoletoItau(200.00, '2025-10-15');
$boleto->aplicarJuros(5);

echo $boleto->gerarCodigoBarras() . PHP_EOL;
echo $boleto->renderizar() . PHP_EOL;
echo $boleto->renderizar('pdf') . PHP_EOL;

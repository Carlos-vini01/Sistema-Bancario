<?php
require_once "BoletoAbstrato.php";

interface BoletoComJurosInterface {
    public function aplicarJuros(float $taxa): void;
}

class BoletoItau extends BoletoAbstrato implements BoletoComJurosInterface
{
    public function gerarCodigoBarras(): string
    {
        $valorFormatado = str_replace('.', '',number_format($this->valor, 2, '.', ''));
        $dataFormatada = date("Ymd", strtotime($this->dataVencimento));
        return "341" . $valorFormatado . $dataFormatada;
    }
    public function validar(): bool
    {
        $hoje = new DateTime();
        $vencimento = new DateTime($this->dataVencimento);
        return $this->valor > 0 && $vencimento > $hoje;
    }
    protected function renderizarHtml(): string
    {
        return "<div>Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}</div>";
    }
    protected function renderizarPdf(): string
    {
        return "[PDF] Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}";
    } public function aplicarJuros(float $taxa): void
    {
        $this->valor += $this->valor * ($taxa / 100);
    }
}
?>

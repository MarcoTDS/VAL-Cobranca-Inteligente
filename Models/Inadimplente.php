<?php

namespace App\Models; // Seu namespace para Models

class Inadimplente
{
    // Propriedades da tabela 'inadimplentes'
    public $id;
    public $nome;
    public $telefone;
    public $divida;
    public $status;
    public $created_at;

    // Propriedades da tabela 'metricas'
    public $envios;
    public $respostas;
    public $pagamentos;
    public $metrica_updated_at; // O alias que demos na consulta SQL

    // Você pode adicionar um construtor ou outros métodos que não envolvam o banco.
    // Ex: um método para formatar a dívida.
    public function getDividaFormatada(): string
    {
        return number_format($this->divida ?? 0, 2, ',', '.');
    }
}
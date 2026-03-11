<?php

namespace App\Entity;

use App\Repository\DetallePedidoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DetallePedidoRepository::class)]
#[ORM\Table(name: 'detalles_pedido')]
class DetallePedido
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_detalle')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Pedido::class, inversedBy: 'detallesPedido')]
    #[ORM\JoinColumn(name: 'pedido_id', referencedColumnName: 'id_pedido', nullable: false)]
    private ?Pedido $pedido = null;

    #[ORM\ManyToOne(targetEntity: Tela::class, inversedBy: 'detallesPedido')]
    #[ORM\JoinColumn(name: 'tela_id', referencedColumnName: 'id_tela', nullable: false)]
    private ?Tela $tela = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $cantidadMetros = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $precioUnitarioVenta = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPedido(): ?Pedido
    {
        return $this->pedido;
    }

    public function setPedido(?Pedido $pedido): static
    {
        $this->pedido = $pedido;
        return $this;
    }

    public function getTela(): ?Tela
    {
        return $this->tela;
    }

    public function setTela(?Tela $tela): static
    {
        $this->tela = $tela;
        return $this;
    }

    public function getCantidadMetros(): ?string
    {
        return $this->cantidadMetros;
    }

    public function setCantidadMetros(string $cantidadMetros): static
    {
        $this->cantidadMetros = $cantidadMetros;
        return $this;
    }

    public function getPrecioUnitarioVenta(): ?string
    {
        return $this->precioUnitarioVenta;
    }

    public function setPrecioUnitarioVenta(string $precioUnitarioVenta): static
    {
        $this->precioUnitarioVenta = $precioUnitarioVenta;
        return $this;
    }

    /**
     * Calcula el subtotal del detalle (cantidad * precio)
     */
    public function getSubtotal(): float
    {
        return (float)$this->cantidadMetros * (float)$this->precioUnitarioVenta;
    }
}

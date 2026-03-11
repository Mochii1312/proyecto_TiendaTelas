<?php

namespace App\Entity;

use App\Repository\LineaRecepcionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LineaRecepcionRepository::class)]
#[ORM\Table(name: 'lineas_recepcion')]
class LineaRecepcion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_linea')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: RecepcionStock::class, inversedBy: 'lineasRecepcion')]
    #[ORM\JoinColumn(name: 'recepcion_id', referencedColumnName: 'id_recepcion', nullable: false)]
    private ?RecepcionStock $recepcion = null;

    #[ORM\ManyToOne(targetEntity: Tela::class, inversedBy: 'lineasRecepcion')]
    #[ORM\JoinColumn(name: 'tela_id', referencedColumnName: 'id_tela', nullable: false)]
    private ?Tela $tela = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $cantidadMetros = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $precioCompra = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRecepcion(): ?RecepcionStock
    {
        return $this->recepcion;
    }

    public function setRecepcion(?RecepcionStock $recepcion): static
    {
        $this->recepcion = $recepcion;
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

    public function getPrecioCompra(): ?string
    {
        return $this->precioCompra;
    }

    public function setPrecioCompra(string $precioCompra): static
    {
        $this->precioCompra = $precioCompra;
        return $this;
    }

    /**
     * Calcula el subtotal de la línea (cantidad * precio_compra)
     */
    public function getSubtotal(): float
    {
        return (float)$this->cantidadMetros * (float)$this->precioCompra;
    }
}

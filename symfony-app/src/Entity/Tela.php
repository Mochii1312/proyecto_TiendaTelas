<?php

namespace App\Entity;

use App\Repository\TelaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TelaRepository::class)]
#[ORM\Table(name: 'telas')]
class Tela
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_tela')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CategoriaTela::class, inversedBy: 'telas')]
    #[ORM\JoinColumn(name: 'categoria_id', referencedColumnName: 'id_categoria', nullable: false)]
    private ?CategoriaTela $categoria = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descripcion = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $ancho = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $precioMetro = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $stockActualMetros = null;

    #[ORM\OneToMany(targetEntity: DetallePedido::class, mappedBy: 'tela', cascade: ['persist', 'remove'])]
    private Collection $detallesPedido;

    #[ORM\OneToMany(targetEntity: LineaRecepcion::class, mappedBy: 'tela', cascade: ['persist'])]
    private Collection $lineasRecepcion;

    public function __construct()
    {
        $this->detallesPedido = new ArrayCollection();
        $this->lineasRecepcion = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategoria(): ?CategoriaTela
    {
        return $this->categoria;
    }

    public function setCategoria(?CategoriaTela $categoria): static
    {
        $this->categoria = $categoria;
        return $this;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(?string $descripcion): static
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function getAncho(): ?string
    {
        return $this->ancho;
    }

    public function setAncho(string $ancho): static
    {
        $this->ancho = $ancho;
        return $this;
    }

    public function getPrecioMetro(): ?string
    {
        return $this->precioMetro;
    }

    public function setPrecioMetro(string $precioMetro): static
    {
        $this->precioMetro = $precioMetro;
        return $this;
    }

    public function getStockActualMetros(): ?string
    {
        return $this->stockActualMetros;
    }

    public function setStockActualMetros(string $stockActualMetros): static
    {
        $this->stockActualMetros = $stockActualMetros;
        return $this;
    }

    /**
     * Verifica si hay stock suficiente
     */
    public function tieneStockSuficiente(float $cantidadRequerida): bool
    {
        return (float)$this->stockActualMetros >= $cantidadRequerida;
    }

    /**
     * Reduce el stock
     */
    public function reducirStock(float $cantidad): void
    {
        $stockActual = (float)$this->stockActualMetros;
        $this->stockActualMetros = (string)($stockActual - $cantidad);
    }

    /**
     * Aumenta el stock
     */
    public function aumentarStock(float $cantidad): void
    {
        $stockActual = (float)$this->stockActualMetros;
        $this->stockActualMetros = (string)($stockActual + $cantidad);
    }

    /**
     * @return Collection<int, DetallePedido>
     */
    public function getDetallesPedido(): Collection
    {
        return $this->detallesPedido;
    }

    public function addDetallePedido(DetallePedido $detallePedido): static
    {
        if (!$this->detallesPedido->contains($detallePedido)) {
            $this->detallesPedido->add($detallePedido);
            $detallePedido->setTela($this);
        }
        return $this;
    }

    public function removeDetallePedido(DetallePedido $detallePedido): static
    {
        if ($this->detallesPedido->removeElement($detallePedido)) {
            if ($detallePedido->getTela() === $this) {
                $detallePedido->setTela(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, LineaRecepcion>
     */
    public function getLineasRecepcion(): Collection
    {
        return $this->lineasRecepcion;
    }

    public function addLineaRecepcion(LineaRecepcion $lineaRecepcion): static
    {
        if (!$this->lineasRecepcion->contains($lineaRecepcion)) {
            $this->lineasRecepcion->add($lineaRecepcion);
            $lineaRecepcion->setTela($this);
        }
        return $this;
    }

    public function removeLineaRecepcion(LineaRecepcion $lineaRecepcion): static
    {
        if ($this->lineasRecepcion->removeElement($lineaRecepcion)) {
            if ($lineaRecepcion->getTela() === $this) {
                $lineaRecepcion->setTela(null);
            }
        }
        return $this;
    }
}

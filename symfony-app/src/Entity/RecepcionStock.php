<?php

namespace App\Entity;

use App\Repository\RecepcionStockRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RecepcionStockRepository::class)]
#[ORM\Table(name: 'recepciones_stock')]
class RecepcionStock
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_recepcion')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Proveedor::class, inversedBy: 'recepcionesStock')]
    #[ORM\JoinColumn(name: 'proveedor_id', referencedColumnName: 'id_proveedor', nullable: false)]
    private ?Proveedor $proveedor = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $fecha = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalRecepcion = null;

    #[ORM\OneToMany(targetEntity: LineaRecepcion::class, mappedBy: 'recepcion', cascade: ['persist', 'remove'])]
    private Collection $lineasRecepcion;

    public function __construct()
    {
        $this->lineasRecepcion = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProveedor(): ?Proveedor
    {
        return $this->proveedor;
    }

    public function setProveedor(?Proveedor $proveedor): static
    {
        $this->proveedor = $proveedor;
        return $this;
    }

    public function getFecha(): ?\DateTimeInterface
    {
        return $this->fecha;
    }

    public function setFecha(\DateTimeInterface $fecha): static
    {
        $this->fecha = $fecha;
        return $this;
    }

    public function getTotalRecepcion(): ?string
    {
        return $this->totalRecepcion;
    }

    public function setTotalRecepcion(string $totalRecepcion): static
    {
        $this->totalRecepcion = $totalRecepcion;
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
            $lineaRecepcion->setRecepcion($this);
        }
        return $this;
    }

    public function removeLineaRecepcion(LineaRecepcion $lineaRecepcion): static
    {
        if ($this->lineasRecepcion->removeElement($lineaRecepcion)) {
            if ($lineaRecepcion->getRecepcion() === $this) {
                $lineaRecepcion->setRecepcion(null);
            }
        }
        return $this;
    }
}

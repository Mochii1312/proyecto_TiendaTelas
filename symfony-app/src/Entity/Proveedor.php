<?php

namespace App\Entity;

use App\Repository\ProveedorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProveedorRepository::class)]
#[ORM\Table(name: 'proveedores')]
class Proveedor
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_proveedor')]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $contacto = null;

    #[ORM\Column(length: 500, nullable: true)]
    private ?string $direccion = null;

    #[ORM\OneToMany(targetEntity: RecepcionStock::class, mappedBy: 'proveedor', cascade: ['persist'])]
    private Collection $recepcionesStock;

    public function __construct()
    {
        $this->recepcionesStock = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getContacto(): ?string
    {
        return $this->contacto;
    }

    public function setContacto(?string $contacto): static
    {
        $this->contacto = $contacto;
        return $this;
    }

    public function getDireccion(): ?string
    {
        return $this->direccion;
    }

    public function setDireccion(?string $direccion): static
    {
        $this->direccion = $direccion;
        return $this;
    }

    /**
     * @return Collection<int, RecepcionStock>
     */
    public function getRecepcionesStock(): Collection
    {
        return $this->recepcionesStock;
    }

    public function addRecepcionStock(RecepcionStock $recepcionStock): static
    {
        if (!$this->recepcionesStock->contains($recepcionStock)) {
            $this->recepcionesStock->add($recepcionStock);
            $recepcionStock->setProveedor($this);
        }
        return $this;
    }

    public function removeRecepcionStock(RecepcionStock $recepcionStock): static
    {
        if ($this->recepcionesStock->removeElement($recepcionStock)) {
            if ($recepcionStock->getProveedor() === $this) {
                $recepcionStock->setProveedor(null);
            }
        }
        return $this;
    }
}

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

    #[ORM\OneToMany(targetEntity: DetallePedido::class, mappedBy: 'tela', cascade: ['persist', 'remove'])]
    private Collection $detallesPedido;

    public function __construct()
    {
        $this->detallesPedido = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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
}

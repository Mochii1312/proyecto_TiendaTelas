<?php

namespace App\Entity;

use App\Repository\CategoriaTelaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategoriaTelaRepository::class)]
#[ORM\Table(name: 'categorias_tela')]
class CategoriaTela
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_categoria')]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $nombre = null;

    #[ORM\OneToMany(targetEntity: Tela::class, mappedBy: 'categoria', cascade: ['persist'])]
    private Collection $telas;

    public function __construct()
    {
        $this->telas = new ArrayCollection();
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

    /**
     * @return Collection<int, Tela>
     */
    public function getTelas(): Collection
    {
        return $this->telas;
    }

    public function addTela(Tela $tela): static
    {
        if (!$this->telas->contains($tela)) {
            $this->telas->add($tela);
            $tela->setCategoria($this);
        }
        return $this;
    }

    public function removeTela(Tela $tela): static
    {
        if ($this->telas->removeElement($tela)) {
            if ($tela->getCategoria() === $this) {
                $tela->setCategoria(null);
            }
        }
        return $this;
    }
}

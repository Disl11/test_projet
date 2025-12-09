<?php

namespace App\Entity;

use App\Repository\VilleRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=VilleRepository::class)
 */
class Ville
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="integer")
     */


    /**
     * @ORM\Column(type="string", length=250, nullable=true)
     */
    private $nom_ville;

    /**
     * @ORM\ManyToOne(targetEntity=Evenement::class, inversedBy="id_ville")
     * @ORM\JoinColumn(nullable=false)
     */


    public function getId(): ?int
    {
        return $this->id;
    }


    public function getNomVille(): ?string
    {
        return $this->nom_ville;
    }

    public function setNomVille(?string $nom_ville): self
    {
        $this->nom_ville = $nom_ville;

        return $this;
    }

}

<?php

namespace App\Entity;

use App\Repository\ModeTravailRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=ModeTravailRepository::class)
 */
class ModeTravail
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
     * @ORM\Column(type="string", length=150, nullable=true)
     */
    private $nom_mode_travail;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomModeTravail(): ?string
    {
        return $this->nom_mode_travail;
    }

    public function setNomModeTravail(?string $nom_mode_travail): self
    {
        $this->nom_mode_travail = $nom_mode_travail;

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\TypeContratRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=TypeContratRepository::class)
 */
class TypeContrat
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
    private $nom_contrat;

    public function getId(): ?int
    {
        return $this->id;
    }



    public function getNomContrat(): ?string
    {
        return $this->nom_contrat;
    }

    public function setNomContrat(?string $nom_contrat): self
    {
        $this->nom_contrat = $nom_contrat;

        return $this;
    }
}

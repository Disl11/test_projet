<?php

namespace App\Entity;

use App\Repository\CompetenceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=CompetenceRepository::class)
 */
class Competence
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
     * @ORM\Column(type="string", length=100, nullable=true)
     */
    private $outil_programation;

    /**
     * @ORM\Column(type="string", length=200, nullable=true)
     */
    private $langauage_parler;

    /**
     * @ORM\Column(type="string", length=100, nullable=true)
     */
    private $niveau_etude;

    /**
     * @ORM\ManyToMany(targetEntity=OffreEmplois::class, mappedBy="id_competence")
     */
    private $id_competence;

    /**
     * @ORM\ManyToMany(targetEntity=Utilisateur::class, mappedBy="id_competence")
     */
    private $id_utilisateur;

    public function __construct()
    {
        $this->id_competence = new ArrayCollection();
        $this->id_utilisateur = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOutilProgramation(): ?string
    {
        return $this->outil_programation;
    }

    public function setOutilProgramation(?string $outil_programation): self
    {
        $this->outil_programation = $outil_programation;

        return $this;
    }

    public function getLangauageParler(): ?string
    {
        return $this->langauage_parler;
    }

    public function setLangauageParler(?string $langauage_parler): self
    {
        $this->langauage_parler = $langauage_parler;

        return $this;
    }

    public function getNiveauEtude(): ?string
    {
        return $this->niveau_etude;
    }

    public function setNiveauEtude(?string $niveau_etude): self
    {
        $this->niveau_etude = $niveau_etude;

        return $this;
    }

    /**
     * @return Collection<int, OffreEmplois>
     */
    public function getIdCompetence(): Collection
    {
        return $this->id_competence;
    }

    public function addIdCompetence(OffreEmplois $idCompetence): self
    {
        if (!$this->id_competence->contains($idCompetence)) {
            $this->id_competence[] = $idCompetence;
            $idCompetence->addIdCompetence($this);
        }

        return $this;
    }

    public function removeIdCompetence(OffreEmplois $idCompetence): self
    {
        if ($this->id_competence->removeElement($idCompetence)) {
            $idCompetence->removeIdCompetence($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Utilisateur>
     */
    public function getIdUtilisateur(): Collection
    {
        return $this->id_utilisateur;
    }

    public function addIdUtilisateur(Utilisateur $idUtilisateur): self
    {
        if (!$this->id_utilisateur->contains($idUtilisateur)) {
            $this->id_utilisateur[] = $idUtilisateur;
            $idUtilisateur->addIdCompetence($this);
        }

        return $this;
    }

    public function removeIdUtilisateur(Utilisateur $idUtilisateur): self
    {
        if ($this->id_utilisateur->removeElement($idUtilisateur)) {
            $idUtilisateur->removeIdCompetence($this);
        }

        return $this;
    }
}

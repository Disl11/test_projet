<?php

namespace App\Entity;

use App\Repository\EvenementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=EvenementRepository::class)
 */
class Evenement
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
    private $nom_entreprise;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $nom_evenement;

    /**
     * @ORM\Column(type="string", length=250, nullable=true)
     */
    private $adresse;

    /**
     * @ORM\Column(type="string", length=250, nullable=true)
     */
    private $code_postal;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $date_horraire;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $description;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $nombre_participant;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $data_publication;

    /**
     * @ORM\Column(type="string", length=250, nullable=true)
     */
    private $status_evenement;

    /**
     * @ORM\Column(type="integer")
     */
    private $id_utilisateur;

    /**
     * @ORM\ManyToMany(targetEntity=Utilisateur::class, mappedBy="id_evenement")
     */
    private $id_utilisateurs;

    /**
     * @ORM\ManyToOne(targetEntity=ville::class)
     * @ORM\JoinColumn(nullable=false)
     */
    private $id_ville;

    /**
     * @ORM\OneToMany(targetEntity=ville::class, mappedBy="id_evenement", orphanRemoval=true)
     */

    /**
     * @ORM\Column(type="integer")
     */

    public function __construct()
    {
        $this->id_utilisateurs = new ArrayCollection();
        $this->id_ville = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }



    public function getNomEntreprise(): ?string
    {
        return $this->nom_entreprise;
    }

    public function setNomEntreprise(?string $nom_entreprise): self
    {
        $this->nom_entreprise = $nom_entreprise;

        return $this;
    }

    public function getNomEvenement(): ?string
    {
        return $this->nom_evenement;
    }

    public function setNomEvenement(?string $nom_evenement): self
    {
        $this->nom_evenement = $nom_evenement;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): self
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->code_postal;
    }

    public function setCodePostal(?string $code_postal): self
    {
        $this->code_postal = $code_postal;

        return $this;
    }

    public function getDateHorraire(): ?\DateTimeInterface
    {
        return $this->date_horraire;
    }

    public function setDateHorraire(?\DateTimeInterface $date_horraire): self
    {
        $this->date_horraire = $date_horraire;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getNombreParticipant(): ?int
    {
        return $this->nombre_participant;
    }

    public function setNombreParticipant(?int $nombre_participant): self
    {
        $this->nombre_participant = $nombre_participant;

        return $this;
    }

    public function getDataPublication(): ?\DateTimeInterface
    {
        return $this->data_publication;
    }

    public function setDataPublication(?\DateTimeInterface $data_publication): self
    {
        $this->data_publication = $data_publication;

        return $this;
    }

    public function getStatusEvenement(): ?string
    {
        return $this->status_evenement;
    }

    public function setStatusEvenement(?string $status_evenement): self
    {
        $this->status_evenement = $status_evenement;

        return $this;
    }

    public function getIdUtilisateur(): ?int
    {
        return $this->id_utilisateur;
    }

    public function setIdUtilisateur(int $id_utilisateur): self
    {
        $this->id_utilisateur = $id_utilisateur;

        return $this;
    }

    /**
     * @return Collection<int, Utilisateur>
     */
    public function getIdUtilisateurs(): Collection
    {
        return $this->id_utilisateurs;
    }

    public function addIdUtilisateur(Utilisateur $idUtilisateur): self
    {
        if (!$this->id_utilisateurs->contains($idUtilisateur)) {
            $this->id_utilisateurs[] = $idUtilisateur;
            $idUtilisateur->addIdEvenement($this);
        }

        return $this;
    }

    public function removeIdUtilisateur(Utilisateur $idUtilisateur): self
    {
        if ($this->id_utilisateurs->removeElement($idUtilisateur)) {
            $idUtilisateur->removeIdEvenement($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, ville>
     */

    public function getIdVille(): ?ville
    {
        return $this->id_ville;
    }

    public function setIdVille(?ville $id_ville): self
    {
        $this->id_ville = $id_ville;

        return $this;
    }


}

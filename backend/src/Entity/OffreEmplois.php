<?php

namespace App\Entity;

use App\Repository\OffreEmploisRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=OffreEmploisRepository::class)
 */
class OffreEmplois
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
    private $adresse;

    /**
     * @ORM\Column(type="string", length=5, nullable=true)
     */
    private $code_postal;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $nom_post;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $description_post;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $salaire;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $nombre_candidature;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $data_publication;

    /**
     * @ORM\Column(type="string", length=250, nullable=true)
     */
    private $statu_emploi;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $duree_mission;

    /**
     * @ORM\ManyToMany(targetEntity=utilisateur::class, inversedBy="id_offre_emploi")
     */
    private $id_utilisateur;

    /**
     * @ORM\ManyToOne(targetEntity=typeContrat::class)
     * @ORM\JoinColumn(nullable=false)
     */
    private $id_type_contrat;

    /**
     * @ORM\ManyToOne(targetEntity=modeTravail::class)
     * @ORM\JoinColumn(nullable=false)
     */
    private $id_mode_travail;

    /**
     * @ORM\ManyToMany(targetEntity=competence::class, inversedBy="id_competence")
     */
    private $id_competence;

    /**
     * @ORM\ManyToOne(targetEntity=ville::class)
     */
    private $id_ville;

    public function __construct()
    {
        $this->id_utilisateur = new ArrayCollection();
        $this->id_competence = new ArrayCollection();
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

    public function getNomPost(): ?string
    {
        return $this->nom_post;
    }

    public function setNomPost(?string $nom_post): self
    {
        $this->nom_post = $nom_post;

        return $this;
    }

    public function getDescriptionPost(): ?string
    {
        return $this->description_post;
    }

    public function setDescriptionPost(?string $description_post): self
    {
        $this->description_post = $description_post;

        return $this;
    }

    public function getSalaire(): ?int
    {
        return $this->salaire;
    }

    public function setSalaire(?int $salaire): self
    {
        $this->salaire = $salaire;

        return $this;
    }

    public function getNombreCandidature(): ?int
    {
        return $this->nombre_candidature;
    }

    public function setNombreCandidature(?int $nombre_candidature): self
    {
        $this->nombre_candidature = $nombre_candidature;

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

    public function getStatuEmploi(): ?string
    {
        return $this->statu_emploi;
    }

    public function setStatuEmploi(?string $statu_emploi): self
    {
        $this->statu_emploi = $statu_emploi;

        return $this;
    }

    public function getDureeMission(): ?int
    {
        return $this->duree_mission;
    }

    public function setDureeMission(?int $duree_mission): self
    {
        $this->duree_mission = $duree_mission;

        return $this;
    }

    /**
     * @return Collection<int, utilisateur>
     */
    public function getIdUtilisateur(): Collection
    {
        return $this->id_utilisateur;
    }

    public function addIdUtilisateur(utilisateur $idUtilisateur): self
    {
        if (!$this->id_utilisateur->contains($idUtilisateur)) {
            $this->id_utilisateur[] = $idUtilisateur;
        }

        return $this;
    }

    public function removeIdUtilisateur(utilisateur $idUtilisateur): self
    {
        $this->id_utilisateur->removeElement($idUtilisateur);

        return $this;
    }

    public function getIdTypeContrat(): ?typeContrat
    {
        return $this->id_type_contrat;
    }

    public function setIdTypeContrat(?typeContrat $id_type_contrat): self
    {
        $this->id_type_contrat = $id_type_contrat;

        return $this;
    }

    public function getIdModeTravail(): ?modeTravail
    {
        return $this->id_mode_travail;
    }

    public function setIdModeTravail(?modeTravail $id_mode_travail): self
    {
        $this->id_mode_travail = $id_mode_travail;

        return $this;
    }

    /**
     * @return Collection<int, competence>
     */
    public function getIdCompetence(): Collection
    {
        return $this->id_competence;
    }

    public function addIdCompetence(competence $idCompetence): self
    {
        if (!$this->id_competence->contains($idCompetence)) {
            $this->id_competence[] = $idCompetence;
        }

        return $this;
    }

    public function removeIdCompetence(competence $idCompetence): self
    {
        $this->id_competence->removeElement($idCompetence);

        return $this;
    }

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

<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=UtilisateurRepository::class)
 */
class Utilisateur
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
     * @ORM\Column(type="string", length=20, nullable=true)
     */
    private $role;

    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $nom;

    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $prenom;

    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $email;

    /**
     * @ORM\Column(type="integer")
     */
    private $numero_telephone;

    /**
     * @ORM\Column(type="string", length=250)
     */
    private $mot_de_passe;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $a_propos;

    /**
     * @ORM\Column(type="integer")
     */
    private $num_sirt;

    /**
     * @ORM\Column(type="string", length=200, nullable=true)
     */
    private $nom_entreprise;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $image_path;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $cv_path;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $adresse;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $code_postal;

    /**
     * @ORM\Column(type="string", length=250)
     */
    private $evenement;

    /**
     * @ORM\ManyToMany(targetEntity=evenement::class, inversedBy="id_utilisateurs")
     */
    private $id_evenement;

    /**
     * @ORM\ManyToMany(targetEntity=OffreEmplois::class, mappedBy="id_utilisateur")
     */
    private $id_offre_emploi;

    /**
     * @ORM\ManyToMany(targetEntity=competence::class, inversedBy="id_utilisateur")
     */
    private $id_competence;

    public function __construct()
    {
        $this->id_evenement = new ArrayCollection();
        $this->id_offre_emploi = new ArrayCollection();
        $this->id_competence = new ArrayCollection();
    }

    /**
     * @ORM\Column(type="integer")
     */


    /**
     * @ORM\Column(type="integer")
     */


    public function getId(): ?int
    {
        return $this->id;
    }


    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): self
    {
        $this->role = $role;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): self
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): self
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getNumeroTelephone(): ?int
    {
        return $this->numero_telephone;
    }

    public function setNumeroTelephone(int $numero_telephone): self
    {
        $this->numero_telephone = $numero_telephone;

        return $this;
    }

    public function getMotDePasse(): ?string
    {
        return $this->mot_de_passe;
    }

    public function setMotDePasse(string $mot_de_passe): self
    {
        $this->mot_de_passe = $mot_de_passe;

        return $this;
    }

    public function getAPropos(): ?string
    {
        return $this->a_propos;
    }

    public function setAPropos(?string $a_propos): self
    {
        $this->a_propos = $a_propos;

        return $this;
    }

    public function getNumSirt(): ?int
    {
        return $this->num_sirt;
    }

    public function setNumSirt(int $num_sirt): self
    {
        $this->num_sirt = $num_sirt;

        return $this;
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

    public function getImagePath(): ?string
    {
        return $this->image_path;
    }

    public function setImagePath(?string $image_path): self
    {
        $this->image_path = $image_path;

        return $this;
    }

    public function getCvPath(): ?string
    {
        return $this->cv_path;
    }

    public function setCvPath(?string $cv_path): self
    {
        $this->cv_path = $cv_path;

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

    public function getCodePostal(): ?int
    {
        return $this->code_postal;
    }

    public function setCodePostal(?int $code_postal): self
    {
        $this->code_postal = $code_postal;

        return $this;
    }

    public function getEvenement(): ?string
    {
        return $this->evenement;
    }

    public function setEvenement(string $evenement): self
    {
        $this->evenement = $evenement;

        return $this;
    }

    /**
     * @return Collection<int, evenement>
     */
    public function getIdEvenement(): Collection
    {
        return $this->id_evenement;
    }

    public function addIdEvenement(evenement $idEvenement): self
    {
        if (!$this->id_evenement->contains($idEvenement)) {
            $this->id_evenement[] = $idEvenement;
        }

        return $this;
    }

    public function removeIdEvenement(evenement $idEvenement): self
    {
        $this->id_evenement->removeElement($idEvenement);

        return $this;
    }

    /**
     * @return Collection<int, OffreEmplois>
     */
    public function getIdOffreEmploi(): Collection
    {
        return $this->id_offre_emploi;
    }

    public function addIdOffreEmploi(OffreEmplois $idOffreEmploi): self
    {
        if (!$this->id_offre_emploi->contains($idOffreEmploi)) {
            $this->id_offre_emploi[] = $idOffreEmploi;
            $idOffreEmploi->addIdUtilisateur($this);
        }

        return $this;
    }

    public function removeIdOffreEmploi(OffreEmplois $idOffreEmploi): self
    {
        if ($this->id_offre_emploi->removeElement($idOffreEmploi)) {
            $idOffreEmploi->removeIdUtilisateur($this);
        }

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

}

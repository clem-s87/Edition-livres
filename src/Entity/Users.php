<?php

namespace App\Entity;

use App\Repository\UsersRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;
use App\State\UserProcessor;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Serializer\Annotation\Groups;


#[ORM\Entity(repositoryClass: UsersRepository::class)]
#[ApiResource(
    processor: UserProcessor::class,
    normalizationContext: ['groups' => ['users:read']],
    denormalizationContext: ['groups' => ['users:write']]
)]
class Users implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['users:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true, nullable: false)]
    #[Groups(['users:read'])]
    private string $email;

    #[ORM\Column(length: 255, nullable: false)]
    private string $password;

    #[ORM\Column]
    #[Groups(['users:read'])]
    private \DateTimeImmutable $createdAt;

    /**
     * @var Collection<int, Fav>
     */
    #[ORM\OneToMany(targetEntity: Fav::class, mappedBy: 'users', orphanRemoval: true)]
    private Collection $favs;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    #[Groups(['users:read'])]
    private ?Role $role = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->favs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    // PasswordAuthenticatedUserInterface
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * @return Collection<int, Fav>
     */
    public function getFavs(): Collection
    {
        return $this->favs;
    }

    public function addFav(Fav $fav): static
    {
        if (!$this->favs->contains($fav)) {
            $this->favs->add($fav);
            $fav->setUsers($this);
        }
        return $this;
    }

    public function removeFav(Fav $fav): static
    {
        if ($this->favs->removeElement($fav)) {
            if ($fav->getUsers() === $this) {
                $fav->setUsers(null);
            }
        }
        return $this;
    }

    public function getRole(): ?Role
    {
        return $this->role;
    }

    public function setRole(?Role $role): static
    {
        $this->role = $role;
        return $this;
    }

  // --- Méthodes obligatoires de UserInterface ---
public function getUserIdentifier(): string
{
    return $this->email;
}

public function eraseCredentials(): void
{
    // Si tu avais un champ plainPassword temporaire, tu le viderais ici.
    // Comme tu n’as pas de champ temporaire, tu peux laisser vide.
}

// ... ton code jusqu'à getRoles()
#[Groups(['users:read'])]
public function getRoles(): array
{
    $roles = [];
    if ($this->role) {
        $roles[] = $this->role->getName();
    }
    $roles[] = 'ROLE_USER'; // au moins un rôle par défaut
    return array_unique($roles);
}

#[Groups(['users:read'])]
public function getRoleName(): ?string
{
    return $this->role?->getName();
}

} // <-- fermeture de la classe Users


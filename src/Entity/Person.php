<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\PersonRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PersonRepository::class)]
#[ApiResource(shortName: 'Reader')]
class Person
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
     #[Groups(['readLog:read'])]
    private ?string $nickname = null;

    #[ORM\Column(length: 200)]
    private ?string $fullName = null;

    /**
     * @var Collection<int, ReadLog>
     */
    #[ORM\OneToMany(targetEntity: ReadLog::class, mappedBy: 'Reader')]
    private Collection $readLogs;

    public function __construct()
    {
        $this->readLogs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNickname(): ?string
    {
        return $this->nickname;
    }

    public function setNickname(string $nickname): static
    {
        $this->nickname = $nickname;

        return $this;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(string $fullName): static
    {
        $this->fullName = $fullName;

        return $this;
    }

    /**
     * @return Collection<int, ReadLog>
     */
    public function getReadLogs(): Collection
    {
        return $this->readLogs;
    }

    public function addReadLog(ReadLog $readLog): static
    {
        if (!$this->readLogs->contains($readLog)) {
            $this->readLogs->add($readLog);
            $readLog->setReader($this);
        }

        return $this;
    }

    public function removeReadLog(ReadLog $readLog): static
    {
        if ($this->readLogs->removeElement($readLog)) {
            // set the owning side to null (unless already changed)
            if ($readLog->getReader() === $this) {
                $readLog->setReader(null);
            }
        }

        return $this;
    }
}

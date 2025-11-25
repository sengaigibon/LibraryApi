<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Doctrine\Orm\Filter;
use App\Repository\ReadLogRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Delete;

#[ORM\Entity(repositoryClass: ReadLogRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['readLog:read']],
    operations: [
        new GetCollection(uriTemplate: '/readLogs'),
        new Post(uriTemplate: '/readLog'),
        new Get(uriTemplate: '/readLog/{id}'),
        new Patch(uriTemplate: '/readLog/{id}'),
        new Delete(uriTemplate: '/readLog/{id}')
    ],
)]
#[ApiFilter(Filter\SearchFilter::class, properties: ['Book.title' => 'partial'])]
#[ApiFilter(Filter\RangeFilter::class, properties: ['startDate', 'finishDate'])]
class ReadLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['readLog:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'readLogs')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['readLog:read'])]
    private ?Book $Book = null;

    #[ORM\ManyToOne(inversedBy: 'readLogs')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['readLog:read'])]
    private ?Person $Reader = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Groups(['readLog:read'])]
    private ?\DateTime $startDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Groups(['readLog:read'])]
    private ?\DateTime $finishDate = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['readLog:read'])]
    private ?int $rating = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['readLog:read'])]
    private ?string $notes = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBook(): ?Book
    {
        return $this->Book;
    }

    public function setBook(?Book $Book): static
    {
        $this->Book = $Book;

        return $this;
    }

    public function getReader(): ?Person
    {
        return $this->Reader;
    }

    public function setReader(?Person $Reader): static
    {
        $this->Reader = $Reader;

        return $this;
    }

    public function getStartDate(): ?\DateTime
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTime $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getFinishDate(): ?\DateTime
    {
        return $this->finishDate;
    }

    public function setFinishDate(?\DateTime $finishDate): static
    {
        $this->finishDate = $finishDate;

        return $this;
    }

    public function getRating(): ?int
    {
        return $this->rating;
    }

    public function setRating(?int $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }
}

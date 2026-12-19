<?php

namespace App\Entity;

use App\Repository\OpeningHourRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OpeningHourRepository::class)]
class OpeningHour
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $day = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $openAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $closeAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDay(): ?string
    {
        return $this->day;
    }

    public function setDay(string $day): static
    {
        $this->day = $day;

        return $this;
    }

    public function getOpenAt(): ?\DateTimeImmutable
    {
        return $this->openAt;
    }

    public function setOpenAt(\DateTimeImmutable $openAt): static
    {
        $this->openAt = $openAt;

        return $this;
    }

    public function getCloseAt(): ?\DateTimeImmutable
    {
        return $this->closeAt;
    }

    public function setCloseAt(\DateTimeImmutable $closeAt): static
    {
        $this->closeAt = $closeAt;

        return $this;
    }
}

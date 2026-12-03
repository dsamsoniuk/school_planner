<?php

namespace App\Entity;

use App\Repository\MemberRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MemberRepository::class)]
class Member
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $username = null;

    #[ORM\Column(length: 255)]
    private ?string $address = null;

    /**
     * @var Collection<int, LessonGroup>
     */
    #[ORM\ManyToMany(targetEntity: LessonGroup::class, mappedBy: 'members')]
    private Collection $lessonGroups;

    public function __construct()
    {
        $this->lessonGroups = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(string $address): static
    {
        $this->address = $address;

        return $this;
    }

    /**
     * @return Collection<int, LessonGroup>
     */
    public function getLessonGroups(): Collection
    {
        return $this->lessonGroups;
    }

    public function addLessonGroup(LessonGroup $lessonGroup): static
    {
        if (!$this->lessonGroups->contains($lessonGroup)) {
            $this->lessonGroups->add($lessonGroup);
            $lessonGroup->addMember($this);
        }

        return $this;
    }

    public function removeLessonGroup(LessonGroup $lessonGroup): static
    {
        if ($this->lessonGroups->removeElement($lessonGroup)) {
            $lessonGroup->removeMember($this);
        }

        return $this;
    }
}

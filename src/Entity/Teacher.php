<?php

namespace App\Entity;

use App\Repository\TeacherRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TeacherRepository::class)]
class Teacher
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $username = null;

    /**
     * @var Collection<int, LessonGroup>
     */
    #[ORM\OneToMany(targetEntity: LessonGroup::class, mappedBy: 'teacher')]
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
            $lessonGroup->setTeacher($this);
        }

        return $this;
    }

    public function removeLessonGroup(LessonGroup $lessonGroup): static
    {
        if ($this->lessonGroups->removeElement($lessonGroup)) {
            // set the owning side to null (unless already changed)
            if ($lessonGroup->getTeacher() === $this) {
                $lessonGroup->setTeacher(null);
            }
        }

        return $this;
    }
}

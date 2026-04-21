<?php

namespace App\Entity;

use App\Repository\UERepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UERepository::class)]
class UE
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private ?string $nameUe = null;

    #[ORM\Column(length: 30)]
    private ?string $codeUe = null;

    #[ORM\OneToMany(mappedBy: 'ue', targetEntity: Tp::class)]
    private Collection $tps;

    #[ORM\OneToMany(mappedBy: 'ue', targetEntity: Result::class)]
    private Collection $results;

    #[ORM\OneToMany(mappedBy: 'ue', targetEntity: Student::class)]
    private Collection $students;

    public function __construct()
    {
        $this->tps = new ArrayCollection();
        $this->results = new ArrayCollection();
        $this->students = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNameUe(): ?string
    {
        return $this->nameUe;
    }

    public function setNameUe(string $nameUe): self
    {
        $this->nameUe = $nameUe;

        return $this;
    }

    public function getCodeUe(): ?string
    {
        return $this->codeUe;
    }

    public function setCodeUe(string $codeUe): self
    {
        $this->codeUe = $codeUe;

        return $this;
    }

    /**
     * @return Collection<int, Tp>
     */
    public function getTps(): Collection
    {
        return $this->tps;
    }

    public function addTp(Tp $tp): self
    {
        if (!$this->tps->contains($tp)) {
            $this->tps->add($tp);
            $tp->setUe($this);
        }

        return $this;
    }

    public function removeTp(Tp $tp): self
    {
        if ($this->tps->removeElement($tp)) {
            // set the owning side to null (unless already changed)
            if ($tp->getUe() === $this) {
                $tp->setUe(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Result>
     */
    public function getResults(): Collection
    {
        return $this->results;
    }

    public function addResult(Result $result): self
    {
        if (!$this->results->contains($result)) {
            $this->results->add($result);
            $result->setUe($this);
        }

        return $this;
    }

    public function removeResult(Result $result): self
    {
        if ($this->results->removeElement($result)) {
            // set the owning side to null (unless already changed)
            if ($result->getUe() === $this) {
                $result->setUe(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Student>
     */
    public function getStudents(): Collection
    {
        return $this->students;
    }

    public function addStudent(Student $student): self
    {
        if (!$this->students->contains($student)) {
            $this->students->add($student);
            $student->setUe($this);
        }

        return $this;
    }

    public function removeStudent(Student $student): self
    {
        if ($this->students->removeElement($student)) {
            // set the owning side to null (unless already changed)
            if ($student->getUe() === $this) {
                $student->setUe(null);
            }
        }

        return $this;
    }
}

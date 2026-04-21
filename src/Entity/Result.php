<?php

namespace App\Entity;

use App\Repository\ResultRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ResultRepository::class)]
class Result
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 60)]
    private ?string $metha = null;

    #[ORM\Column(length: 30)]
    private ?string $binome = null;

    #[ORM\Column(length: 50)]
    private ?string $screenPage = null;

    #[ORM\Column(length: 50)]
    private ?string $codeHtml = null;

    #[ORM\Column(length: 50)]
    private ?string $codeCss = null;

    #[ORM\Column(length: 50)]
    private ?string $codeJs = null;

    #[ORM\Column(length: 50)]
    private ?string $screenResponsive = null;

    #[ORM\Column(length: 50)]
    private ?string $screenValidation = null;

    #[ORM\ManyToOne(inversedBy: 'results')]
    private ?Student $student = null;

    #[ORM\ManyToOne(inversedBy: 'results')]
    private ?Tp $tp = null;

    #[ORM\ManyToOne(inversedBy: 'results')]
    private ?UE $ue = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMetha(): ?string
    {
        return $this->metha;
    }

    public function setMetha(string $metha): self
    {
        $this->metha = $metha;

        return $this;
    }

    public function getBinome(): ?string
    {
        return $this->binome;
    }

    public function setBinome(string $binome): self
    {
        $this->binome = $binome;

        return $this;
    }

    public function getScreenPage(): ?string
    {
        return $this->screenPage;
    }

    public function setScreenPage(string $screenPage): self
    {
        $this->screenPage = $screenPage;

        return $this;
    }

    public function getCodeHtml(): ?string
    {
        return $this->codeHtml;
    }

    public function setCodeHtml(string $codeHtml): self
    {
        $this->codeHtml = $codeHtml;

        return $this;
    }

    public function getCodeCss(): ?string
    {
        return $this->codeCss;
    }

    public function setCodeCss(string $codeCss): self
    {
        $this->codeCss = $codeCss;

        return $this;
    }

    public function getCodeJs(): ?string
    {
        return $this->codeJs;
    }

    public function setCodeJs(string $codeJs): self
    {
        $this->codeJs = $codeJs;

        return $this;
    }

    public function getScreenResponsive(): ?string
    {
        return $this->screenResponsive;
    }

    public function setScreenResponsive(string $screenResponsive): self
    {
        $this->screenResponsive = $screenResponsive;

        return $this;
    }

    public function getScreenValidation(): ?string
    {
        return $this->screenValidation;
    }

    public function setScreenValidation(string $screenValidation): self
    {
        $this->screenValidation = $screenValidation;

        return $this;
    }

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): self
    {
        $this->student = $student;

        return $this;
    }

    public function getTp(): ?Tp
    {
        return $this->tp;
    }

    public function setTp(?Tp $tp): self
    {
        $this->tp = $tp;

        return $this;
    }

    public function getUe(): ?UE
    {
        return $this->ue;
    }

    public function setUe(?UE $ue): self
    {
        $this->ue = $ue;

        return $this;
    }
}

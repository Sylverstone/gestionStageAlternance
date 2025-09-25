<?php

require_once "Utils/Status.php";

class CStudentGridInfos
{
    private string $m_Student;

    private string $m_CompanyName;
    private string $m_InternshipSupervisor;
    private bool $m_IsSupervisorPresent;
    private bool $m_IsPresentationConfidential;

    private string $m_PresentationDate;
    private string $m_PresentationTime;
    private string $m_PresentationRoom;

    private ETypePresentation $m_Type;

    private ENoteStatus $m_Status;

    public function __construct(string $Student,  
                                string $CompanyName, 
                                string $InternshipSup,
                                bool $IsSupervisorPresent,
                                bool $IsPresentationConfidential,
                                string $PresentationDate,
                                string $PresentationTime,
                                string $PresentationRoom,
                                ETypePresentation $Type,
                                ENoteStatus $Status)
    {
        $this->m_Student = $Student;
        $this->m_CompanyName = $CompanyName;
        $this->m_InternshipSupervisor = $InternshipSup;
        $this->m_IsSupervisorPresent = $IsSupervisorPresent;
        $this->m_IsPresentationConfidential = $IsPresentationConfidential;
        $this->m_PresentationDate = $PresentationDate;
        $this->m_PresentationTime = $PresentationTime;
        $this->m_PresentationRoom = $PresentationRoom;
        $this->m_Type = $Type;
        $this->m_Status = $Status;
    }

    public function getStudent(): string
    {
        return $this->m_Student;
    }
    public function getCompanyName(): string
    {
        return $this->m_CompanyName;
    }
    public function getInternshipSupervisor(): string
    {
        return $this->m_InternshipSupervisor;
    }
    public function getIsSupervisorPresent(): bool
    {
        return $this->m_IsSupervisorPresent;
    }
    public function getIsPresentationConfidential(): bool
    {
        return $this->m_IsPresentationConfidential;
    }
    public function getPresentationDate(): string
    {
        return $this->m_PresentationDate;
    }
    public function getPresentationTime(): string
    {
        return $this->m_PresentationTime;
    }
    public function getPresentationRoom(): string
    {
        return $this->m_PresentationRoom;
    }

    public function getTypePresentation() : ETypePresentation
    {
        return $this->m_Type;
    }

    public function getNoteStatus(): ENoteStatus
    {
        return $this->m_Status;
    }
}

?>
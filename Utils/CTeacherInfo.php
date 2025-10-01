<?php

require_once "Utils/Status.php";

class CTeacherInfo
{
    private ETeacherStatus $m_TeacherStatus;

    private string $m_TeacherName;

    public function __construct(ETeacherStatus $Status, string $TeacherName)
    {
        $this->m_TeacherStatus = $Status;
        $this->m_TeacherName = $TeacherName;
    }

    public function getTeacherStatus(): ETeacherStatus
    {
        return $this->m_TeacherStatus;
    }

    public function getTeacherName(): string
    {
        return $this->m_TeacherName;
    }
}


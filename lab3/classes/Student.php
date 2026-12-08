<?php
class Student
{
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;
    public string $class;

    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp,
        string $class = "CNTT1"
    ) {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
        $this->class = $class;
    }
    /**
     * @return float
     */
    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    public function showInfo(): void
    {
        echo "
        <tr>
            <td>{$this->studentId}</td>
            <td>{$this->fullName}</td>
            <td>{$this->gender}</td>
            <td>{$this->birthYear}</td>
            <td>{$this->scoreHtml}</td>
            <td>{$this->scoreCss}</td>
            <td>{$this->scorePhp}</td>
            <td>{$this->getTotalScore()}</td>
        </tr>
        ";
    }
}
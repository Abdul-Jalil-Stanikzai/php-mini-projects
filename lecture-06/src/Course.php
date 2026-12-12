<?php
namespace Students;

class Course
{
    public function __construct(private string $code, private string $title, private int $credits)
    {
    }

    public function code(): string
    {
        return $this->code;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function credits(): int
    {
        return $this->credits;
    }
}

<?php
namespace Students;

class Enrollment implements Printable
{
    public function __construct(private Student $student, private Course $course)
    {
    }

    public function summary(): array
    {
        return [
            $this->student->id(), $this->student->name(),
            $this->course->code(), $this->course->title(), (string) $this->course->credits(),
        ];
    }
}

<?php

namespace App\Enums;

enum CourseType: string
{
    case Konkur = 'konkur';
    case ZeroToHundred = 'zero-to-hundred';
    case JamBandi = 'jam-bandi';
    case FinalExam = 'final-exam';
}

<?php

namespace App\Enums;

enum ChatSenderRole: string
{
    case Teacher = 'teacher';
    case Student = 'student';
}

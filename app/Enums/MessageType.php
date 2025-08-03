<?php

namespace App\Enums;

enum MessageType:string
{
    case Suggestion = 'suggestion';
    case Complaint = 'complaint';
    case Question = 'question';
}

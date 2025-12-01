<?php
// app/Enums/NotificationType.php
namespace App\Enums;

enum NotificationType: string
{
    case ANNOUNCEMENT_ALL = 'announcement_all';
    case ANNOUNCEMENT_CLIENT = 'announcement_client';
    case COMPLAINT = 'complaint';
}

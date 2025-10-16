<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\BaseSubscriptionController;

class SubscriptionController extends BaseSubscriptionController
{

    protected function getRole(): string
    {
        return 'doctor';
    }

    protected function getViewPrefix(): string
    {
        return 'doctor';
    }
}

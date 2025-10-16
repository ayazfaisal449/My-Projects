<?php
namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\BaseSubscriptionController;

class SubscriptionController extends BaseSubscriptionController
{

    protected function getRole(): string
    {
        return 'pharmacy';
    }

    protected function getViewPrefix(): string
    {
        return 'pharmacy';
    }
}

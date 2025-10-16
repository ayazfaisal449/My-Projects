<?php
namespace App\Http\Controllers\Owner;

use App\Http\Controllers\BaseSubscriptionController;

class SubscriptionController extends BaseSubscriptionController
{

    protected function getRole(): string
    {
        return 'owner';
    }

    protected function getViewPrefix(): string
    {
        return 'owner';
    }
}

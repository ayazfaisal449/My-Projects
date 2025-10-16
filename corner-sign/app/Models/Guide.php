<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\File;

class Guide extends Model
{
    use HasFactory, SoftDeletes;

    public function getGuideTutorial(): string
    {
        $tutorial = $this->file ?? null;
        $tutorialPath = public_path("portal/assets/upload/guide-tutorial/{$tutorial}");

        if (!empty($tutorial) && File::exists($tutorialPath)) {
            return asset("portal/assets/upload/guide-tutorial/{$tutorial}");
        }

        return '404';
    }
}

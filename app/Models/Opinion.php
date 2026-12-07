<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['browser_key', 'language', 'body'])]
class Opinion extends Model
{
}

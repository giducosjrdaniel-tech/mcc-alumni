<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Work classifications used by the Alumni Status page and job postings.
 */
class Category extends Model
{
    protected $table = 'category';

    protected $fillable = ['category_name'];
}

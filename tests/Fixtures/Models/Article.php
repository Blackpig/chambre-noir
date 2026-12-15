<?php

namespace BlackpigCreatif\ChambreNoir\Tests\Fixtures\Models;

use BlackpigCreatif\ChambreNoir\Concerns\HasGalleries;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasGalleries;

    protected $guarded = [];
}

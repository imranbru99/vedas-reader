<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VedaPage extends Model
{
    protected $table = 'veda_pages';

    protected $fillable = ['hymn_ref', 'veda_name', 'read_on', 'translation', 'marked_line', 'study', 'note'];

    protected $casts = ['read_on' => 'date', 'study' => 'boolean'];
}

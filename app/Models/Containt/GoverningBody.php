<?php

namespace App\Models\Containt;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoverningBody extends Model
{
    protected $table = 'governing_bodies';

    use HasFactory;
    
    protected $guarded=[];
}

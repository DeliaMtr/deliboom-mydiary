<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Diary extends Model
{
    use HasFactory;  
 
    protected $table = 'diary';
 
    protected $fillable = [
        'kategori_id',
        'judul',
        'deskripsi',
        'kategori',
        'foto',
    ];
 
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }
}

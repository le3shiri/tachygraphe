<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = ['user_id','title_fr','title_ar','title_en','slug','excerpt_fr','content_fr','content_ar','content_en','image','category','published','published_at'];
    protected $casts = ['published'=>'boolean','published_at'=>'datetime'];

    public function author() { return $this->belongsTo(User::class, 'user_id'); }

    public function getTitle(string $locale = 'fr'): string
    {
        return $this->{"title_{$locale}"} ?? $this->title_fr;
    }

    public function getContent(string $locale = 'fr'): string
    {
        return $this->{"content_{$locale}"} ?? $this->content_fr;
    }
}

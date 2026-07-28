<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['question_fr','question_ar','question_en','answer_fr','answer_ar','answer_en','order','active'];
    protected $casts = ['active'=>'boolean'];

    public function getQuestion(string $locale='fr'): string { return $this->{"question_{$locale}"} ?? $this->question_fr; }
    public function getAnswer(string $locale='fr'): string   { return $this->{"answer_{$locale}"}   ?? $this->answer_fr; }
}

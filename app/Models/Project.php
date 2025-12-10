<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','start_date','end_date','status'
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function getProgressAttribute()
    {
        $total = $this->tasks()->count();
        if ($total === 0) return 0;
        $done = $this->tasks()->where('status', 4)->count();
        return round(($done / $total) * 100, 2);
    }

    public function getHasOverdueAttribute()
    {
        return $this->tasks()
            ->where('status', '!=', 4)
            ->whereNotNull('deadline')
            ->where('deadline', '<', now()->toDateString())
            ->exists();
    }

    public function getIsProblemAttribute()
    {
        return $this->has_overdue && $this->progress < 50;
    }
}

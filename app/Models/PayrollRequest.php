<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PayrollRequest extends Model {
    protected $fillable = ['user_id', 'team_id', 'amount', 'status', 'note', 'scheduled_at'];
    public function user() { return $this->belongsTo(User::class); }
    public function team() { return $this->belongsTo(Team::class); }
}

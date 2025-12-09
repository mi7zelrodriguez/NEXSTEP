<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Cupon extends Model {
    protected $table = 'cupones';
    protected $fillable = ['codigo', 'tipo', 'valor', 'limite_usos', 'usos_actuales', 'expira_en'];
    protected $casts = ['expira_en' => 'datetime', 'valor' => 'decimal:2'];

    public function esValido(): bool {
        if ($this->limite_usos && $this->usos_actuales >= $this->limite_usos) return false;
        if ($this->expira_en && $this->expira_en->isPast()) return false;
        return true;
    }
}
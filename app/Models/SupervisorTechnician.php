<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SupervisorTechnician
 * 
 * @property int $id
 * @property int $supervisor_id
 * @property int $technician_id
 * @property Carbon $created_at
 * 
 * @property User $user
 *
 * @package App\Models
 */
class SupervisorTechnician extends Model
{
	protected $table = 'SupervisorTechnicians';
	public $timestamps = false;

	protected $casts = [
		'supervisor_id' => 'int',
		'technician_id' => 'int'
	];

	protected $fillable = [
		'supervisor_id',
		'technician_id'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'technician_id');
	}
}

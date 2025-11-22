<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Status
 * 
 * @property int $id
 * @property string $name
 * 
 * @property Collection|Visit[] $visits
 *
 * @package App\Models
 */
class Status extends Model
{
	protected $table = 'Status';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function visits()
	{
		return $this->hasMany(Visit::class, 'status');
	}
}

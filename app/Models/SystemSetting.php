<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SystemSetting
 * 
 * @property int $id
 * @property string $key
 * @property array|null $value
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class SystemSetting extends Model
{
	protected $table = 'SystemSettings';
	public $timestamps = false;

	protected $casts = [
		'value' => 'json'
	];

	protected $fillable = [
		'key',
		'value'
	];
}

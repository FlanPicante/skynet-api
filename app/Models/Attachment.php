<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Attachment
 * 
 * @property int $id
 * @property int $visit_id
 * @property string $url
 * @property string $type
 * @property Carbon $created_at
 * 
 * @property Visit $visit
 *
 * @package App\Models
 */
class Attachment extends Model
{
	protected $table = 'Attachments';
	public $timestamps = false;

	protected $casts = [
		'visit_id' => 'int'
	];

	protected $fillable = [
		'visit_id',
		'url',
		'type'
	];

	public function visit()
	{
		return $this->belongsTo(Visit::class, 'visit_id');
	}
}

<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class EmailLog
 * 
 * @property int $id
 * @property int $visit_id
 * @property string $to_email
 * @property string $subject
 * @property string $status
 * @property string|null $provider_message_id
 * @property string|null $error_message
 * @property Carbon|null $sent_at
 * @property Carbon $created_at
 * 
 * @property Visit $visit
 *
 * @package App\Models
 */
class EmailLog extends Model
{
	protected $table = 'EmailLogs';
	public $timestamps = false;

	protected $casts = [
		'visit_id' => 'int',
		'sent_at' => 'datetime'
	];

	protected $fillable = [
		'visit_id',
		'to_email',
		'subject',
		'status',
		'provider_message_id',
		'error_message',
		'sent_at'
	];

	public function visit()
	{
		return $this->belongsTo(Visit::class, 'visit_id');
	}
}

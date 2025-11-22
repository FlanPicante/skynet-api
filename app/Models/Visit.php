<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Visit
 * 
 * @property int $id
 * @property int $client_id
 * @property int $supervisor_id
 * @property int $technician_id
 * @property Carbon $scheduled_at
 * @property int $status
 * @property string|null $notes
 * @property int $created_by
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Client $client
 * @property User $user
 * @property Collection|Attachment[] $attachments
 * @property Collection|EmailLog[] $email_logs
 * @property Collection|VisitEvent[] $visit_events
 * @property VisitReport|null $visit_report
 *
 * @package App\Models
 */
class Visit extends Model
{
	protected $table = 'Visits';

	protected $casts = [
		'client_id' => 'int',
		'supervisor_id' => 'int',
		'technician_id' => 'int',
		'scheduled_at' => 'datetime',
		'status' => 'int',
		'created_by' => 'int'
	];

	protected $fillable = [
		'client_id',
		'supervisor_id',
		'technician_id',
		'scheduled_at',
		'status',
		'notes',
		'created_by'
	];

	public function client()
	{
		return $this->belongsTo(Client::class, 'client_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'technician_id');
	}

	public function supervisor()
	{
		return $this->belongsTo(User::class, 'supervisor_id');
	}

	public function statuss()
	{
		return $this->belongsTo(Status::class, 'status');
	}

	public function attachments()
	{
		return $this->hasMany(Attachment::class, 'visit_id');
	}

	public function email_logs()
	{
		return $this->hasMany(EmailLog::class, 'visit_id');
	}

	public function visit_events()
	{
		return $this->hasMany(VisitEvent::class, 'visit_id');
	}

	public function visit_report()
	{
		return $this->hasOne(VisitReport::class, 'visit_id');
	}
}

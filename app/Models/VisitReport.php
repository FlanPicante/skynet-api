<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VisitReport
 * 
 * @property int $id
 * @property int $visit_id
 * @property string $pdf_url
 * @property string|null $summary
 * @property Carbon $generated_at
 * 
 * @property Visit $visit
 *
 * @package App\Models
 */
class VisitReport extends Model
{
	protected $table = 'VisitReports';
	public $timestamps = false;

	protected $casts = [
		'visit_id' => 'int',
		'generated_at' => 'datetime'
	];

	protected $fillable = [
		'visit_id',
		'pdf_url',
		'summary',
		'generated_at'
	];

	public function visit()
	{
		return $this->belongsTo(Visit::class, 'visit_id');
	}
}

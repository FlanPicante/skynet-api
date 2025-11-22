<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Client
 * 
 * @property int $id
 * @property string $name
 * @property string|null $nit
 * @property string|null $contact_name
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $address
 * @property float $lat
 * @property float $lng
 * @property bool $active
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|Visit[] $visits
 *
 * @package App\Models
 */
class Client extends Model
{
	protected $table = 'Clients';

	protected $casts = [
		'lat' => 'float',
		'lng' => 'float',
		'active' => 'bool'
	];

	protected $fillable = [
		'name',
		'nit',
		'contact_name',
		'email',
		'phone',
		'address',
		'lat',
		'lng',
		'active'
	];

	public function visits()
	{
		return $this->hasMany(Visit::class, 'client_id');
	}
}

<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Statistik
 * 
 * @property string $ip
 * @property Carbon $tanggal
 * @property int $hits
 * @property string $online
 *
 * @package App\Models
 */
class Statistik extends Model
{
	protected $table = 'statistik';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'tanggal' => 'datetime',
		'hits' => 'int'
	];

	protected $fillable = [
		'ip',
		'tanggal',
		'hits',
		'online'
	];
}

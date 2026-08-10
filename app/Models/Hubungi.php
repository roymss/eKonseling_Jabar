<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Hubungi
 * 
 * @property int $id_hubungi
 * @property string $nama
 * @property string $email
 * @property string $subjek
 * @property string $pesan
 * @property Carbon $tanggal
 * @property Carbon $jam
 * @property string $dibaca
 *
 * @package App\Models
 */
class Hubungi extends Model
{
	protected $table = 'hubungi';
	protected $primaryKey = 'id_hubungi';
	public $timestamps = false;

	protected $casts = [
		'tanggal' => 'datetime',
		'jam' => 'datetime'
	];

	protected $fillable = [
		'nama',
		'email',
		'subjek',
		'pesan',
		'tanggal',
		'jam',
		'dibaca'
	];
}

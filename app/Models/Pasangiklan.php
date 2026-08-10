<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Pasangiklan
 * 
 * @property int $id_pasangiklan
 * @property string $judul
 * @property string $username
 * @property string $url
 * @property string $gambar
 * @property Carbon $tgl_posting
 *
 * @package App\Models
 */
class Pasangiklan extends Model
{
	protected $table = 'pasangiklan';
	protected $primaryKey = 'id_pasangiklan';
	public $timestamps = false;

	protected $casts = [
		'tgl_posting' => 'datetime'
	];

	protected $fillable = [
		'judul',
		'username',
		'url',
		'gambar',
		'tgl_posting'
	];
}

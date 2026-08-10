<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class KomentarKonsul
 * 
 * @property int $id_komentar
 * @property int $id_konsul
 * @property string $nama_komentar
 * @property string $url
 * @property string $isi_komentar
 * @property Carbon $tgl
 * @property Carbon $jam_komentar
 * @property string $aktif
 * @property string $email
 *
 * @package App\Models
 */
class KomentarKonsul extends Model
{
	protected $table = 'komentar_konsul';
	protected $primaryKey = 'id_komentar';
	public $timestamps = false;

	protected $casts = [
		'id_konsul' => 'int',
		'tgl' => 'datetime',
		'jam_komentar' => 'datetime'
	];

	protected $fillable = [
		'id_konsul',
		'nama_komentar',
		'url',
		'isi_komentar',
		'tgl',
		'jam_komentar',
		'aktif',
		'email'
	];
}

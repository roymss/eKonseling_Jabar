<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Konsul
 * 
 * @property int $id_konsul
 * @property int $id_kategori_konsul
 * @property string $username
 * @property string $judul
 * @property string $judul_seo
 * @property string $isi_konsul
 * @property string $hari
 * @property Carbon $tanggal
 * @property Carbon $jam
 * @property string $status
 *
 * @package App\Models
 */
class Konsul extends Model
{
	protected $table = 'konsul';
	protected $primaryKey = 'id_konsul';
	public $timestamps = false;

	protected $casts = [
		'id_kategori_konsul' => 'int',
		'tanggal' => 'datetime',
		'jam' => 'datetime'
	];

	protected $fillable = [
		'id_kategori_konsul',
		'username',
		'judul',
		'judul_seo',
		'isi_konsul',
		'hari',
		'tanggal',
		'jam',
		'status'
	];
}

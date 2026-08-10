<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Halamanstati
 * 
 * @property int $id_halaman
 * @property int $id_kategori_halaman
 * @property string $judul
 * @property string $judul_seo
 * @property string $isi_halaman
 * @property Carbon $tgl_posting
 * @property string $gambar
 * @property string $username
 * @property int $dibaca
 * @property Carbon $jam
 * @property string $hari
 * @property int $urutan_halaman
 *
 * @package App\Models
 */
class Halamanstati extends Model
{
	protected $table = 'halamanstatis';
	protected $primaryKey = 'id_halaman';
	public $timestamps = false;

	protected $casts = [
		'id_kategori_halaman' => 'int',
		'tgl_posting' => 'datetime',
		'dibaca' => 'int',
		'jam' => 'datetime',
		'urutan_halaman' => 'int'
	];

	protected $fillable = [
		'id_kategori_halaman',
		'judul',
		'judul_seo',
		'isi_halaman',
		'tgl_posting',
		'gambar',
		'username',
		'dibaca',
		'jam',
		'hari',
		'urutan_halaman'
	];
}

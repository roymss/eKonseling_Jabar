<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Beritum
 * 
 * @property int $id_berita
 * @property int $id_kategori
 * @property string $username
 * @property string $judul
 * @property string $sub_judul
 * @property string $youtube
 * @property string $judul_seo
 * @property string $headline
 * @property string $aktif
 * @property string $utama
 * @property string $isi_berita
 * @property string $keterangan_gambar
 * @property string $hari
 * @property Carbon $tanggal
 * @property Carbon $jam
 * @property string $gambar
 * @property int $dibaca
 * @property string $tag
 * @property string $status
 *
 * @package App\Models
 */
class Beritum extends Model
{
	protected $table = 'berita';
	protected $primaryKey = 'id_berita';
	public $timestamps = false;

	protected $casts = [
		'id_kategori' => 'int',
		'tanggal' => 'datetime',
		'jam' => 'datetime',
		'dibaca' => 'int'
	];

	protected $fillable = [
		'id_kategori',
		'username',
		'judul',
		'sub_judul',
		'youtube',
		'judul_seo',
		'headline',
		'aktif',
		'utama',
		'isi_berita',
		'keterangan_gambar',
		'hari',
		'tanggal',
		'jam',
		'gambar',
		'dibaca',
		'tag',
		'status'
	];
}
